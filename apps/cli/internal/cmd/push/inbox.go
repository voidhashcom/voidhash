package push

import (
	"fmt"

	"github.com/spf13/cobra"

	"github.com/voidhashcom/voidhash/apps/cli/internal/cli"
)

// inboxFlags say whether a message goes to the inbox the app shows, beside the push or without one.
type inboxFlags struct {
	too, only *bool
	until     *string
}

func addInboxFlags(cmd *cobra.Command) inboxFlags {
	return inboxFlags{
		too:   cmd.Flags().Bool("inbox", false, "Also save it to the inbox your app shows, for people without push notifications too"),
		only:  cmd.Flags().Bool("inbox-only", false, "Save it to the inbox and send no push notification"),
		until: cmd.Flags().String("inbox-until", "", "When it leaves the inbox: a `time` written as for --at, at most 90 days after it goes out; 30 days after without one"),
	}
}

// addTo puts the flags passed into the send's payload.
func (f inboxFlags) addTo(app *cli.App, payload map[string]any) error {
	if *f.until != "" {
		if !*f.too && !*f.only {
			return cli.Usagef("--inbox-until needs --inbox or --inbox-only.")
		}
		until, err := timeFlag(app, "--inbox-until", *f.until, "Leave --inbox-until out to keep it for 30 days.")
		if err != nil {
			return err
		}
		payload["inboxExpiresAt"] = until
	}
	if *f.only {
		payload["isInboxOnly"] = true
	} else if *f.too {
		payload["saveToInbox"] = true
	}
	return nil
}

func people(count int) string {
	if count == 1 {
		return "1 person"
	}
	return fmt.Sprintf("%d people", count)
}
