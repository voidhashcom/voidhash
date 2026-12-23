// Package symbols turns source maps, dSYMs and R8 mappings into the compact
// tables Voidhash reads to show where in the source a compiled stack frame is.
//
// A table answers one question: which function, file and line is behind this
// position. It never carries source code, and it leaves out everything else the
// original file knows.
package symbols

import (
	"bytes"
	"compress/gzip"
	"encoding/binary"
	"encoding/json"
	"fmt"
	"sort"
)

// Kind says what a table translates.
type Kind string

// The kinds of table there are.
const (
	JavaScript Kind = "javascript"
	Apple      Kind = "apple"
	Android    Kind = "android"
)

// The table's layout, version 1:
//
//	"VHSYMS01"
//	uint32, big endian: the length of the compressed index
//	the index, gzipped JSON
//	the blocks, each gzipped JSON, one after the other
//
// The index gives each block's first key and compressed length, so a reader
// fetches the index and the one block a frame falls into. A block needs nothing
// outside itself.
const magic = "VHSYMS01"

const (
	rowsPerBlock = 2048
	// A block of names is closed once its text reaches this size.
	bytesPerBlock = 96 << 10
)

type index struct {
	Kind       Kind             `json:"kind"`
	ColumnBase *int             `json:"columnBase,omitempty"`
	Blocks     []blockReference `json:"blocks"`
}

type blockReference struct {
	first  any // uint64 for positions, string for names
	length int
}

func (b blockReference) MarshalJSON() ([]byte, error) {
	return json.Marshal([]any{b.first, b.length})
}

// none marks a missing string or call in a table.
const none = int32(-1)

// call is where an inlined function was called from: the function it was
// inlined into, the place of the call, and that function's own call when it was
// inlined as well.
type call struct {
	function, file, line, parent int32
}

type position struct {
	key                  uint64
	function, file, line int32
	call                 int32
}

func (p position) unmapped() bool {
	return p.function == none && p.file == none && p.call == none
}

// positions is a table whose keys are numbers: offsets into an image, or lines
// and columns of a script. A position stands until the next one.
type positions struct {
	strings     []string
	stringIndex map[string]int32
	calls       []call
	callIndex   map[call]int32
	rows        []position
}

func newPositions() *positions {
	return &positions{stringIndex: map[string]int32{}, callIndex: map[call]int32{}}
}

func (p *positions) intern(text string) int32 {
	if text == "" {
		return none
	}
	if at, ok := p.stringIndex[text]; ok {
		return at
	}
	at := int32(len(p.strings))
	p.strings = append(p.strings, text)
	p.stringIndex[text] = at
	return at
}

func (p *positions) internCall(c call) int32 {
	if at, ok := p.callIndex[c]; ok {
		return at
	}
	at := int32(len(p.calls))
	p.calls = append(p.calls, c)
	p.callIndex[c] = at
	return at
}

// sort orders the rows by key, keeps one row for each key, and drops rows that
// say the same as the one before them.
func (p *positions) sort() {
	sort.SliceStable(p.rows, func(a, b int) bool { return p.rows[a].key < p.rows[b].key })
	kept := p.rows[:0]
	for _, row := range p.rows {
		if n := len(kept); n > 0 && kept[n-1].key == row.key {
			// Where one function ends another may start.
			if !row.unmapped() {
				kept[n-1] = row
			}
			continue
		}
		kept = append(kept, row)
	}
	p.rows = kept
	kept = p.rows[:0]
	for _, row := range p.rows {
		if n := len(kept); n > 0 {
			before := kept[n-1]
			before.key = row.key
			if before == row {
				continue
			}
		} else if row.unmapped() {
			continue
		}
		kept = append(kept, row)
	}
	p.rows = kept
}

type positionBlock struct {
	Strings   []string   `json:"s"`
	Keys      []uint64   `json:"at"`
	Functions []int32    `json:"fn"`
	Files     []int32    `json:"src"`
	Lines     []int32    `json:"ln"`
	In        []int32    `json:"in,omitempty"`
	Calls     [][4]int32 `json:"calls,omitempty"`
}

func (p *positions) encode(kind Kind, columnBase *int) ([]byte, error) {
	p.sort()
	if len(p.rows) == 0 {
		return nil, fmt.Errorf("it maps no positions")
	}
	out := tableWriter{index: index{Kind: kind, ColumnBase: columnBase}}
	for start := 0; start < len(p.rows); start += rowsPerBlock {
		rows := p.rows[start:min(start+rowsPerBlock, len(p.rows))]
		if err := out.add(rows[0].key, p.block(rows)); err != nil {
			return nil, err
		}
	}
	return out.bytes()
}

func (p *positions) block(rows []position) positionBlock {
	out := positionBlock{Strings: []string{}}
	local := map[int32]int32{}
	text := func(at int32) int32 {
		if at == none {
			return none
		}
		if known, ok := local[at]; ok {
			return known
		}
		local[at] = int32(len(out.Strings))
		out.Strings = append(out.Strings, p.strings[at])
		return local[at]
	}
	localCalls := map[int32]int32{}
	var callAt func(at int32) int32
	callAt = func(at int32) int32 {
		if at == none {
			return none
		}
		if known, ok := localCalls[at]; ok {
			return known
		}
		c := p.calls[at]
		parent := callAt(c.parent)
		localCalls[at] = int32(len(out.Calls))
		out.Calls = append(out.Calls, [4]int32{text(c.function), text(c.file), c.line, parent})
		return localCalls[at]
	}
	var key uint64
	var line int32
	inlined := false
	for _, row := range rows {
		out.Keys = append(out.Keys, row.key-key)
		out.Functions = append(out.Functions, text(row.function))
		out.Files = append(out.Files, text(row.file))
		out.Lines = append(out.Lines, row.line-line)
		out.In = append(out.In, callAt(row.call))
		inlined = inlined || row.call != none
		key, line = row.key, row.line
	}
	if !inlined {
		out.In = nil
	}
	return out
}

type tableWriter struct {
	index  index
	blocks bytes.Buffer
}

func (w *tableWriter) add(first any, block any) error {
	packed, err := pack(block)
	if err != nil {
		return err
	}
	w.index.Blocks = append(w.index.Blocks, blockReference{first: first, length: len(packed)})
	w.blocks.Write(packed)
	return nil
}

func (w *tableWriter) bytes() ([]byte, error) {
	packed, err := pack(w.index)
	if err != nil {
		return nil, err
	}
	out := make([]byte, 0, len(magic)+4+len(packed)+w.blocks.Len())
	out = append(out, magic...)
	out = binary.BigEndian.AppendUint32(out, uint32(len(packed)))
	out = append(out, packed...)
	return append(out, w.blocks.Bytes()...), nil
}

func pack(value any) ([]byte, error) {
	var out bytes.Buffer
	zip, err := gzip.NewWriterLevel(&out, gzip.BestCompression)
	if err != nil {
		return nil, err
	}
	encoder := json.NewEncoder(zip)
	encoder.SetEscapeHTML(false)
	if err := encoder.Encode(value); err != nil {
		return nil, err
	}
	if err := zip.Close(); err != nil {
		return nil, err
	}
	return out.Bytes(), nil
}
