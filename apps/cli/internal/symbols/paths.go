package symbols

import (
	"os"
	"path"
	"path/filepath"
	"regexp"
	"strings"
)

var (
	urlScheme  = regexp.MustCompile(`^[a-z][a-z0-9+.-]*://+`)
	homeFolder = regexp.MustCompile(`^/(?:Users|home)/[^/]+/`)
	driveName  = regexp.MustCompile(`^[A-Za-z]:/`)
)

// Folders whose content somebody else wrote. A path is cut where one starts, so
// it says which package a file is from and not where that was installed.
var dependencyFolders = []string{
	"/node_modules/",
	"/SourcePackages/checkouts/",
	"/Pods/",
}

// sourcePaths shortens the paths a build wrote down to the part that means
// something on any machine.
type sourcePaths struct {
	roots []string
}

// newSourcePaths finds the folder the app was built in: the working directory
// when sources are inside it, otherwise the folder the app's own absolute paths
// have in common.
func newSourcePaths(sources []string) sourcePaths {
	common := ""
	inWorkingDirectory := false
	working := workingDirectory()
	for _, source := range sources {
		source = plainPath(source)
		if !isAbsolute(source) || isToolchainPath(source) || cutDependency(source) != source {
			continue
		}
		if working != "" && strings.HasPrefix(source, working+"/") {
			inWorkingDirectory = true
			continue
		}
		folder := path.Dir(source)
		if common == "" {
			common = folder
			continue
		}
		for common != "/" && common != "." && folder != common && !strings.HasPrefix(folder, common+"/") {
			common = path.Dir(common)
		}
	}
	out := sourcePaths{}
	if inWorkingDirectory {
		out.roots = append(out.roots, working+"/")
	}
	// A root this short is no build folder, only what unrelated paths share.
	if strings.Count(common, "/") > 1 {
		out.roots = append(out.roots, common+"/")
	}
	return out
}

func (p sourcePaths) clean(source string) string {
	source = plainPath(source)
	if source == "" || strings.Contains(source, "<") {
		return ""
	}
	if cut := cutDependency(source); cut != source {
		return cut
	}
	for _, root := range p.roots {
		if strings.HasPrefix(source, root) {
			return strings.TrimPrefix(source, root)
		}
	}
	return homeFolder.ReplaceAllString(source, "~/")
}

// plainPath takes off what bundlers put around a path: schemes such as
// webpack://, a query, and leading "./" and "../".
func plainPath(source string) string {
	source = strings.ReplaceAll(source, `\`, "/")
	if scheme := urlScheme.FindString(source); scheme != "" {
		rest := strings.TrimPrefix(source, scheme)
		switch {
		case strings.HasPrefix(scheme, "file:"):
			source = "/" + rest
		case strings.HasPrefix(scheme, "webpack"):
			// webpack://<package>/./src/main.ts
			if _, inside, found := strings.Cut(rest, "/"); found {
				rest = inside
			}
			source = strings.TrimPrefix(rest, "/")
		default:
			source = rest
		}
		if at := strings.IndexByte(source, '?'); at > 0 {
			source = source[:at]
		}
	}
	if source == "" {
		return ""
	}
	// Turbopack's name for the app's folder.
	source = path.Clean(strings.TrimPrefix(source, "[project]/"))
	for strings.HasPrefix(source, "../") {
		source = source[len("../"):]
	}
	if source == "." || source == ".." {
		return ""
	}
	return source
}

func cutDependency(source string) string {
	for _, folder := range dependencyFolders {
		if at := strings.LastIndex(source, folder); at >= 0 {
			return source[at+1:]
		}
	}
	return source
}

func isAbsolute(source string) bool {
	return strings.HasPrefix(source, "/") || driveName.MatchString(source)
}

// isToolchainPath reports files of Xcode or another toolchain, which say
// nothing about where the app was built.
func isToolchainPath(source string) bool {
	return strings.Contains(source, ".app/Contents/Developer/") ||
		strings.Contains(source, "/Library/Developer/") ||
		strings.Contains(source, "/DerivedData/") ||
		strings.HasPrefix(source, "/usr/") ||
		strings.Contains(source, "<")
}

func workingDirectory() string {
	directory, err := os.Getwd()
	if err != nil {
		return ""
	}
	directory = strings.TrimSuffix(filepath.ToSlash(directory), "/")
	if strings.Count(directory, "/") < 2 {
		return ""
	}
	return directory
}
