package cli

import (
	"os"
	"path/filepath"
)

// companionName is the program that ships beside the CLI: the screen
// `voidhash` opens on a terminal, and what runs agents on a person's
// computer (`voidhash computer`).
const companionName = "voidhash-tui"

func ownExecutable() (string, error) {
	executable, err := os.Executable()
	if err != nil {
		return "", err
	}
	return filepath.EvalSymlinks(executable)
}

// Companion is the path of the program beside the CLI, or of the one
// VOIDHASH_TUI names, which a source checkout sets. found is false where
// none is installed.
func (a *App) Companion() (path string, found bool) {
	if named := a.Getenv("VOIDHASH_TUI"); named != "" {
		return named, true
	}
	executable, err := a.Executable()
	if err != nil {
		return "", false
	}
	path = filepath.Join(filepath.Dir(executable), companionName)
	if a.GOOS == "windows" {
		path += ".exe"
	}
	info, err := os.Stat(path)
	return path, err == nil && !info.IsDir()
}
