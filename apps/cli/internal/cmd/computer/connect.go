package computer

import (
	"bytes"
	"context"
	"encoding/json"
	"errors"
	"fmt"
	"io"
	"net/http"
	"os"
	"path/filepath"
	"strings"
	"time"

	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/apps/cli/internal/computer"
)

// connectWithin is how long the program may take to start and reach
// Voidhash. The first start reads the person's shell and may be slow.
const connectWithin = 45 * time.Second

// machine is this computer as one run of the CLI sees it.
type machine struct {
	app     *cli.App
	apiURL  string
	paths   computer.Paths
	control computer.Control
	service computer.Service
}

func newMachine(app *cli.App) (*machine, error) {
	if !computer.Supported(app.GOOS) {
		return nil, cli.Failf("Agents can't work on Windows computers yet.")
	}
	settings, err := app.Config()
	if err != nil {
		return nil, err
	}
	apiURL := app.APIOrigin(settings)
	paths := computer.PathsFor(app.Home, apiURL)
	return &machine{
		app: app, apiURL: apiURL, paths: paths,
		control: computer.Control{Paths: paths},
		service: computer.Service{
			Paths: paths, APIURL: apiURL, Home: app.Home, GOOS: app.GOOS,
			ConfigHome: app.Getenv("XDG_CONFIG_HOME"), UID: os.Getuid(), Sleep: app.Sleep,
			Run: func(ctx context.Context, name string, args ...string) (int, string, error) {
				app.Debugf("%s %s", name, strings.Join(args, " "))
				var output bytes.Buffer
				code, err := app.RunProcess(ctx, cli.Process{Name: name, Args: args, Dir: app.Home, Stdout: &output, Stderr: &output})
				return code, output.String(), err
			},
		},
	}, nil
}

// credential is what connects this computer, or nil.
func (m *machine) credential() (*computer.Credential, error) {
	credential, err := computer.ReadCredential(m.paths)
	if err != nil {
		return nil, cli.Failf("Could not read what connects this computer: %v.", err)
	}
	return credential, nil
}

// request calls one of the server's computer endpoints with token.
func (m *machine) request(ctx context.Context, method, path, token string, body, into any) error {
	encoded, err := json.Marshal(body)
	if err != nil {
		return err
	}
	request, err := http.NewRequestWithContext(ctx, method, m.apiURL+path, bytes.NewReader(encoded))
	if err != nil {
		return err
	}
	request.Header.Set("Authorization", "Bearer "+token)
	request.Header.Set("Content-Type", "application/json")
	request.Header.Set("User-Agent", "voidhash-cli/"+m.app.Version)
	response, err := m.app.HTTPClient().Do(request)
	if err != nil {
		if ctx.Err() != nil {
			return ctx.Err()
		}
		return &cli.UserError{Message: fmt.Sprintf("Could not reach Voidhash on %s.", m.apiURL), Hint: "Check your connection, then try again.", Cause: err}
	}
	defer response.Body.Close()
	answer, err := io.ReadAll(response.Body)
	if err != nil {
		return &cli.UserError{Message: "Voidhash's answer could not be read.", Cause: err}
	}
	if response.StatusCode >= 300 {
		return newRefusal(response.StatusCode, answer)
	}
	if into == nil {
		return nil
	}
	if err := json.Unmarshal(answer, into); err != nil {
		return &cli.UserError{Message: "Voidhash's answer could not be read.", Cause: err}
	}
	return nil
}

// refusal is a server's reason not to do what it was asked.
type refusal struct {
	status  int
	message string
}

func newRefusal(status int, answer []byte) *refusal {
	var said struct {
		Message string `json:"message"`
	}
	_ = json.Unmarshal(answer, &said)
	return &refusal{status: status, message: said.Message}
}

func (r *refusal) Error() string {
	switch {
	case r.status == http.StatusNotFound:
		return "This Voidhash server can't run agents on your computer."
	case r.message == "":
		return fmt.Sprintf("Voidhash refused it (status %d).", r.status)
	}
	return r.message
}

// token is the credential the person is signed in to the CLI with.
func (m *machine) token(ctx context.Context) (string, error) {
	credential, err := m.app.Credentials(ctx).Resolve(ctx, m.apiURL)
	if err != nil {
		return "", cli.Failf("%v.", err)
	}
	if credential == nil {
		return "", &cli.UserError{Message: "You are not signed in.", Hint: "Run 'voidhash login' first.", ExitCode: cli.ExitUnauthenticated}
	}
	return credential.Token, nil
}

// isOffered reports whether the person could connect this computer. Any
// failure to find out is a no.
func (m *machine) isOffered(ctx context.Context) bool {
	if _, found := m.app.Companion(); !found {
		return false
	}
	token, err := m.token(ctx)
	if err != nil {
		return false
	}
	var answer struct {
		IsOffered bool `json:"isOffered"`
	}
	err = m.request(ctx, http.MethodGet, "/api/agent-devices", token, nil, &answer)
	return err == nil && answer.IsOffered
}

// disconnectFromAccount ends the credential on the server. A computer
// removed there already is disconnected.
func (m *machine) disconnectFromAccount(ctx context.Context, credential *computer.Credential) error {
	err := m.request(ctx, http.MethodDelete, "/api/agent-devices/self", credential.Secret, nil, nil)
	var refused *refusal
	if errors.As(err, &refused) && refused.status == http.StatusGone {
		return nil
	}
	return err
}

// connect connects this computer to the account the person is signed in
// with and starts the program, or starts it again with the CLI's own
// version of it. name is what the computer is called; empty for its host
// name.
func (m *machine) connect(ctx context.Context, name string, yes bool) (*computer.Status, error) {
	app := m.app
	session, err := app.Session(ctx)
	if err != nil {
		return nil, err
	}
	if session.IsKey() {
		return nil, cli.Failf("An app's secret key can't connect a computer.").WithHint("Sign in as yourself with 'voidhash login'.")
	}
	program, found := app.Companion()
	if !found {
		return nil, cli.Failf("The program that runs agents is not installed beside the CLI.").
			WithHint("Install the CLI again: https://voidhash.com/docs/cli")
	}
	credential, err := m.credential()
	if err != nil {
		return nil, err
	}
	account := computer.Account{Email: string(session.Person.Email), ID: session.Person.Id}
	if credential != nil && credential.Account.ID != account.ID {
		question := fmt.Sprintf("This computer is connected to %s. Connect it to %s instead?", credential.Account.Email, account.Email)
		if err := app.ConfirmChange(ctx, yes, question); err != nil {
			return nil, err
		}
		if err := m.disconnect(ctx, credential); err != nil {
			return nil, err
		}
		credential = nil
	}
	if credential == nil {
		if name == "" {
			name = strings.TrimSuffix(app.Hostname, ".local")
		}
		if credential, err = m.register(ctx, name, account); err != nil {
			return nil, err
		}
	}

	// The desktop app may run the program now; the service takes over.
	_ = m.control.Stop(ctx)
	lingers, err := m.service.Install(ctx, program)
	switch {
	case ctx.Err() != nil:
		return nil, ctx.Err()
	case errors.Is(err, computer.ErrNoService):
		return nil, cli.Failf("Nothing here can keep a program running in the background: systemd was not found.").
			WithHint(fmt.Sprintf("Keep this running yourself: %s computer --api-url %s", program, m.apiURL))
	case err != nil:
		return nil, cli.Failf("Could not start the program that runs agents: %v.", err)
	}
	if !lingers {
		app.Warnf("Agents stop when you sign out of this computer. To keep them running, run 'sudo loginctl enable-linger $USER'.")
	}
	return m.waitUntilConnected(ctx, credential)
}

func (m *machine) register(ctx context.Context, name string, account computer.Account) (*computer.Credential, error) {
	token, err := m.token(ctx)
	if err != nil {
		return nil, err
	}
	var registered struct {
		DeviceID string `json:"deviceId"`
		Secret   string `json:"secret"`
	}
	body := map[string]string{"name": name, "platform": m.app.GOOS}
	if err := m.request(ctx, http.MethodPost, "/api/agent-devices", token, body, &registered); err != nil {
		return nil, err
	}
	credential := computer.Credential{
		APIURL: m.apiURL, DeviceID: registered.DeviceID, Secret: registered.Secret, Name: name, Account: account,
	}
	if err := computer.WriteCredential(m.paths, credential); err != nil {
		// Without the file nothing here could ever end it.
		_ = m.disconnectFromAccount(ctx, &credential)
		return nil, cli.Failf("Could not write to %s: %v.", m.paths.StateDir, err)
	}
	return &credential, nil
}

// waitUntilConnected waits for the program to reach Voidhash and to have
// looked for the agents it can run.
func (m *machine) waitUntilConnected(ctx context.Context, credential *computer.Credential) (*computer.Status, error) {
	m.app.Notef("Connecting…")
	var last *computer.Status
	for deadline := m.app.Now().Add(connectWithin); m.app.Now().Before(deadline); {
		if status, err := m.control.Status(ctx); err == nil && status.DeviceID == credential.DeviceID {
			last = status
			if status.Connection == computer.Connected && status.Engines != nil {
				return status, nil
			}
		}
		if err := m.app.Sleep(ctx, 500*time.Millisecond); err != nil {
			return nil, err
		}
	}
	if last == nil {
		return nil, cli.Failf("The program that runs agents did not start.").WithHint("Its log is " + m.paths.LogFile())
	}
	return last, nil
}

// disconnect ends the program and everything that connects this computer.
func (m *machine) disconnect(ctx context.Context, credential *computer.Credential) error {
	if err := m.disconnectFromAccount(ctx, credential); err != nil {
		return err
	}
	if err := m.service.Remove(ctx); err != nil {
		return cli.Failf("Could not stop the program that runs agents: %v.", err)
	}
	// One the desktop app runs.
	_ = m.control.Stop(ctx)
	if err := computer.ForgetCredential(m.paths); err != nil {
		return cli.Failf("Could not remove %s: %v.", m.paths.StateDir, err)
	}
	return nil
}

// folderPath is a folder as the person names it, as a full path.
func folderPath(app *cli.App, name string) string {
	if name == "" {
		return app.Dir
	}
	if name == "~" || strings.HasPrefix(name, "~"+string(filepath.Separator)) {
		return filepath.Join(app.Home, name[1:])
	}
	if !filepath.IsAbs(name) {
		return filepath.Join(app.Dir, name)
	}
	return filepath.Clean(name)
}

// realPath is the folder's path with links followed, which is how the
// program names it. A folder that is gone keeps the path it was given.
func realPath(folder string) string {
	if resolved, err := filepath.EvalSymlinks(folder); err == nil {
		return resolved
	}
	return folder
}

// allow lets agents work in a folder. trust says whether they use the
// folder's own settings; when nil, the person is asked on a terminal.
func (m *machine) allow(ctx context.Context, folder string, trust *bool) error {
	status, err := m.control.ChangeFolder(ctx, "grant", folder)
	if err != nil {
		return controlError(err)
	}
	for _, entry := range status.Folders {
		if entry.Path == realPath(folder) && entry.Trusted && trust == nil {
			return nil
		}
	}
	if trust == nil {
		trusted := false
		if m.app.IsInteractive() {
			trusted, err = m.app.Prompter().Confirm(ctx, "Use the folder's own Claude Code and Codex settings too? Its hooks and MCP servers can run programs as you.", true)
			if err != nil {
				return err
			}
		}
		trust = &trusted
	}
	action := "untrust"
	if *trust {
		action = "trust"
	}
	_, err = m.control.ChangeFolder(ctx, action, folder)
	return controlError(err)
}

// controlError is a failure of the program's as the CLI shows it.
func controlError(err error) error {
	var refused *computer.Refused
	switch {
	case err == nil:
		return nil
	case errors.Is(err, computer.ErrNotRunning):
		return cli.Failf("The program that runs agents is not running on this computer.").
			WithHint("Start it with 'voidhash computer connect'.")
	case errors.As(err, &refused):
		return cli.Failf("%s", refused.Message)
	}
	return err
}
