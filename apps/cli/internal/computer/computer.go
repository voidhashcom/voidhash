// Package computer connects this computer to a person's Voidhash account, so
// agents they start in Voidhash can work on it.
//
// The work is done by a program of its own that ships beside the CLI and
// runs in the background as a service of the person's ([Service]). This
// package keeps what connects it ([Credential]), and tells it what the
// person allows over a socket on this computer ([Control]). The program and
// the desktop app read the same files.
package computer

import (
	"encoding/json"
	"errors"
	"io/fs"
	"net/url"
	"os"
	"path/filepath"
	"regexp"
	"strings"
)

// Paths is where the program keeps what is its own, all under
// ~/.voidhash-agents and apart for each Voidhash server.
type Paths struct {
	// Deployment is the server's host and port as a file name.
	Deployment string
	// StateDir holds the program's state for the server.
	StateDir string
	// Program is the copy of the program the service runs.
	Program string
}

var unsafeInName = regexp.MustCompile(`[^a-z0-9.-]`)

// PathsFor are the paths for the server at apiOrigin.
func PathsFor(home, apiOrigin string) Paths {
	host := apiOrigin
	if parsed, err := url.Parse(apiOrigin); err == nil && parsed.Host != "" {
		host = parsed.Host
	}
	deployment := unsafeInName.ReplaceAllString(strings.ToLower(host), "_")
	root := filepath.Join(home, ".voidhash-agents")
	return Paths{
		Deployment: deployment,
		StateDir:   filepath.Join(root, "computers", deployment),
		Program:    filepath.Join(root, "bin", "voidhash-tui"),
	}
}

// LogFile is where the program writes what it does.
func (p Paths) LogFile() string { return filepath.Join(p.StateDir, "logs", "computer.log") }

func (p Paths) credentialFile() string { return filepath.Join(p.StateDir, "credential.json") }
func (p Paths) controlFile() string    { return filepath.Join(p.StateDir, "control.json") }

// Account is the person a computer is connected to.
type Account struct {
	Email string `json:"email"`
	ID    string `json:"id"`
}

// Credential connects this computer, and opens nothing else.
type Credential struct {
	APIURL   string  `json:"apiUrl"`
	DeviceID string  `json:"deviceId"`
	Secret   string  `json:"secret"`
	Name     string  `json:"name"`
	Account  Account `json:"account"`
}

// ReadCredential is what connects this computer, or nil when nothing does.
func ReadCredential(paths Paths) (*Credential, error) {
	data, err := os.ReadFile(paths.credentialFile())
	if errors.Is(err, fs.ErrNotExist) {
		return nil, nil
	}
	if err != nil {
		return nil, err
	}
	var credential Credential
	if err := json.Unmarshal(data, &credential); err != nil || credential.Secret == "" {
		// The program reads it the same way: as none.
		return nil, nil
	}
	return &credential, nil
}

// WriteCredential keeps what connects this computer, readable by the person
// only.
func WriteCredential(paths Paths, credential Credential) error {
	data, err := json.MarshalIndent(credential, "", "  ")
	if err != nil {
		return err
	}
	if err := os.MkdirAll(paths.StateDir, 0o700); err != nil {
		return err
	}
	return replaceFile(paths.credentialFile(), append(data, '\n'), 0o600)
}

// ForgetCredential removes what connects this computer.
func ForgetCredential(paths Paths) error {
	if err := os.Remove(paths.credentialFile()); err != nil && !errors.Is(err, fs.ErrNotExist) {
		return err
	}
	return nil
}

// replaceFile writes a file whole or not at all. A program that runs from
// the file keeps the one it started from.
func replaceFile(path string, data []byte, mode fs.FileMode) error {
	temporary, err := os.CreateTemp(filepath.Dir(path), "."+filepath.Base(path)+".*")
	if err != nil {
		return err
	}
	defer os.Remove(temporary.Name())
	_, err = temporary.Write(data)
	if closeErr := temporary.Close(); err == nil {
		err = closeErr
	}
	if err == nil {
		err = os.Chmod(temporary.Name(), mode)
	}
	if err != nil {
		return err
	}
	return os.Rename(temporary.Name(), path)
}
