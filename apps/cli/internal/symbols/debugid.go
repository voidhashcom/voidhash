package symbols

import (
	"bytes"
	"crypto/sha256"
	"encoding/json"
	"fmt"
	"regexp"
	"strings"
)

// The line a debug id adds at the top of a script. It notes which stack the
// script has, which is how the SDK finds the id of a file it sees in an error.
const debugIDLine = `;!function(){try{var g="undefined"!=typeof globalThis?globalThis:self,s=(new Error).stack;` +
	`s&&((g.__voidhashDebugIds=g.__voidhashDebugIds||{})[s]="%s")}catch(e){}}();`

var (
	writtenDebugID = regexp.MustCompile(`__voidhashDebugIds\|\|\{\}\)\[s\]="([0-9a-f-]{36})"`)
	// The directives a script may start with only count at its very top.
	directives = regexp.MustCompile(`^\s*(?:(?:"use [a-z ]{1,30}"|'use [a-z ]{1,30}')\s*;?\s*)+`)
)

// How far into a script its debug id is looked for.
const debugIDReach = 4096

// debugIDField is where a map says which line it was moved down for. It is our
// own and not `debugId`, which other tools write too: their ids are in no error
// our SDKs send, and a map that has one was not moved by us.
const debugIDField = "x_voidhash_debug_id"

// ReadDebugID answers the id a script and its source map were given together,
// empty for none, and the map as it describes the script. The script is written
// first, so one with an id whose map has none is what an interrupted run left
// behind: the id is a hash of what both were before, which proves it, and the map
// is answered as that run would have written it. Without the script, code is nil
// and the map's own word counts.
func ReadDebugID(code, sourceMap []byte) (id string, described []byte, err error) {
	inMap := ""
	if bytes.Contains(sourceMap, []byte(debugIDField)) {
		var marked struct {
			ID string `json:"x_voidhash_debug_id"`
		}
		if err := json.Unmarshal(sourceMap, &marked); err != nil {
			return "", nil, fmt.Errorf("it is not a source map: %w", err)
		}
		inMap = marked.ID
	}
	if code == nil {
		return inMap, sourceMap, nil
	}
	inScript := debugIDOf(code)
	switch {
	case inScript == inMap:
		return inScript, sourceMap, nil
	case inScript == "":
		return "", nil, fmt.Errorf("it is for a script with the debug id %s, and the script beside it has none; build both again", inMap)
	case inMap != "":
		return "", nil, fmt.Errorf("it is for a script with the debug id %s, and the script beside it has %s; build both again", inMap, inScript)
	}
	first := firstLine(code)
	_, rest, _ := bytes.Cut(code[len(first):], []byte("\n"))
	if newDebugID(append(first[:len(first):len(first)], rest...), sourceMap) != inScript {
		// The id was written for another map, so it says nothing about this one.
		return "", sourceMap, nil
	}
	described, err = moveOneLine(sourceMap, len(first) > 0, inScript)
	return inScript, described, err
}

// WriteDebugID gives a script and its source map the same id, so an error names
// the exact build it is from. It answers the new content of both. Those that have
// one keep it.
func WriteDebugID(code, sourceMap []byte) (newCode, newMap []byte, id string, err error) {
	id, sourceMap, err = ReadDebugID(code, sourceMap)
	if err != nil || id != "" {
		return code, sourceMap, id, err
	}
	if other := debugIDOf(code); other != "" {
		return nil, nil, "", fmt.Errorf("the script beside it has the debug id %s, which was written for another source map; build both again", other)
	}

	id = newDebugID(code, sourceMap)
	first := firstLine(code)
	rest := code[len(first):]
	line := strings.Join(strings.Fields(string(directives.Find(rest[:min(len(rest), debugIDReach)]))), " ")
	line += fmt.Sprintf(debugIDLine, id) + "\n"
	newCode = append(append(append([]byte{}, first...), line...), rest...)
	newMap, err = moveOneLine(sourceMap, len(first) > 0, id)
	return newCode, newMap, id, err
}

// debugIDOf is the id written into a script, empty when it has none.
func debugIDOf(code []byte) string {
	if found := writtenDebugID.FindSubmatch(code[:min(len(code), debugIDReach)]); found != nil {
		return string(found[1])
	}
	return ""
}

// newDebugID is the id of a script and a map that have none yet.
func newDebugID(code, sourceMap []byte) string {
	hash := sha256.New()
	hash.Write(code)
	hash.Write(sourceMap)
	sum := hash.Sum(nil)
	sum[6], sum[8] = sum[6]&0x0f|0x80, sum[8]&0x3f|0x80 // a UUID of version 8
	return fmt.Sprintf("%x-%x-%x-%x-%x", sum[:4], sum[4:6], sum[6:8], sum[8:10], sum[10:16])
}

// firstLine is what has to stay above the line with the id: the one that names
// the program a script runs with, if it has one.
func firstLine(code []byte) []byte {
	if bytes.HasPrefix(code, []byte("#!")) {
		return code[:bytes.IndexByte(code, '\n')+1]
	}
	return nil
}

// moveOneLine moves everything a map describes one line down, for the line with
// the id.
func moveOneLine(sourceMap []byte, afterFirst bool, id string) ([]byte, error) {
	var fields map[string]json.RawMessage
	if err := json.Unmarshal(sourceMap, &fields); err != nil {
		return nil, fmt.Errorf("it is not a source map: %w", err)
	}
	if err := shiftOneLine(fields, afterFirst); err != nil {
		return nil, err
	}
	fields[debugIDField], _ = json.Marshal(id)
	return json.Marshal(fields)
}

// shiftOneLine moves everything a map describes one line down. A map gives the
// lines of its mappings by counting semicolons, so a line more is one more.
func shiftOneLine(fields map[string]json.RawMessage, afterFirst bool) error {
	if sections, ok := fields["sections"]; ok {
		var list []map[string]json.RawMessage
		if err := json.Unmarshal(sections, &list); err != nil {
			return fmt.Errorf("its sections are broken: %w", err)
		}
		for _, section := range list {
			var offset struct {
				Line   int `json:"line"`
				Column int `json:"column"`
			}
			if err := json.Unmarshal(section["offset"], &offset); err != nil {
				return fmt.Errorf("its sections are broken: %w", err)
			}
			offset.Line++
			section["offset"], _ = json.Marshal(offset)
		}
		fields["sections"], _ = json.Marshal(list)
		return nil
	}
	var mappings string
	if err := json.Unmarshal(fields["mappings"], &mappings); err != nil {
		return fmt.Errorf("its mappings are broken: %w", err)
	}
	if first, rest, more := strings.Cut(mappings, ";"); afterFirst && more {
		mappings = first + ";;" + rest
	} else {
		mappings = ";" + mappings
	}
	fields["mappings"], _ = json.Marshal(mappings)
	return nil
}
