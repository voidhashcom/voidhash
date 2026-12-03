# @voidhash/rust

## 0.2.0

### Minor Changes

- Create and change Meta campaigns, ad groups and ads: the `ads` group gains create, update, duplicate, archive and delete for each, reads an ad group's targeting, and reads a campaign again from Meta (`syncCampaign`) before you decide from its budget or status. What a change answers is the object the reads answer, with the delivery status `unknown` while it could not be read back; an `Idempotency-Key` makes a create with the same body safe to repeat, and `ad_write_outcome_unknown` means to look before sending one again. The `ad_accounts` group gains an account's management settings (whether its ads can be changed, the defaults new ads use and the daily budget limit), the options to choose from, and registering an image; only a person can turn managing on or raise the limit, in Studio. Ad accounts carry `isManagementEnabled`, and the changes report's decisions carry who made them (`madeBy`). The `assets` group can add files: `createUpload` describes the request that sends a file to storage, and `create` adds it to the library.
- Experiments carry an audience: who an A/B test may enroll (only new end users, conditions on their traits and app, static cohorts, and the share of them it takes), set with `audience` when updating an experiment and read on the experiment with `firstStartedAt`, when it first started. An experiment's results report `exposuresLeftOut`: end users shown an arm whom an audience of new end users left out of every number, because they turned out not to be new.

### Patch Changes

- The generated API clients accept `nitro-ui` as the value of the `x-sdk` request header, which the NitroUI SDK sends.
- The generated API clients, and the Node SDK's management client, send `templateProducts` and `templateLinks` when creating a paywall from a template, read a template's `products` and `links`, and read a paywall build's `warnings`.
- Feature flag overrides and rules can name every member of a static cohort, with the identity type `cohort` and the cohort's id.
- The Go module path is `github.com/voidhashcom/voidhash/libraries/go`, so `go get` installs the library straight from the repository; replace `github.com/voidhashcom/voidhash-go` in your imports. The Rust crate builds from its own files, so it installs as a Git dependency.

Changes to this library, newest first. Each released version is listed here.
