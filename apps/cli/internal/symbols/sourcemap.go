package symbols

import (
	"encoding/json"
	"errors"
	"fmt"
	"sort"
	"strings"
)

// sourceMap is the part of a source map a table needs. The source text a map
// may carry is not among it, so it never leaves the machine.
type sourceMap struct {
	Version    int       `json:"version"`
	Sources    []*string `json:"sources"`
	SourceRoot string    `json:"sourceRoot"`
	Names      []string  `json:"names"`
	Mappings   string    `json:"mappings"`
	Sections   []struct {
		Offset struct {
			Line   int `json:"line"`
			Column int `json:"column"`
		} `json:"offset"`
		Map *sourceMap `json:"map"`
	} `json:"sections"`
	// Metro writes which function each part of a source file belongs to.
	Functions []json.RawMessage `json:"x_facebook_sources"`
	// Hermes adds this when it compiles a script to bytecode.
	HermesOffsets json.RawMessage `json:"x_hermes_function_offsets"`
}

// segment is one place of a script a map gives a source for.
type segment struct {
	line, column              int
	source, original, column0 int
	name                      int
}

// Script is a script with its source map.
type Script struct {
	// Map is the source map's content.
	Map []byte
	// Code is the script itself, nil when it is not there. It gives the names of
	// functions that a map does not hold.
	Code []byte
}

// ScriptTable is what a source map became.
type ScriptTable struct {
	Table []byte
	// NamesUnknown says the script's functions could not be read.
	NamesUnknown bool
}

var errUncomposedHermes = errors.New("it maps Hermes bytecode to the bundle and not to your source; " +
	"upload the map that react-native's compose-source-maps.js makes from it and the packager's map")

// ReadSourceMap turns a source map into a table.
func ReadSourceMap(script Script) (*ScriptTable, error) {
	var m sourceMap
	if err := json.Unmarshal(script.Map, &m); err != nil {
		return nil, fmt.Errorf("it is not a source map: %w", err)
	}
	if m.Version != 3 {
		return nil, errors.New("it is not a source map of version 3")
	}
	hermes := len(m.HermesOffsets) > 0
	out := &ScriptTable{}

	all := m.sources()
	if hermes && len(all) > 0 && onlyBundles(all) {
		return nil, errUncomposedHermes
	}
	table := &scriptRows{positions: newPositions(), paths: newSourcePaths(all)}
	if err := table.readNames(&m, script.Code, hermes); err != nil {
		out.NamesUnknown = true
	}
	if err := table.add(&m, 0, 0); err != nil {
		return nil, err
	}
	table.addScopes()

	// Hermes counts a bytecode offset from 0, browsers and Node a column from 1.
	base := 1
	if hermes {
		base = 0
	}
	encoded, err := table.positions.encode(JavaScript, &base)
	if err != nil {
		return nil, err
	}
	out.Table = encoded
	return out, nil
}

func (m *sourceMap) sources() []string {
	out := []string{}
	for _, source := range m.Sources {
		if source != nil {
			out = append(out, m.sourcePath(*source))
		}
	}
	for _, section := range m.Sections {
		if section.Map != nil {
			out = append(out, section.Map.sources()...)
		}
	}
	return out
}

func (m *sourceMap) sourcePath(source string) string {
	if m.SourceRoot == "" || isAbsolute(source) || urlScheme.MatchString(source) {
		return source
	}
	return strings.TrimSuffix(m.SourceRoot, "/") + "/" + source
}

func onlyBundles(sources []string) bool {
	for _, source := range sources {
		if !strings.HasSuffix(source, ".bundle") && !strings.HasSuffix(source, ".jsbundle") &&
			!strings.HasSuffix(source, ".bundle.js") {
			return false
		}
	}
	return true
}

// scriptRows collects a script's rows from its map, and the functions its code
// declares.
type scriptRows struct {
	positions *positions
	paths     sourcePaths
	scopes    []scope
	names     map[place]string // original names of the tokens the scanner asked for
	mapped    map[place]bool
}

// place is a line and column of a script, both from 0.
type place struct{ line, column int }

func scriptKey(line, column int) uint64 { return uint64(line)<<32 + uint64(column) }

// readNames finds the functions the script declares. A Metro map says itself
// which function a position is in, and bytecode cannot be read.
func (t *scriptRows) readNames(m *sourceMap, code []byte, hermes bool) error {
	if hermes || code == nil || m.hasFunctions() {
		return nil
	}
	scopes, err := scanFunctions(code)
	if err != nil {
		return err
	}
	t.scopes = scopes
	t.names, t.mapped = map[place]string{}, map[place]bool{}
	for _, s := range scopes {
		for _, part := range s.parts {
			if part.identifier {
				t.mapped[part.at] = false
			}
		}
	}
	return nil
}

func (m *sourceMap) hasFunctions() bool {
	if len(m.Functions) > 0 {
		return true
	}
	for _, section := range m.Sections {
		if section.Map != nil && section.Map.hasFunctions() {
			return true
		}
	}
	return false
}

func (t *scriptRows) add(m *sourceMap, line, column int) error {
	for i, section := range m.Sections {
		if section.Map == nil {
			return fmt.Errorf("section %d of it has no map", i+1)
		}
		at := section.Offset
		if at.Line < 0 || at.Column < 0 {
			return fmt.Errorf("section %d of it starts before the script", i+1)
		}
		columnOffset := at.Column
		if at.Line == 0 {
			columnOffset += column
		}
		if err := t.add(section.Map, line+at.Line, columnOffset); err != nil {
			return err
		}
	}
	if m.Mappings == "" {
		return nil
	}

	files := make([]int32, len(m.Sources))
	for i, source := range m.Sources {
		files[i] = none
		if source != nil {
			files[i] = t.positions.intern(t.paths.clean(m.sourcePath(*source)))
		}
	}
	functions := make([]*functionMap, len(m.Sources))
	for i := range functions {
		if i < len(m.Functions) {
			functions[i] = readFunctionMap(m.Functions[i])
		}
	}
	return decodeMappings(m.Mappings, func(s segment) error {
		if s.line == 0 {
			s.column += column
		}
		s.line += line
		if s.source >= len(files) || s.name >= len(m.Names) {
			return errors.New("it points outside its own list of sources or names")
		}
		row := position{key: scriptKey(s.line, s.column), function: none, file: none, call: none}
		if s.source >= 0 {
			row.file = files[s.source]
			row.line = int32(s.original + 1)
			if f := functions[s.source]; f != nil {
				row.function = t.positions.intern(f.at(s.original+1, s.column0))
			}
		}
		if _, asked := t.mapped[place{s.line, s.column}]; asked {
			t.mapped[place{s.line, s.column}] = true
			if s.name >= 0 {
				t.names[place{s.line, s.column}] = m.Names[s.name]
			}
		}
		t.positions.rows = append(t.positions.rows, row)
		return nil
	})
}

// addScopes gives each row the function it is in, and starts a row where a
// function starts or ends inside a longer mapping.
func (t *scriptRows) addScopes() {
	if len(t.scopes) == 0 {
		return
	}
	type edge struct {
		key      uint64
		function int32
	}
	edges := []edge{}
	open := []scope{}
	names := []int32{} // of the open scopes
	enter := func(key uint64) {
		function := none
		if len(names) > 0 {
			function = names[len(names)-1]
		}
		if n := len(edges); n > 0 && edges[n-1].key == key {
			edges[n-1].function = function
			return
		}
		edges = append(edges, edge{key, function})
	}
	leave := func(before uint64) {
		for len(open) > 0 && open[len(open)-1].end <= before {
			end := open[len(open)-1].end
			open, names = open[:len(open)-1], names[:len(names)-1]
			enter(end)
		}
	}
	for _, s := range t.scopes {
		leave(s.start)
		open = append(open, s)
		names = append(names, t.positions.intern(t.scopeName(s)))
		enter(s.start)
	}
	leave(^uint64(0))

	p := t.positions
	p.sort()
	rows := make([]position, 0, len(p.rows)+len(edges))
	current := none
	at := 0
	for i, row := range p.rows {
		for at < len(edges) && edges[at].key <= row.key {
			current = edges[at].function
			at++
		}
		row.function = current
		if row.file == none {
			row.function = none
		}
		rows = append(rows, row)
		for at < len(edges) && (i+1 == len(p.rows) || edges[at].key < p.rows[i+1].key) {
			current = edges[at].function
			next := row
			next.key = edges[at].key
			// A mapping ends with its line.
			if next.key>>32 != row.key>>32 {
				break
			}
			if next.file != none {
				next.function = current
			}
			rows = append(rows, next)
			at++
		}
	}
	p.rows = rows
}

// scopeName puts a function's original name together, or answers nothing when
// a part of it is unknown: a shortened name would only mislead.
func (t *scriptRows) scopeName(s scope) string {
	parts := make([]string, 0, len(s.parts))
	for _, part := range s.parts {
		text := part.text
		if part.identifier {
			if original, ok := t.names[part.at]; ok {
				text = original
			} else if !t.mapped[part.at] {
				return ""
			}
		}
		parts = append(parts, text)
	}
	return s.prefix + strings.Join(parts, ".")
}

// decodeMappings reads the mappings of a source map, which are base64 numbers
// relative to the ones before them.
func decodeMappings(mappings string, each func(segment) error) error {
	broken := errors.New("its mappings are broken")
	s := segment{}
	values := [5]int{}
	source, original, column0, name := 0, 0, 0, 0
	for at := 0; at < len(mappings); {
		switch mappings[at] {
		case ';':
			s.line++
			s.column = 0
			at++
			continue
		case ',':
			at++
			continue
		}
		count := 0
		for at < len(mappings) && mappings[at] != ',' && mappings[at] != ';' {
			value, next, ok := readVLQ(mappings, at)
			if !ok || count == len(values) {
				return broken
			}
			values[count] = value
			count++
			at = next
		}
		s.column += values[0]
		s.source, s.name = -1, -1
		switch count {
		case 1:
		case 4, 5:
			source += values[1]
			original += values[2]
			column0 += values[3]
			if source < 0 || original < 0 || column0 < 0 {
				return broken
			}
			s.source, s.original, s.column0 = source, original, column0
			if count == 5 {
				name += values[4]
				if name < 0 {
					return broken
				}
				s.name = name
			}
		default:
			return broken
		}
		if s.column < 0 {
			return broken
		}
		if err := each(s); err != nil {
			return err
		}
	}
	return nil
}

var base64Digits = func() (digits [256]int8) {
	for i := range digits {
		digits[i] = -1
	}
	for i, c := range []byte("ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789+/") {
		digits[c] = int8(i)
	}
	return digits
}()

func readVLQ(text string, at int) (value, next int, ok bool) {
	shift := 0
	for at < len(text) {
		digit := base64Digits[text[at]]
		if digit < 0 || shift > 30 {
			return 0, 0, false
		}
		at++
		value |= int(digit&31) << shift
		if digit&32 == 0 {
			if value&1 == 1 {
				return -(value >> 1), at, true
			}
			return value >> 1, at, true
		}
		shift += 5
	}
	return 0, 0, false
}

// functionMap is Metro's list of where each function of a source file starts.
type functionMap struct {
	names  []string
	starts []functionStart
}

type functionStart struct{ line, column, name int }

func readFunctionMap(raw json.RawMessage) *functionMap {
	var entries []*struct {
		Names    []string `json:"names"`
		Mappings string   `json:"mappings"`
	}
	if json.Unmarshal(raw, &entries) != nil || len(entries) == 0 || entries[0] == nil {
		return nil
	}
	out := &functionMap{names: entries[0].Names}
	line, name := 1, 0
	for _, group := range strings.Split(entries[0].Mappings, ";") {
		column := 0
		for _, item := range strings.Split(group, ",") {
			if item == "" {
				continue
			}
			values := [3]int{}
			at, count := 0, 0
			for at < len(item) && count < len(values) {
				value, next, ok := readVLQ(item, at)
				if !ok {
					return nil
				}
				values[count], at = value, next
				count++
			}
			column += values[0]
			name += values[1]
			line += values[2]
			if name < 0 || name >= len(out.names) {
				return nil
			}
			out.starts = append(out.starts, functionStart{line, column, name})
		}
	}
	return out
}

func (f *functionMap) at(line, column int) string {
	next := sort.Search(len(f.starts), func(i int) bool {
		s := f.starts[i]
		return s.line > line || (s.line == line && s.column > column)
	})
	if next == 0 {
		return ""
	}
	name := f.names[f.starts[next-1].name]
	if name == "<global>" || name == "<anonymous>" {
		return ""
	}
	return strings.ReplaceAll(name, "#", ".")
}
