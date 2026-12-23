package symbols

import (
	"debug/dwarf"
	"debug/macho"
	"encoding/hex"
	"errors"
	"fmt"
	"io"
	"sort"
	"strings"
)

// Image is the table of one architecture of an app or a framework.
type Image struct {
	// ID is the image's UUID, in lower case and without dashes.
	ID           string
	Architecture string
	Table        []byte
}

// ReadDebugSymbols reads the Mach-O file inside a dSYM. A universal file gives
// one image for each architecture.
func ReadDebugSymbols(content io.ReaderAt) (images []Image, err error) {
	defer func() {
		// The debug packages are not made for files that lie about their content.
		if cause := recover(); cause != nil {
			images, err = nil, fmt.Errorf("its debug information is broken: %v", cause)
		}
	}()
	files := []*macho.File{}
	if universal, err := macho.NewFatFile(content); err == nil {
		for _, architecture := range universal.Arches {
			files = append(files, architecture.File)
		}
	} else {
		file, err := macho.NewFile(content)
		if err != nil {
			return nil, errors.New("it is not a Mach-O file")
		}
		files = append(files, file)
	}
	for _, file := range files {
		image, err := readImage(file)
		if err != nil {
			return nil, err
		}
		images = append(images, *image)
	}
	return images, nil
}

func readImage(file *macho.File) (*Image, error) {
	id := imageID(file)
	if id == "" {
		return nil, errors.New("it has no UUID, so no error could name it")
	}
	text := file.Segment("__TEXT")
	if text == nil {
		return nil, errors.New("it has no __TEXT segment")
	}
	information := file.Section("__debug_info")
	if information == nil || information.Size == 0 {
		return nil, errors.New("it has no debug information; upload the dSYM and not the app's binary")
	}
	data, err := file.DWARF()
	if err != nil {
		return nil, fmt.Errorf("its debug information is broken: %w", err)
	}
	reader := &debugReader{data: data, base: text.Addr, positions: newPositions()}
	if err := reader.readNames(); err != nil {
		return nil, fmt.Errorf("its debug information is broken: %w", err)
	}
	if err := reader.readFunctions(); err != nil {
		return nil, fmt.Errorf("its debug information is broken: %w", err)
	}
	table, err := reader.positions.encode(Apple, nil)
	if err != nil {
		return nil, err
	}
	return &Image{ID: id, Architecture: architectureName(file), Table: table}, nil
}

func imageID(file *macho.File) string {
	const uuidCommand = 0x1b
	for _, load := range file.Loads {
		raw := load.Raw()
		if len(raw) >= 24 && file.ByteOrder.Uint32(raw) == uuidCommand {
			return hex.EncodeToString(raw[8:24])
		}
	}
	return ""
}

func architectureName(file *macho.File) string {
	switch file.Cpu {
	case macho.CpuArm64:
		if file.SubCpu&0xff == 2 {
			return "arm64e"
		}
		return "arm64"
	case macho.CpuAmd64:
		return "x86_64"
	case macho.CpuArm:
		return "armv7"
	}
	return strings.ToLower(strings.TrimPrefix(file.Cpu.String(), "Cpu"))
}

// debugReader turns DWARF into rows: one for each stretch of code with the same
// line and the same functions inlined into each other.
type debugReader struct {
	data      *dwarf.Data
	base      uint64
	positions *positions
	paths     sourcePaths
	// functions holds the name of each function that has one, and origins the
	// declaration or the original of each that has none.
	functions map[dwarf.Offset]string
	origins   map[dwarf.Offset]dwarf.Offset
}

// readNames collects the names of all functions first, because one may be
// inlined into another unit than its own.
func (r *debugReader) readNames() error {
	r.functions, r.origins = map[dwarf.Offset]string{}, map[dwarf.Offset]dwarf.Offset{}
	sources := []string{}
	// The types and namespaces around the current entry; empty for the rest.
	around := []string{}
	separator := "::"
	reader := r.data.Reader()
	for {
		entry, err := reader.Next()
		if err != nil {
			return err
		}
		if entry == nil {
			break
		}
		if entry.Tag == 0 {
			if len(around) > 0 {
				around = around[:len(around)-1]
			}
			continue
		}
		name, _ := entry.Val(dwarf.AttrName).(string)
		scope := ""
		switch entry.Tag {
		case dwarf.TagCompileUnit:
			around = around[:0]
			separator = "::"
			const swift = 0x1e
			if language, _ := entry.Val(dwarf.AttrLanguage).(int64); language == swift {
				separator = "."
			}
			folder, _ := entry.Val(dwarf.AttrCompDir).(string)
			sources = append(sources, joinPath(folder, name))
		case dwarf.TagClassType, dwarf.TagStructType, dwarf.TagEnumerationType, dwarf.TagInterfaceType, dwarf.TagNamespace:
			scope = name
		case dwarf.TagSubprogram:
			if name != "" {
				r.functions[entry.Offset] = qualifiedName(around, name, separator)
			} else if linkage, _ := entry.Val(dwarf.AttrLinkageName).(string); linkage != "" {
				r.functions[entry.Offset] = linkage
			}
			for _, attribute := range []dwarf.Attr{dwarf.AttrSpecification, dwarf.AttrAbstractOrigin} {
				if origin, ok := entry.Val(attribute).(dwarf.Offset); ok {
					r.origins[entry.Offset] = origin
				}
			}
		}
		if entry.Children {
			around = append(around, scope)
		}
	}
	r.paths = newSourcePaths(sources)
	return nil
}

func qualifiedName(around []string, name, separator string) string {
	// "-[Checkout renewPlan:]" says its class itself.
	if strings.HasPrefix(name, "-[") || strings.HasPrefix(name, "+[") {
		return name
	}
	parts := []string{}
	for _, scope := range around {
		if scope != "" {
			parts = append(parts, scope)
		}
	}
	return strings.Join(append(parts, name), separator)
}

func (r *debugReader) functionName(entry *dwarf.Entry) string {
	at, ok := entry.Offset, true
	if entry.Tag == dwarf.TagInlinedSubroutine {
		at, ok = entry.Val(dwarf.AttrAbstractOrigin).(dwarf.Offset)
	}
	linkage := ""
	for steps := 0; ok && steps < 8; steps++ {
		origin, further := r.origins[at]
		if name := r.functions[at]; name != "" {
			if !further || !isMangled(name) {
				return name
			}
			linkage = name
		}
		at, ok = origin, further
	}
	return linkage
}

func isMangled(name string) bool {
	return strings.HasPrefix(name, "$s") || strings.HasPrefix(name, "$S") || strings.HasPrefix(name, "_Z") || strings.HasPrefix(name, "_T")
}

// codeScope is a range of a function or of a call inlined into it.
type codeScope struct {
	start, end uint64
	depth      int
	inlined    bool
	name       int32
	readable   bool
	// The place of the call, for an inlined one.
	callFile, callLine int32
}

type codeLine struct {
	address    uint64
	file, line int32
	end        bool
}

func (r *debugReader) readFunctions() error {
	reader := r.data.Reader()
	var unit *codeUnit
	var scopes []codeScope
	function, depth := -1, 0 // the depth of the function being read
	for {
		entry, err := reader.Next()
		if err != nil {
			return err
		}
		if entry == nil {
			break
		}
		if entry.Tag == 0 {
			depth--
			if depth == function {
				r.addFunction(unit, scopes)
				function, scopes = -1, scopes[:0]
			}
			continue
		}
		if entry.Tag == dwarf.TagCompileUnit {
			if unit, err = r.readUnit(entry); err != nil {
				return err
			}
			depth, function = 0, -1
		}
		inlined := entry.Tag == dwarf.TagInlinedSubroutine
		if entry.Tag == dwarf.TagSubprogram || inlined && function >= 0 {
			ranges, err := r.data.Ranges(entry)
			if err != nil {
				return err
			}
			name := r.functionName(entry)
			scope := codeScope{
				depth: depth, inlined: inlined,
				name: r.positions.intern(name), readable: name != "" && !isMangled(name),
				callFile: none,
			}
			if inlined {
				file, _ := entry.Val(dwarf.AttrCallFile).(int64)
				line, _ := entry.Val(dwarf.AttrCallLine).(int64)
				scope.callFile, scope.callLine = unit.file(file), int32(line)
			}
			for _, span := range ranges {
				if span[1] > span[0] && span[0] >= r.base {
					scope.start, scope.end = span[0], span[1]
					scopes = append(scopes, scope)
				}
			}
			if !inlined && len(ranges) > 0 && function < 0 {
				if entry.Children {
					function = depth
				} else {
					r.addFunction(unit, scopes)
					scopes = scopes[:0]
				}
			}
		}
		if entry.Children {
			depth++
		}
	}
	return nil
}

type codeUnit struct {
	files []int32
	lines []codeLine
}

func (u *codeUnit) file(at int64) int32 {
	if u == nil || at < 0 || at >= int64(len(u.files)) {
		return none
	}
	return u.files[at]
}

func (r *debugReader) readUnit(entry *dwarf.Entry) (*codeUnit, error) {
	unit := &codeUnit{}
	reader, err := r.data.LineReader(entry)
	if err != nil {
		return nil, err
	}
	if reader == nil {
		return unit, nil
	}
	known := map[*dwarf.LineFile]int32{}
	file := func(f *dwarf.LineFile) int32 {
		if f == nil {
			return none
		}
		at, ok := known[f]
		if !ok {
			at = r.positions.intern(r.paths.clean(f.Name))
			known[f] = at
		}
		return at
	}
	for {
		var line dwarf.LineEntry
		if err := reader.Next(&line); err == io.EOF {
			break
		} else if err != nil {
			return nil, err
		}
		unit.lines = append(unit.lines, codeLine{line.Address, file(line.File), int32(line.Line), line.EndSequence})
	}
	for _, f := range reader.Files() {
		unit.files = append(unit.files, file(f))
	}
	sort.SliceStable(unit.lines, func(a, b int) bool {
		if unit.lines[a].address != unit.lines[b].address {
			return unit.lines[a].address < unit.lines[b].address
		}
		// Where one sequence ends the next may start.
		return unit.lines[a].end && !unit.lines[b].end
	})
	return unit, nil
}

// addFunction writes the rows of one function. Its scopes come parents first.
func (r *debugReader) addFunction(unit *codeUnit, scopes []codeScope) {
	if len(scopes) == 0 {
		return
	}
	scopes = append([]codeScope{}, scopes...)
	sort.SliceStable(scopes, func(a, b int) bool {
		if scopes[a].start != scopes[b].start {
			return scopes[a].start < scopes[b].start
		}
		return scopes[a].depth < scopes[b].depth
	})
	edges := make([]uint64, 0, 2*len(scopes))
	for _, scope := range scopes {
		edges = append(edges, scope.start, scope.end)
	}
	for _, scope := range scopes {
		if scope.inlined {
			continue
		}
		from := sort.Search(len(unit.lines), func(i int) bool { return unit.lines[i].address >= scope.start })
		for ; from < len(unit.lines) && unit.lines[from].address < scope.end; from++ {
			edges = append(edges, unit.lines[from].address)
		}
	}
	sort.Slice(edges, func(a, b int) bool { return edges[a] < edges[b] })

	open := []codeScope{}
	next := 0
	for i, address := range edges {
		if i > 0 && edges[i-1] == address {
			continue
		}
		kept := open[:0]
		for _, scope := range open {
			if scope.end > address {
				kept = append(kept, scope)
			}
		}
		open = kept
		for next < len(scopes) && scopes[next].start == address {
			open = append(open, scopes[next])
			next++
		}
		r.positions.rows = append(r.positions.rows, r.row(unit, open, address))
	}
}

func (r *debugReader) row(unit *codeUnit, open []codeScope, address uint64) position {
	row := position{key: address - r.base, function: none, file: none, call: none}
	if len(open) == 0 {
		return row
	}
	at := sort.Search(len(unit.lines), func(i int) bool { return unit.lines[i].address > address }) - 1
	if at >= 0 && !unit.lines[at].end {
		row.file, row.line = unit.lines[at].file, unit.lines[at].line
	}
	// Swift inlines helpers of its library that have no name a person would know.
	// The place that called them says more, so they are left out.
	named := []int{0}
	for i := 1; i < len(open); i++ {
		if open[i].readable {
			named = append(named, i)
		}
	}
	for n, i := range named {
		file, line := row.file, row.line
		if i+1 < len(open) {
			file, line = open[i+1].callFile, open[i+1].callLine
		}
		if n == len(named)-1 {
			row.function, row.file, row.line = open[i].name, file, line
			break
		}
		row.call = r.positions.internCall(call{function: open[i].name, file: file, line: line, parent: row.call})
	}
	if row.file == none {
		row.line = 0
	}
	return row
}

func joinPath(folder, name string) string {
	if folder == "" || strings.HasPrefix(name, "/") {
		return name
	}
	return strings.TrimSuffix(folder, "/") + "/" + name
}
