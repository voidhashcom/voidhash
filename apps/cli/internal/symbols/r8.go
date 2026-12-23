package symbols

import (
	"bufio"
	"bytes"
	"encoding/json"
	"fmt"
	"sort"
	"strconv"
	"strings"
	"unicode/utf16"
)

// Mapping is what an R8 or ProGuard mapping file became.
type Mapping struct {
	// ID is the map id R8 also writes into each compiled class, empty when the
	// file has none.
	ID    string
	Table []byte
}

// originalMethod is one method behind an obfuscated one: its class when that is
// another one, its name, and the lines it covers. The lines are 0 when the
// mapping does not give them.
type originalMethod struct {
	class, name string
	start, end  int
	file        string
}

func (m originalMethod) MarshalJSON() ([]byte, error) {
	return json.Marshal([]any{orNull(m.class), m.name, m.start, m.end, orNull(m.file)})
}

func orNull(text string) any {
	if text == "" {
		return nil
	}
	return text
}

// lineRange is a range of compiled lines and the methods behind it, innermost
// first when some were inlined into others. Its lines are 0 when the mapping
// gives none.
type lineRange struct {
	start, end int
	methods    []originalMethod
}

func (r lineRange) MarshalJSON() ([]byte, error) {
	return json.Marshal([]any{r.start, r.end, r.methods})
}

type mappedClass struct {
	original, file string
	methods        map[string][]lineRange
}

// ReadMapping reads the mapping file R8 and ProGuard write beside a release
// build.
func ReadMapping(content []byte) (*Mapping, error) {
	id := ""
	classes := map[string]*mappedClass{}
	files := map[string]string{}
	var class *mappedClass
	last := ""

	lines := bufio.NewScanner(bytes.NewReader(content))
	lines.Buffer(make([]byte, 0, 64<<10), 16<<20)
	for number := 1; lines.Scan(); number++ {
		line := strings.TrimRight(lines.Text(), " \t\r")
		text := strings.TrimLeft(line, " \t")
		if text == "" {
			continue
		}
		if comment, ok := strings.CutPrefix(text, "#"); ok {
			comment = strings.TrimSpace(comment)
			if value, ok := strings.CutPrefix(comment, "pg_map_id:"); ok && id == "" {
				id = strings.TrimSpace(value)
			}
			if class != nil && strings.HasPrefix(comment, "{") {
				var information struct {
					ID       string `json:"id"`
					FileName string `json:"fileName"`
				}
				if json.Unmarshal([]byte(comment), &information) == nil && information.ID == "sourceFile" {
					class.file = information.FileName
					files[class.original] = information.FileName
				}
			}
			continue
		}
		if len(text) == len(line) {
			original, obfuscated, ok := strings.Cut(strings.TrimSuffix(text, ":"), " -> ")
			if !ok || !strings.HasSuffix(text, ":") {
				return nil, fmt.Errorf("line %d is not part of an R8 or ProGuard mapping", number)
			}
			class = &mappedClass{original: original, methods: map[string][]lineRange{}}
			classes[obfuscated] = class
			last = ""
			continue
		}
		if class == nil {
			return nil, fmt.Errorf("line %d is not part of an R8 or ProGuard mapping", number)
		}
		start, end, method, obfuscated, ok := readMethod(text)
		if !ok {
			continue // a field, which no stack names
		}
		ranges := class.methods[obfuscated]
		// Methods with the same compiled lines were inlined into each other.
		if n := len(ranges); start > 0 && last == obfuscated && n > 0 &&
			ranges[n-1].start == start && ranges[n-1].end == end {
			ranges[n-1].methods = append(ranges[n-1].methods, method)
		} else {
			class.methods[obfuscated] = append(ranges, lineRange{start: start, end: end, methods: []originalMethod{method}})
		}
		last = obfuscated
	}
	if err := lines.Err(); err != nil {
		return nil, err
	}
	if len(classes) == 0 {
		return nil, fmt.Errorf("it names no classes, so it is not an R8 or ProGuard mapping")
	}
	table, err := encodeMapping(classes, files)
	if err != nil {
		return nil, err
	}
	return &Mapping{ID: id, Table: table}, nil
}

// readMethod reads one method of a class, such as
//
//	1:4:void com.habits.Checkout.renewPlan(java.lang.String):31:34 -> a
func readMethod(text string) (start, end int, method originalMethod, obfuscated string, ok bool) {
	left, obfuscated, found := strings.Cut(text, " -> ")
	open := strings.IndexByte(left, '(')
	shut := strings.LastIndexByte(left, ')')
	if !found || open < 0 || shut < open {
		return 0, 0, method, "", false
	}
	head, tail := left[:open], left[shut+1:]
	if first, rest, ok := strings.Cut(head, ":"); ok {
		second, rest, ok := strings.Cut(rest, ":")
		if !ok {
			return 0, 0, method, "", false
		}
		start, _ = strconv.Atoi(first)
		end, _ = strconv.Atoi(second)
		head = rest
	}
	if at := strings.LastIndexByte(head, ' '); at >= 0 {
		head = head[at+1:]
	}
	method.name = head
	if at := strings.LastIndexByte(head, '.'); at >= 0 {
		method.class, method.name = head[:at], head[at+1:]
	}
	if tail != "" {
		first, second, both := strings.Cut(strings.TrimPrefix(tail, ":"), ":")
		method.start, _ = strconv.Atoi(first)
		method.end = method.start
		if both {
			method.end, _ = strconv.Atoi(second)
		}
	}
	return start, end, method, obfuscated, method.name != ""
}

// encodeMapping writes the classes sorted by their compiled names. A class is
// the key "<class>\n" and each of its methods "<class>\n<method>", so they are
// next to each other.
func encodeMapping(classes map[string]*mappedClass, files map[string]string) ([]byte, error) {
	rows := map[string]any{}
	for obfuscated, class := range classes {
		rows[obfuscated+"\n"] = []any{class.original, orNull(class.file)}
		for name, ranges := range class.methods {
			for _, r := range ranges {
				for i := range r.methods {
					if from := r.methods[i].class; from != "" {
						r.methods[i].file = files[from]
					}
				}
			}
			rows[obfuscated+"\n"+name] = ranges
		}
	}
	keys := make([]string, 0, len(rows))
	for key := range rows {
		keys = append(keys, key)
	}
	sort.Slice(keys, func(a, b int) bool { return lessUTF16(keys[a], keys[b]) })

	out := tableWriter{index: index{Kind: Android}}
	block := map[string]json.RawMessage{}
	first, size := "", 0
	flush := func() error {
		if len(block) == 0 {
			return nil
		}
		err := out.add(first, map[string]any{"rows": block})
		block, size = map[string]json.RawMessage{}, 0
		return err
	}
	for _, key := range keys {
		value, err := json.Marshal(rows[key])
		if err != nil {
			return nil, err
		}
		if size > 0 && size+len(key)+len(value) > bytesPerBlock {
			if err := flush(); err != nil {
				return nil, err
			}
		}
		if len(block) == 0 {
			first = key
		}
		block[key] = value
		size += len(key) + len(value)
	}
	if err := flush(); err != nil {
		return nil, err
	}
	return out.bytes()
}

// lessUTF16 orders text as JavaScript does, which reads these tables.
func lessUTF16(a, b string) bool {
	for i := 0; i < len(a) && i < len(b); i++ {
		if a[i] >= 0x80 || b[i] >= 0x80 {
			left, right := utf16.Encode([]rune(a)), utf16.Encode([]rune(b))
			for j := 0; j < len(left) && j < len(right); j++ {
				if left[j] != right[j] {
					return left[j] < right[j]
				}
			}
			return len(left) < len(right)
		}
		if a[i] != b[i] {
			return a[i] < b[i]
		}
	}
	return len(a) < len(b)
}
