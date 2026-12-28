package computer

import (
	"bytes"
	"context"
	"encoding/json"
	"errors"
	"io"
	"net"
	"net/http"
	"os"
	"time"
)

// Status is what the program that runs says of itself.
type Status struct {
	Version    string  `json:"version"`
	DeviceID   string  `json:"deviceId"`
	Name       string  `json:"name"`
	Account    Account `json:"account"`
	Connection string  `json:"connection"`
	FullAccess bool    `json:"fullAccess"`
	// Engines are nil until the program looked for them.
	Engines  []Engine `json:"engines"`
	Folders  []Folder `json:"folders"`
	Sessions int      `json:"sessions"`
	Busy     bool     `json:"busy"`
}

// The states of a program's connection to Voidhash.
const (
	Connected   = "connected"
	NeedsUpdate = "needs_update"
	Replaced    = "replaced"
)

// Engine is a coding agent looked for on this computer.
type Engine struct {
	Engine    string  `json:"engine"`
	Installed bool    `json:"installed"`
	Version   *string `json:"version"`
	SignedIn  *bool   `json:"signedIn"`
}

// Folder is a folder agents were allowed to work in. Granted is false once
// another folder took its place.
type Folder struct {
	Path    string `json:"path"`
	Granted bool   `json:"granted"`
	Trusted bool   `json:"trusted"`
}

// ErrNotRunning is returned when no program answers on this computer.
var ErrNotRunning = errors.New("the computer's program is not running")

// Refused is the program's reason not to do what it was told.
type Refused struct {
	Code    string `json:"error"`
	Message string `json:"message"`
}

func (r *Refused) Error() string { return r.Message }

// Control asks and tells the program that runs. What it allows can only be
// said here, on this computer.
type Control struct{ Paths Paths }

const answerWithin = 15 * time.Second

func (c Control) call(ctx context.Context, method, path string, body, into any) error {
	data, err := os.ReadFile(c.Paths.controlFile())
	if err != nil {
		return ErrNotRunning
	}
	var file struct {
		Socket string `json:"socket"`
	}
	if err := json.Unmarshal(data, &file); err != nil || file.Socket == "" {
		return ErrNotRunning
	}
	encoded, err := json.Marshal(body)
	if err != nil {
		return err
	}
	ctx, cancel := context.WithTimeout(ctx, answerWithin)
	defer cancel()
	request, err := http.NewRequestWithContext(ctx, method, "http://computer"+path, bytes.NewReader(encoded))
	if err != nil {
		return err
	}
	transport := &http.Transport{
		DisableKeepAlives: true,
		DialContext: func(ctx context.Context, _, _ string) (net.Conn, error) {
			return (&net.Dialer{}).DialContext(ctx, "unix", file.Socket)
		},
	}
	response, err := transport.RoundTrip(request)
	if err != nil {
		return ErrNotRunning
	}
	defer response.Body.Close()
	answer, err := io.ReadAll(response.Body)
	if err != nil {
		return ErrNotRunning
	}
	if response.StatusCode >= 300 {
		refused := &Refused{Message: "The program could not do that"}
		_ = json.Unmarshal(answer, refused)
		return refused
	}
	if into == nil {
		return nil
	}
	return json.Unmarshal(answer, into)
}

// Status asks the program for its state; it fails with [ErrNotRunning]
// when none runs.
func (c Control) Status(ctx context.Context) (*Status, error) {
	var status Status
	if err := c.call(ctx, http.MethodGet, "/status", nil, &status); err != nil {
		return nil, err
	}
	return &status, nil
}

// ChangeFolder allows ("grant") or forbids ("revoke") agents to work in a
// folder, and makes them use its own settings ("trust") or not ("untrust").
func (c Control) ChangeFolder(ctx context.Context, action, path string) (*Status, error) {
	var status Status
	if err := c.call(ctx, http.MethodPost, "/folders", map[string]string{"action": action, "path": path}, &status); err != nil {
		return nil, err
	}
	return &status, nil
}

// SetFullAccess allows agents to work without asking on this computer, or
// not.
func (c Control) SetFullAccess(ctx context.Context, allowed bool) error {
	return c.call(ctx, http.MethodPost, "/full-access", map[string]bool{"allowed": allowed}, nil)
}

// Stop ends the program.
func (c Control) Stop(ctx context.Context) error {
	return c.call(ctx, http.MethodPost, "/stop", map[string]string{}, nil)
}
