package symbols

import (
	"bytes"
	"errors"
	"fmt"
	"io/fs"
	"os"
	"path"
	"path/filepath"
	"regexp"
	"sort"
	"strings"
	"unicode"
)

// File is one table ready to upload, and what errors will find it by.
type File struct {
	Kind Kind
	// Name is what it is from: a script's path, an image, or a mapping file.
	Name string
	// Path is the file on this machine it was read from.
	Path string
	// ImageID is the id an error's frames carry: an image's UUID, R8's map id, or
	// the debug id we wrote into a script.
	ImageID string
	// Platform is set where the build's own names tell it.
	Platform string
	// IsNameUnique says the script's name changes with its content, so the name
	// alone tells which build it is from.
	IsNameUnique bool
	// NamesUnknown says a script's functions could not be read.
	NamesUnknown bool
	Table        []byte
}

// ScriptFile is a source map found on disk.
type ScriptFile struct {
	// Map and Code are paths; Code is empty when the script is not beside its map.
	Map, Code string
	// Name is the script's path, starting with the folder it was looked for in.
	Name         string
	Platform     string
	IsNameUnique bool
}

// Maps that are only a step on the way to the one a release needs, or that
// describe no script.
var otherMaps = []string{".css.map", ".d.ts.map", ".d.mts.map", ".d.cts.map", ".packager.map", ".compiler.map"}

// FindSourceMaps finds the source maps in a folder, or answers the one a path
// names.
func FindSourceMaps(root string) ([]ScriptFile, error) {
	info, err := os.Stat(root)
	if err != nil {
		return nil, readable(err)
	}
	if !info.IsDir() {
		if !strings.HasSuffix(root, ".map") {
			return nil, errors.New("is not a source map, whose name ends in .map")
		}
		return withUniqueNames([]ScriptFile{scriptBeside(root, filepath.Base(root))}), nil
	}
	absolute, err := filepath.Abs(root)
	if err != nil {
		return nil, err
	}
	found := []ScriptFile{}
	err = filepath.WalkDir(root, func(at string, entry fs.DirEntry, err error) error {
		if err != nil {
			return readable(err)
		}
		if entry.IsDir() {
			if name := entry.Name(); at != root && (name == "node_modules" || name == ".git") {
				return filepath.SkipDir
			}
			return nil
		}
		if !entry.Type().IsRegular() || !strings.HasSuffix(at, ".map") {
			return nil
		}
		for _, suffix := range otherMaps {
			if strings.HasSuffix(at, suffix) {
				return nil
			}
		}
		inside, err := filepath.Rel(root, at)
		if err != nil {
			return err
		}
		found = append(found, scriptBeside(at, path.Join(filepath.Base(absolute), filepath.ToSlash(inside))))
		return nil
	})
	if err != nil {
		return nil, err
	}
	if len(found) == 0 {
		return nil, errors.New("has no source maps")
	}
	return withUniqueNames(found), nil
}

func scriptBeside(at, name string) ScriptFile {
	out := ScriptFile{Map: at, Name: strings.TrimSuffix(name, ".map"), Platform: platformOf(at)}
	if info, err := os.Stat(strings.TrimSuffix(at, ".map")); err == nil && info.Mode().IsRegular() {
		out.Code = strings.TrimSuffix(at, ".map")
	}
	return out
}

// platformOf reads the platform from the names React Native gives its bundles,
// or the folders "expo export" writes, such as _expo/static/js/ios.
func platformOf(at string) string {
	switch filepath.Base(at) {
	case "index.android.bundle.map":
		return "android"
	case "main.jsbundle.map", "index.ios.bundle.map":
		return "ios"
	}
	parts := strings.Split(filepath.ToSlash(at), "/")
	for i, part := range parts {
		if part == "_expo" && i+3 < len(parts) && parts[i+1] == "static" && parts[i+2] == "js" {
			switch parts[i+3] {
			case "ios", "android", "web":
				return parts[i+3]
			}
		}
	}
	return ""
}

var (
	scriptExtension = regexp.MustCompile(`(?:\.(?:js|mjs|cjs|bundle|jsbundle|hbc|min|esm))+$`)
	hashCharacters  = regexp.MustCompile(`^[A-Za-z0-9_-]+$`)
	// "settings", "OrderSummary", "version2", "2024", "MAIN"
	plainWord = regexp.MustCompile(`^(?:[A-Z]?[a-z]+(?:[A-Z][a-z]{2,})*\d{0,2}|\d+|[A-Z]+)$`)
)

// withUniqueNames notes which scripts have a hash of their content in their
// name. A hash can happen to read like a word; it still counts when the other
// scripts of the build have one of the same length.
func withUniqueNames(files []ScriptFile) []ScriptFile {
	lengths := map[string]bool{}
	for i := range files {
		for _, candidate := range hashCandidates(files[i].Name) {
			if isHash(candidate) {
				files[i].IsNameUnique = true
				lengths[fmt.Sprint(len(candidate))] = true
				break
			}
		}
	}
	for i := range files {
		candidates := hashCandidates(files[i].Name)
		// The first is the whole name, which a word may well be.
		for _, candidate := range candidates[min(1, len(candidates)):] {
			if lengths[fmt.Sprint(len(candidate))] {
				files[i].IsNameUnique = true
			}
		}
	}
	return files
}

// hashCandidates are the parts of a script's name that may be a hash: all of it,
// what follows its last separator, and its last 8 characters, since a hash of
// Vite may contain a separator.
func hashCandidates(name string) []string {
	name = scriptExtension.ReplaceAllString(path.Base(name), "")
	out := []string{name}
	if at := strings.LastIndexAny(name, "-._~"); at >= 0 && len(name)-at-1 >= 8 {
		out = append(out, name[at+1:])
	}
	if at := len(name) - 9; at > 0 && strings.ContainsRune("-._", rune(name[at])) {
		out = append(out, name[at+1:])
	}
	return out
}

// isHash tells a hash from words, numbers and versions.
func isHash(text string) bool {
	if len(text) < 8 || !hashCharacters.MatchString(text) || !strings.ContainsFunc(text, unicode.IsLetter) {
		return false
	}
	parts := strings.FieldsFunc(text, func(c rune) bool { return c == '-' || c == '_' })
	// A longer hash is in hexadecimal and has no separators.
	if len(parts) > 1 && len(text) > 8 {
		return false
	}
	if len(parts) == 1 && strings.ToUpper(text) == text {
		return true
	}
	for _, part := range parts {
		if !plainWord.MatchString(part) {
			return true
		}
	}
	return false
}

// Read turns the source map into a table. With writeDebugID it first gives the
// script and its map an id, which changes both files.
func (f ScriptFile) Read(writeDebugID bool) (*File, error) {
	content, err := os.ReadFile(f.Map)
	if err != nil {
		return nil, readable(err)
	}
	var code []byte
	if f.Code != "" {
		if code, err = os.ReadFile(f.Code); err != nil {
			return nil, readable(err)
		}
		if isBytecode(code) {
			code = nil
		}
	}
	var id string
	if writeDebugID {
		if code == nil {
			return nil, errors.New("has no script beside it to write a debug id into")
		}
		newCode, newMap, written, err := WriteDebugID(code, content)
		if err != nil {
			return nil, fmt.Errorf("cannot be used: %w", err)
		}
		// The script goes first: one that has its id shows a later run that the map
		// is still to be moved, while a moved map could not tell it from a new one.
		if !bytes.Equal(newCode, code) {
			if err := replaceFile(f.Code, newCode); err != nil {
				return nil, err
			}
		}
		if !bytes.Equal(newMap, content) {
			if err := replaceFile(f.Map, newMap); err != nil {
				return nil, err
			}
		}
		id, code, content = written, newCode, newMap
	} else if id, content, err = ReadDebugID(code, content); err != nil {
		return nil, fmt.Errorf("cannot be used: %w", err)
	}
	table, err := ReadSourceMap(Script{Map: content, Code: code})
	if err != nil {
		return nil, fmt.Errorf("cannot be used: %w", err)
	}
	return &File{
		Kind: JavaScript, Name: f.Name, Path: f.Map, ImageID: normalID(id), Platform: f.Platform,
		IsNameUnique: f.IsNameUnique, NamesUnknown: table.NamesUnknown, Table: table.Table,
	}, nil
}

// isBytecode tells a bundle Hermes compiled from a script.
func isBytecode(code []byte) bool {
	return bytes.HasPrefix(code, []byte{0xc6, 0x1f, 0xbc, 0x03})
}

func normalID(id string) string {
	return strings.ToLower(strings.ReplaceAll(id, "-", ""))
}

// replaceFile swaps a file's content in one step and keeps its permissions.
func replaceFile(at string, content []byte) error {
	info, err := os.Stat(at)
	if err != nil {
		return readable(err)
	}
	next, err := os.CreateTemp(filepath.Dir(at), ".voidhash-*")
	if err != nil {
		return readable(err)
	}
	defer os.Remove(next.Name())
	_, err = next.Write(content)
	if closed := next.Close(); err == nil {
		err = closed
	}
	if err == nil {
		err = os.Chmod(next.Name(), info.Mode().Perm())
	}
	if err == nil {
		err = os.Rename(next.Name(), at)
	}
	return readable(err)
}

// ReadDebugSymbolFiles reads a dSYM, or every dSYM in a folder such as an Xcode
// archive.
func ReadDebugSymbolFiles(root string) ([]File, error) {
	info, err := os.Stat(root)
	if err != nil {
		return nil, readable(err)
	}
	paths := []string{}
	if !info.IsDir() {
		if strings.HasSuffix(root, ".zip") {
			return nil, errors.New("is an archive; unpack it first")
		}
		paths = append(paths, root)
	} else if err := filepath.WalkDir(root, func(at string, entry fs.DirEntry, err error) error {
		if err != nil {
			return readable(err)
		}
		if entry.Type().IsRegular() && strings.HasSuffix(filepath.ToSlash(filepath.Dir(at)), ".dSYM/Contents/Resources/DWARF") {
			paths = append(paths, at)
		}
		return nil
	}); err != nil {
		return nil, err
	}
	if len(paths) == 0 {
		return nil, errors.New("has no dSYM; Xcode writes one when the build's Debug Information Format is \"DWARF with dSYM File\"")
	}
	sort.Strings(paths)
	files := []File{}
	for _, at := range paths {
		images, err := readImages(at)
		if err != nil {
			return nil, fmt.Errorf("cannot be used: %w", err)
		}
		for _, image := range images {
			files = append(files, File{
				Kind: Apple, Name: fmt.Sprintf("%s (%s)", filepath.Base(at), image.Architecture), Path: at,
				ImageID: image.ID, Table: image.Table,
			})
		}
	}
	return files, nil
}

func readImages(at string) ([]Image, error) {
	file, err := os.Open(at)
	if err != nil {
		return nil, readable(err)
	}
	defer file.Close()
	return ReadDebugSymbols(file)
}

// ReadMappingFile reads the mapping.txt R8 or ProGuard wrote.
func ReadMappingFile(at string) (*File, error) {
	content, err := os.ReadFile(at)
	if err != nil {
		return nil, readable(err)
	}
	mapping, err := ReadMapping(content)
	if err != nil {
		return nil, fmt.Errorf("cannot be used: %w", err)
	}
	return &File{Kind: Android, Name: filepath.Base(at), Path: at, ImageID: normalID(mapping.ID), Platform: "android", Table: mapping.Table}, nil
}

// readable says what is wrong with a file without repeating its path, which the
// caller shows.
func readable(err error) error {
	switch {
	case err == nil:
		return nil
	case errors.Is(err, fs.ErrNotExist):
		return errors.New("does not exist")
	case errors.Is(err, fs.ErrPermission):
		return errors.New("cannot be read or changed: permission denied")
	}
	var failure *fs.PathError
	if errors.As(err, &failure) {
		return failure.Err
	}
	return err
}
