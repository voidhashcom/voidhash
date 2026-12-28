// Package computer holds `voidhash computer`: letting agents a person starts
// in Voidhash work on this computer.
package computer

import (
	"context"
	"errors"
	"fmt"
	"strings"

	"github.com/spf13/cobra"

	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
	"github.com/voidhashcom/voidhash/apps/cli/internal/computer"
)

// New creates `voidhash computer`.
func New(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "computer",
		Short: "Let agents you start in Voidhash work on this computer.",
		Long:  "Let agents you start in Voidhash work on this computer, with its simulators, devices and tools. They run in the background as you, with the Claude Code or Codex installed here, and only in the folders you allow.",
	}
	cmd.AddCommand(newConnect(app), newStatus(app), newDisconnect(app), newFolder(app), newFullAccess(app))
	return cmd
}

func newConnect(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "connect",
		Short: "Connect this computer to your Voidhash account.",
		Long:  "Connect this computer to your Voidhash account and keep it connected in the background, also after a restart. Only you can start agents on it. Run it again to restart the program or update it to the CLI's version.",
		Example: `voidhash computer connect
voidhash computer connect --folder ~/code/app --name "Work Mac"`,
	}
	name := cmd.Flags().String("name", "", "What to call this `computer` in Voidhash (default: its host name)")
	folders := cli.AddStringsFlag(cmd, "folder", "", "Let agents work in this `folder`; repeat for more (default: asks about the current one)")
	yes := cli.AddYesFlag(cmd)
	cmd.RunE = func(cmd *cobra.Command, _ []string) error {
		ctx := cmd.Context()
		m, err := newMachine(app)
		if err != nil {
			return err
		}
		status, err := m.connect(ctx, *name, *yes)
		if err != nil {
			return err
		}
		for _, folder := range *folders {
			if err := m.allow(ctx, folderPath(app, folder), nil); err != nil {
				return err
			}
		}
		if len(*folders) == 0 && len(allowed(status)) == 0 && app.IsInteractive() && app.Dir != app.Home {
			agreed, err := app.Prompter().Confirm(ctx, fmt.Sprintf("Let agents work in %s?", cli.Printable(app.Dir)), true)
			if err != nil {
				return err
			}
			if agreed {
				if err := m.allow(ctx, app.Dir, nil); err != nil {
					return err
				}
			}
		}
		if status, err = m.control.Status(ctx); err != nil {
			return controlError(err)
		}
		if status.Connection == computer.Connected {
			app.Printf("Connected this computer to %s.\n", cli.Printable(status.Account.Email))
		} else {
			app.Println("The program runs, but has not reached Voidhash yet. It keeps trying.")
		}
		printStatus(app, status)
		return nil
	}
	return cmd
}

// Offer asks, at the end of `voidhash init`, whether agents may work in the
// directory. It asks nothing where they can't, and changes nothing unless
// the person says yes.
func Offer(ctx context.Context, app *cli.App) error {
	m, err := newMachine(app)
	if err != nil || app.Dir == app.Home || !m.isOffered(ctx) {
		return nil
	}
	if status, err := m.control.Status(ctx); err == nil {
		for _, folder := range allowed(status) {
			if folder.Path == realPath(app.Dir) {
				return nil
			}
		}
	}
	agreed, err := app.Prompter().Confirm(ctx, "Let agents you start in Voidhash work in this directory, on this computer?", false)
	if err != nil || !agreed {
		return err
	}
	return Here(ctx, app)
}

// Here connects this computer, when it isn't yet, and lets agents work in
// the directory.
func Here(ctx context.Context, app *cli.App) error {
	m, err := newMachine(app)
	if err != nil {
		return err
	}
	if _, err := m.control.Status(ctx); err != nil {
		if _, err := m.connect(ctx, "", false); err != nil {
			return err
		}
	}
	if err := m.allow(ctx, app.Dir, nil); err != nil {
		return err
	}
	app.Println("Agents can work here: choose this computer when you start a thread in Voidhash.")
	return nil
}

func newStatus(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "status",
		Short: "Show whether this computer is connected, and what agents may do on it.",
	}
	asJSON := cmd.Flags().Bool("json", false, "Print it as JSON, for scripts")
	cmd.RunE = func(cmd *cobra.Command, _ []string) error {
		m, err := newMachine(app)
		if err != nil {
			return err
		}
		credential, err := m.credential()
		if err != nil {
			return err
		}
		var status *computer.Status
		if credential != nil {
			if status, err = m.control.Status(cmd.Context()); err != nil && !errors.Is(err, computer.ErrNotRunning) {
				return controlError(err)
			}
		}
		if *asJSON {
			return app.PrintJSON(map[string]any{
				"isConnected":  credential != nil,
				"isRunning":    status != nil,
				"isBackground": m.service.Installed(),
				"computer":     status,
			})
		}
		switch {
		case credential == nil:
			app.Println("This computer is not connected. Connect it with 'voidhash computer connect'.")
		case status == nil:
			app.Printf("This computer is connected to %s, but the program that runs agents is not running.\n", cli.Printable(credential.Account.Email))
			app.Println("Start it with 'voidhash computer connect'.")
		default:
			app.Printf("%s, for %s.\n", connectionText(status), cli.Printable(status.Account.Email))
			printStatus(app, status)
		}
		return nil
	}
	return cmd
}

func connectionText(status *computer.Status) string {
	switch status.Connection {
	case computer.Connected:
		return "Connected"
	case computer.NeedsUpdate:
		return "Not connected: the CLI needs an update"
	case computer.Replaced:
		return "Not connected: another computer uses this one's connection"
	default:
		return "Connecting"
	}
}

// allowed are the folders agents may work in now.
func allowed(status *computer.Status) []computer.Folder {
	var folders []computer.Folder
	for _, folder := range status.Folders {
		if folder.Granted {
			folders = append(folders, folder)
		}
	}
	return folders
}

var engineNames = map[string]string{"claude-code": "Claude Code", "codex": "Codex"}

func printStatus(app *cli.App, status *computer.Status) {
	var folders []string
	for _, folder := range allowed(status) {
		folders = append(folders, cli.Printable(folder.Path))
	}
	if len(folders) == 0 {
		folders = []string{"none; allow one with 'voidhash computer folder add'"}
	}
	var engines []string
	for _, engine := range status.Engines {
		name, known := engineNames[engine.Engine]
		if !known || !engine.Installed {
			continue
		}
		if engine.Version != nil {
			name += " " + cli.Printable(*engine.Version)
		}
		if engine.SignedIn != nil && !*engine.SignedIn {
			name += " (not signed in)"
		}
		engines = append(engines, name)
	}
	agents := strings.Join(engines, ", ")
	switch {
	case status.Engines == nil:
		agents = "looking for them"
	case agents == "":
		agents = "none; install Claude Code or Codex, then run 'voidhash computer connect'"
	}
	access := "off"
	if status.FullAccess {
		access = "on"
	}
	app.Println(cli.FormatFields([]cli.Field{
		{Label: "Computer", Value: cli.Printable(status.Name)},
		{Label: "Folders", Value: strings.Join(folders, "\n")},
		{Label: "Agents", Value: agents},
		{Label: "Full access", Value: access},
	}))
}

func newDisconnect(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "disconnect",
		Short: "Disconnect this computer and stop the agents working on it.",
		Long:  "Disconnect this computer from your account and stop the agents working on it. Your folders and the threads in Voidhash stay.",
	}
	yes := cli.AddYesFlag(cmd)
	cmd.RunE = func(cmd *cobra.Command, _ []string) error {
		ctx := cmd.Context()
		m, err := newMachine(app)
		if err != nil {
			return err
		}
		credential, err := m.credential()
		if err != nil {
			return err
		}
		if credential == nil {
			// A program without its credential ends by itself; its service stays.
			if err := m.service.Remove(ctx); err != nil {
				return cli.Failf("Could not remove the background service: %v.", err)
			}
			app.Println("This computer is not connected.")
			return nil
		}
		if status, err := m.control.Status(ctx); err == nil && status.Busy {
			if err := app.ConfirmChange(ctx, *yes, "An agent is working on this computer. Stop it and disconnect?"); err != nil {
				return err
			}
		}
		if err := m.disconnect(ctx, credential); err != nil {
			return err
		}
		app.Println("Disconnected this computer.")
		return nil
	}
	return cmd
}

func newFolder(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "folder",
		Short: "Choose the folders agents may work in on this computer.",
		Long:  "Choose the folders agents may work in on this computer. This can only be done here, never from Voidhash.",
	}
	folderArg := cli.Arg{Name: "folder", Help: "The folder (default: the current directory)", Optional: true}

	add := &cobra.Command{
		Use:   "add",
		Short: "Let agents work in a folder and the folders inside it.",
		Example: `voidhash computer folder add
voidhash computer folder add ~/code/app --trust`,
	}
	trust := add.Flags().Bool("trust", false, "Also use the folder's own Claude Code and Codex settings, whose hooks and MCP servers run programs as you (default: asks)")
	add.RunE = func(cmd *cobra.Command, args []string) error {
		m, err := newMachine(app)
		if err != nil {
			return err
		}
		folder := folderPath(app, cli.ArgAt(args, 0))
		var said *bool
		if cli.Changed(cmd, "trust") {
			said = trust
		}
		if err := m.allow(cmd.Context(), folder, said); err != nil {
			return err
		}
		app.Printf("Agents may work in %s.\n", cli.Printable(folder))
		return nil
	}
	cli.SetArgs(add, folderArg)

	remove := &cobra.Command{
		Use:   "remove",
		Short: "Stop agents from working in a folder.",
		RunE: func(cmd *cobra.Command, args []string) error {
			m, err := newMachine(app)
			if err != nil {
				return err
			}
			ctx := cmd.Context()
			status, err := m.control.Status(ctx)
			if err != nil {
				return controlError(err)
			}
			folder := realPath(folderPath(app, cli.ArgAt(args, 0)))
			kind := cli.ItemKind[computer.Folder]{
				Noun:        "folder",
				ID:          func(entry computer.Folder) string { return entry.Path },
				Label:       func(entry computer.Folder) string { return entry.Path },
				ListCommand: "voidhash computer folder list",
			}
			entry, err := cli.FindItem(kind, status.Folders, folder)
			if err != nil {
				return err
			}
			if status, err = m.control.ChangeFolder(ctx, "revoke", entry.Path); err != nil {
				return controlError(err)
			}
			for _, folder := range allowed(status) {
				if folder.Path == entry.Path {
					return cli.Failf("%s is a worktree of a folder agents may work in.", cli.Printable(entry.Path)).
						WithHint("Remove that folder instead.")
				}
			}
			app.Printf("Agents can no longer work in %s.\n", cli.Printable(entry.Path))
			return nil
		},
	}
	cli.SetArgs(remove, folderArg)

	list := &cobra.Command{
		Use:   "list",
		Short: "List the folders agents may work in.",
	}
	asJSON := list.Flags().Bool("json", false, "Print them as JSON, for scripts")
	list.RunE = func(cmd *cobra.Command, _ []string) error {
		m, err := newMachine(app)
		if err != nil {
			return err
		}
		status, err := m.control.Status(cmd.Context())
		if err != nil {
			return controlError(err)
		}
		folders := allowed(status)
		if *asJSON {
			return app.PrintJSON(append([]computer.Folder{}, folders...))
		}
		cli.PrintTable(app, []cli.Column[computer.Folder]{
			{Header: "FOLDER", Cell: func(folder computer.Folder) string { return cli.Printable(folder.Path) }},
			{Header: "OWN SETTINGS", Cell: func(folder computer.Folder) string {
				if folder.Trusted {
					return "used"
				}
				return "not used"
			}},
		}, folders, "Agents may not work in any folder yet. Allow one with 'voidhash computer folder add'.")
		return nil
	}
	cmd.AddCommand(add, remove, list)
	return cmd
}

func newFullAccess(app *cli.App) *cobra.Command {
	cmd := &cobra.Command{
		Use:   "full-access",
		Short: "Allow or forbid agents to work without asking on this computer.",
		Long:  "Allow or forbid Full Access on this computer: threads set to it then run commands and change files, also outside their folder, without asking you. It is off until you allow it, which can only be done here.",
		Example: `voidhash computer full-access on
voidhash computer full-access off`,
		RunE: func(cmd *cobra.Command, args []string) error {
			m, err := newMachine(app)
			if err != nil {
				return err
			}
			var allowed bool
			switch cli.ArgAt(args, 0) {
			case "on":
				allowed = true
			case "off":
			default:
				return cli.Usagef("Say on or off.").WithHint("voidhash computer full-access <on|off>")
			}
			if err := m.control.SetFullAccess(cmd.Context(), allowed); err != nil {
				return controlError(err)
			}
			if allowed {
				app.Println("Threads with Full Access now work on this computer without asking.")
			} else {
				app.Println("Full Access is off on this computer.")
			}
			return nil
		},
	}
	cli.SetArgs(cmd, cli.Arg{Name: "on|off", Help: "Whether agents may work without asking"})
	return cmd
}
