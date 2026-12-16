package ads

import (
	"context"
	"fmt"
	"io"
	"os"
	"path/filepath"
	"strings"

	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
)

// secretPrompt describes a secret a command needs. A secret is piped in or
// typed at a prompt that does not show it; as a flag's value it would stay
// in the shell's history and show in the process list.
type secretPrompt struct {
	// What names the secret: "access token".
	What string
	// Message is the question asked on a terminal.
	Message string
	// PipeUsage shows how to pipe it in: "voidhash ads connect <account> --token-stdin < token.txt".
	PipeUsage string
}

// readSecret returns the secret: all of standard input when fromStdin, else
// what the person types on a terminal, else a usage failure that says how
// to pipe it in.
func readSecret(ctx context.Context, app *cli.App, fromStdin bool, ask secretPrompt) (string, error) {
	if fromStdin {
		if app.StdinTTY {
			return "", cli.Usagef("Pipe the %s into standard input.", ask.What).WithHint("Run it as: " + ask.PipeUsage)
		}
		piped, err := io.ReadAll(app.Stdin)
		if err != nil {
			return "", cli.Failf("Could not read the %s from standard input: %v", ask.What, err)
		}
		secret := strings.TrimSpace(string(piped))
		if secret == "" {
			return "", cli.Usagef("Nothing was piped in as the %s.", ask.What).WithHint("Run it as: " + ask.PipeUsage)
		}
		return secret, nil
	}
	if !app.IsInteractive() {
		return "", cli.Usagef("Missing the %s.", ask.What).WithHint("There is no terminal to ask in; pipe it in: " + ask.PipeUsage)
	}
	for {
		secret, err := app.AskSecret(ctx, ask.Message)
		if err != nil {
			return "", err
		}
		if secret != "" {
			return secret, nil
		}
		fmt.Fprintln(app.Stderr, "Paste it, then press Enter.")
	}
}

// inputFile reads a credential or configuration without putting its contents in diagnostics.
func inputFile(app *cli.App, file, what string) (string, error) {
	var data []byte
	var err error
	if file == "-" {
		if app.StdinTTY {
			return "", cli.Usagef("Pipe the %s into standard input or name a file.", what)
		}
		data, err = io.ReadAll(app.Stdin)
	} else {
		if !filepath.IsAbs(file) {
			file = filepath.Join(app.Dir, file)
		}
		data, err = os.ReadFile(file)
	}
	if err != nil {
		return "", cli.Usagef("Could not read the %s.", what).WithHint("Check the file path and permissions.")
	}
	value := strings.TrimSpace(string(data))
	if value == "" {
		return "", cli.Usagef("The %s is empty.", what)
	}
	return value, nil
}
