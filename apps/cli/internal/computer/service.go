package computer

import (
	"bytes"
	"context"
	"encoding/xml"
	"errors"
	"fmt"
	"io/fs"
	"os"
	"path/filepath"
	"strconv"
	"strings"
	"time"
)

// Service keeps the program running in the background for the person: a
// launchd agent on macOS, a systemd user service on Linux. It starts when
// they sign in to the computer.
type Service struct {
	Paths  Paths
	APIURL string
	Home   string
	GOOS   string
	// ConfigHome is XDG_CONFIG_HOME.
	ConfigHome string
	UID        int
	// Run runs a program of the operating system to its end and returns
	// what it printed.
	Run func(ctx context.Context, name string, args ...string) (exitCode int, output string, err error)
	// Sleep waits, ending early with ctx.
	Sleep func(ctx context.Context, d time.Duration) error
}

// ErrNoService is returned where this computer has nothing to keep a
// program running with, such as a Linux without systemd.
var ErrNoService = errors.New("this computer has no service manager the CLI knows")

// Supported reports whether agents can work on computers with this
// operating system.
func Supported(goos string) bool { return goos == "darwin" || goos == "linux" }

func (s Service) name() string {
	if s.GOOS == "darwin" {
		return "com.voidhash.computer." + s.Paths.Deployment
	}
	return "voidhash-computer-" + s.Paths.Deployment + ".service"
}

func (s Service) file() string {
	if s.GOOS == "darwin" {
		return filepath.Join(s.Home, "Library", "LaunchAgents", s.name()+".plist")
	}
	base := s.ConfigHome
	if base == "" {
		base = filepath.Join(s.Home, ".config")
	}
	return filepath.Join(base, "systemd", "user", s.name())
}

// Installed reports whether the service is set up.
func (s Service) Installed() bool {
	_, err := os.Stat(s.file())
	return err == nil
}

// Install copies program to a place of its own, as the CLI's may move with
// a package manager, and starts the service, or starts it again with the
// new copy. lingers is false when it will stop once the person signs out of
// a Linux computer.
func (s Service) Install(ctx context.Context, program string) (lingers bool, err error) {
	data, err := os.ReadFile(program)
	if err != nil {
		return false, err
	}
	if err := os.MkdirAll(filepath.Dir(s.Paths.Program), 0o700); err != nil {
		return false, err
	}
	if program != s.Paths.Program {
		if err := replaceFile(s.Paths.Program, data, 0o755); err != nil {
			return false, err
		}
	}
	if err := os.MkdirAll(filepath.Dir(s.Paths.LogFile()), 0o700); err != nil {
		return false, err
	}
	if err := os.MkdirAll(filepath.Dir(s.file()), 0o755); err != nil {
		return false, err
	}
	if s.GOOS == "darwin" {
		return true, s.installLaunchd(ctx)
	}
	return s.installSystemd(ctx)
}

func (s Service) installLaunchd(ctx context.Context) error {
	if err := replaceFile(s.file(), s.plist(), 0o644); err != nil {
		return err
	}
	domain := "gui/" + strconv.Itoa(s.UID)
	if _, _, err := s.Run(ctx, "launchctl", "bootout", domain+"/"+s.name()); err != nil {
		return err
	}
	// The earlier one may take a while to end, and launchd refuses its name
	// until it has.
	var output string
	for attempt := 0; attempt < 30; attempt++ {
		code, printed, err := s.Run(ctx, "launchctl", "bootstrap", domain, s.file())
		if err != nil {
			return err
		}
		if code == 0 {
			return nil
		}
		output = printed
		if err := s.Sleep(ctx, time.Second); err != nil {
			return err
		}
	}
	return fmt.Errorf("launchctl: %s", oneLine(output))
}

func (s Service) installSystemd(ctx context.Context) (lingers bool, err error) {
	if code, _, err := s.Run(ctx, "systemctl", "--user", "show-environment"); err != nil || code != 0 {
		if ctx.Err() != nil {
			return false, ctx.Err()
		}
		return false, ErrNoService
	}
	if err := replaceFile(s.file(), s.unit(), 0o644); err != nil {
		return false, err
	}
	for _, args := range [][]string{{"daemon-reload"}, {"enable", s.name()}, {"restart", s.name()}} {
		code, output, err := s.Run(ctx, "systemctl", append([]string{"--user"}, args...)...)
		if err != nil {
			return false, err
		}
		if code != 0 {
			return false, fmt.Errorf("systemctl: %s", oneLine(output))
		}
	}
	code, _, err := s.Run(ctx, "loginctl", "enable-linger")
	return err == nil && code == 0, ctx.Err()
}

// Remove stops the service and removes it. The program's copy stays while
// another server's service may run it.
func (s Service) Remove(ctx context.Context) error {
	if !s.Installed() {
		return nil
	}
	if s.GOOS == "darwin" {
		if _, _, err := s.Run(ctx, "launchctl", "bootout", "gui/"+strconv.Itoa(s.UID)+"/"+s.name()); err != nil {
			return err
		}
	} else if _, _, err := s.Run(ctx, "systemctl", "--user", "disable", "--now", s.name()); err != nil {
		return err
	}
	if err := os.Remove(s.file()); err != nil && !errors.Is(err, fs.ErrNotExist) {
		return err
	}
	return nil
}

// plist is the launchd agent. Only an exit with a failure starts it again:
// it ends well once the computer is disconnected.
func (s Service) plist() []byte {
	text := func(value string) string {
		var escaped bytes.Buffer
		_ = xml.EscapeText(&escaped, []byte(value))
		return escaped.String()
	}
	log := text(filepath.Join(filepath.Dir(s.Paths.LogFile()), "service.log"))
	return []byte(`<?xml version="1.0" encoding="UTF-8"?>
<!DOCTYPE plist PUBLIC "-//Apple//DTD PLIST 1.0//EN" "http://www.apple.com/DTDs/PropertyList-1.0.dtd">
<plist version="1.0">
<dict>
  <key>Label</key>
  <string>` + text(s.name()) + `</string>
  <key>ProgramArguments</key>
  <array>
    <string>` + text(s.Paths.Program) + `</string>
    <string>computer</string>
    <string>--service</string>
    <string>--api-url</string>
    <string>` + text(s.APIURL) + `</string>
  </array>
  <key>EnvironmentVariables</key>
  <dict>
    <key>HOME</key>
    <string>` + text(s.Home) + `</string>
  </dict>
  <key>RunAtLoad</key>
  <true/>
  <key>KeepAlive</key>
  <dict>
    <key>SuccessfulExit</key>
    <false/>
  </dict>
  <key>ProcessType</key>
  <string>Interactive</string>
  <key>ExitTimeOut</key>
  <integer>30</integer>
  <key>StandardOutPath</key>
  <string>` + log + `</string>
  <key>StandardErrorPath</key>
  <string>` + log + `</string>
</dict>
</plist>
`)
}

// unit is the systemd user service.
func (s Service) unit() []byte {
	quoted := func(value string) string {
		return `"` + strings.NewReplacer(`\`, `\\`, `"`, `\"`, `%`, `%%`).Replace(value) + `"`
	}
	return []byte(`[Unit]
Description=Voidhash agents on this computer
StartLimitIntervalSec=0

[Service]
Environment=` + quoted("HOME="+s.Home) + `
ExecStart=` + quoted(s.Paths.Program) + ` computer --service --api-url ` + quoted(s.APIURL) + `
Restart=on-failure
RestartSec=10
KillMode=mixed
TimeoutStopSec=30

[Install]
WantedBy=default.target
`)
}

func oneLine(text string) string { return strings.Join(strings.Fields(text), " ") }
