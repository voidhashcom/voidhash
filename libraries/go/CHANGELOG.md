# @voidhash/go

## 0.7.1

### Patch Changes

- Send events to `https://api.voidhash.com` by default so capture works without an ingest URL override. Custom ingest URLs still take precedence.

## 0.7.0

### Minor Changes

- Send a website's payments to its Meta Pixel and preview them first (`ListWebsiteDestinations`, `PreviewWebsiteDestination`, `UpsertWebsiteDestination`, `DeleteWebsiteDestination`), and read the event name and id to send from the browser (`GetWebsiteConversionEvent`). Compare what ad platforms report with what Voidhash measured (`ReportMeasurement`, `ListMeasurementScopes` and the calls that save scopes), and check that payments were recorded (`ReportPaymentCoverage`).

## 0.6.0

### Minor Changes

- Send push notifications about a topic with `topicId`, or past an app's limits, quiet hours and topics with `isTransactional`. Sends and deliveries report how many devices were held for quiet hours, over a limit, unsubscribed or dropped, and the API's push limits, quiet hours and topics can be managed. In the CLI, `voidhash push send` takes `--topic` and `--transactional`, and `voidhash push topics` lists the topics. Update before turning limits on: older versions may fail to read the new statuses.
- Send your own events to Meta, Google and TikTok as conversions. `adConversionMappings` lists, creates, changes and deletes which events are sent, under which name and with what value. The new `installation.attributed` webhook event says where each install came from. See [Send your own events](https://voidhash.com/docs/ads-integration#send-your-own-events).
- List App Store refund requests with the reason, your answer and Apple's decision, and choose what to ask Apple for one person. Every server library adds refund requests to its client, and the CLI adds `voidhash refund` with the settings and policies that answer requests for you.
- Send push notifications with an image, buttons and words in several languages, to a cohort, or at a later time. The Go, PHP and Rust clients add `cancel` for one that is still scheduled, as Node.js has it. The CLI adds `voidhash push cancel`, and `voidhash push list` shows how many devices reported a notification under DELIVERED; the number it showed there before is now ACCEPTED.

  In Rust, `CreatePushNotificationBodyJsonEncoding` has new fields, so a struct literal must name them.

- List the events your app sent in the last 90 days, with the types of their properties: `schema.getEvents()` in Node, `Schema.Events` in Go, `schema->events()` in PHP and `schema().events()` in Rust.
- Evaluating feature flags takes `context.traits`: attributes of the person Voidhash has not stored, for that evaluation only. They answer before the person's stored attributes in targeting rules and A/B test audiences, and are not saved.
- A flow build now lists everything the flow does outside itself (`capabilities`): the products it sells, the links it opens, the permissions it asks for, and what it asks of the app, sends and records. It is null for a build that is not ready. A build also says whether the flow was set to keep people in it (`isHardPaywall`). Both are null for builds made before they were recorded.
- Breaking change for management clients. Use flows, locations and flow templates in place of paywalls, paywall locations and paywall templates. Update generated method calls, IDs (`flowId` and `locationId`) and error handling together. Node clients now use `flows`, `locations` and `flowTemplates`.

  The SDK resolver keeps its existing name and accepts optional headers for package flags, draw list version and identity generation.

- A flow that sells builds and deploys before its products are set up in a store, and an older build can always be deployed again unless it was withdrawn. What is missing in a store is a warning on the build: besides `product-not-in-store`, `no-store-connected` and `store-connections-failing`, a build can warn of `product-one-environment`, `product-no-base-plan` and `offer-not-in-store`.
- Read what links and ads earn by bringing people back to an app they already have: `analytics.reportReengagement` answers by link or campaign. The attribution settings have `reengagement`, for how many days a link is credited and whether recently active people count, and links have `reengagementCount`.
- Read referrals from your server. `referrals` lists your referral programs and the friends who joined with both people's rewards, and cancels a reward that is still waiting. The `referral.rewarded` webhook event announces every reward given. See [Reward referrals](https://voidhash.com/docs/guides/referrals).
- Keep a push notification in the inbox inside your app with `saveToInbox`, until `inboxExpiresAt`, or send it only there with `isInboxOnly`. A sent notification says how many people got it in their inbox and how many read it. In the CLI, `voidhash push send` takes `--inbox`, `--inbox-only` and `--inbox-until`.
- Report errors from your backend with `captureError`, and list, resolve or ignore the errors of your apps with `voidhash error`. The Node.js library also reads and resolves them through `errorIssues`.
- Breaking change for management clients: flows no longer have a type. Flows and flow templates no longer have `kind`, creating a flow no longer takes it, and listing flow templates no longer filters by it and returns every template. Remove `kind` from these calls.
- Make one-time links that redeem a web purchase in the app. `redemptions.create` takes the Checkout Session of a payment to your own Stripe account and returns the link; you can list and read redemptions, and hear about them with the `purchase.redeemed` and `purchase.redemption_expired` webhooks. The CLI adds `voidhash redemption`.
- Make the stacks of release builds readable. `voidhash symbols upload` takes source maps, dSYMs and R8 mappings, and the errors of that build then show your functions, files and lines, also those from before the upload. `voidhash symbols list` and `delete` manage what was uploaded, and `voidhash error view` shows the command to run when symbols are missing. The server libraries add `symbols` to their client, and each error says whether its stack has the symbols it needs. See [Readable stacks](https://voidhash.com/docs/guides/error-tracking#readable-stacks).
- Give and spend credits from your server. `credits` creates transactions under an idempotency key, reads a person's balances and lists what changed them; a person with too few credits is an answer, not an error. The `credits.changed` webhook event announces every change. See [Sell and spend credits](https://voidhash.com/docs/guides/credits).
- Remove the client methods and types for managing paywall components, registry publishing and installs, and development sessions. Paywall builds and deployments are unchanged.
- Remove the operation for restoring a withdrawn paywall build. Withdrawn packages cannot be deployed again. To ship a fix, change the design and deploy a new build.
- Breaking change: the resource that lists a project's locations is now named for flows. Rename these in your code; the old names are gone and the requests are unchanged.

  | Library | Before                                | After                              |
  | ------- | ------------------------------------- | ---------------------------------- |
  | Go      | `client.Paywalls.Locations(ctx)`      | `client.Flows.Locations(ctx)`      |
  | Go      | `voidhash.PaywallsService`            | `voidhash.FlowsService`            |
  | Go      | `voidhash.PaywallLocation`            | `voidhash.Location`                |
  | PHP     | `$client->paywalls->locations()`      | `$client->flows->locations()`      |
  | PHP     | `Voidhash\Resources\PaywallsResource` | `Voidhash\Resources\FlowsResource` |
  | Rust    | `client.paywalls().locations()`       | `client.flows().locations()`       |
  | Rust    | `voidhash::client::PaywallsApi`       | `voidhash::client::FlowsApi`       |

- Set the preview messengers show for an attribution link, list the links people created in your app, and read how many installs each link brought. The CLI adds `--preview-title`, `--preview-description` and `--preview-image` to `voidhash ads link create` and `edit`, `--created-in-app` to `voidhash ads link list`, and `--app-link-web-url` to `voidhash ads attribution edit`.
- Read whether an app verifies signed identity: its mode, its public keys, and how many requests for signed-in people were signed, by app version.
- Evaluating feature flags takes `isExposureRecorded`: send `false` to give a person their A/B test variant without counting them in the test, and evaluate again where the flag takes effect. A/B tests carry `flagExposure`, when their flags count a person, and results `exposuresAtFetch`, how many people an older app version had counted as it fetched the flags.
- Change what a person's attributes hold without reading them first. `updatePerson()` adds to numbers (`increment`), adds to and removes from lists of text (`addToList`, `removeFromList`), sets attributes, also only once (`set`, `setOnce`), and removes them (`unset`). A call applies whole or not at all. In apps and on the web it is kept on the device until Voidhash has it, and counts once however often it is sent. In the server SDKs, pass an operation id to send a change again safely. `voidhash person edit` takes the same operations, and feature flags can target people whose list or text contains a value.

### Patch Changes

- The request that registers a push device takes `enabled` and `permission`: whether the app's own switch for push notifications is on, and what the system lets the app show.
- Corrected two schema descriptions that still said "paywall" where they mean a flow.
- A flow preview delivered to a paired device now carries `lease`, a signed permission to show that build on that device for a few minutes.
- Clarify that withdrawn paywall packages stay blocked. A location can report up to 200 distinct withdrawn package hashes. To ship a fix, change the package and deploy a build with a different digest.
- Support signed flow delivery. With trusted signing keys installed, the flow presenter verifies the package and assignment before display and rejects expired, withdrawn or replayed assignments.

## 0.5.0

### Minor Changes

- Track earnings from ads shown in your app by network, format, ad unit and currency. Compare ad revenue with store proceeds.
- Manage attribution links, SDK measurement settings and conversion destinations. Inspect installs, connect Apple Ads accounts and report on keywords and Apple postbacks. Ad reports distinguish unavailable results from measured zeroes.

## 0.4.0

### Minor Changes

- Automations use version 2 of the definition format, and a `version: 1` definition is refused with `invalid_request`. A definition now has `version: 2`, a `trigger` whose fields sit beside its `type` (such as `{ "type": "event", "event": "$subscription.created" }`), `settings`, typed `variables` (`{ id, name, value: { key, value } }`), the first step's id as `entry`, and `steps`. Each step is `{ id, type, name, next, ...fields }`: its fields hold operands (a fixed value, a variable such as the `person` with a `field` like `traits.plan`, or an earlier step's result) instead of text templates, `next` maps each exit by name to the step it leads to, and loops (`repeat`, `for-each`, `while`) run their `body` and then continue by `done`. Type names and values are kebab-case (`person-signed-up`, `send-push`, `every-time`). `getCatalog` lists the triggers, steps, actions, functions, condition operators and readable fields with their exits and results. A run's steps are listed per visit, with `sequence`, `visit`, `round`, the `exit` taken and its `result`, and a visit the run ended in while it waited or acted (by an exit event, a cancel or an archive) is `stopped`; stats count each step's runs and visits, those stopped there among them, and break them down by exit; a test reports each visit with a one-sentence `summary` and an `outcome`. Issues no longer carry `nodeId`: their `path` names the step, as in `steps.welcome.action.payload.title`.
- Push notifications can be sent through Expo's push service. A push configuration of type `expo` takes an optional `accessToken`, needed only when your Expo project requires one to send; it is stored encrypted, a read shows only `hasAccessToken`, and `null` removes it. Register a device with provider `expo` and its Expo push token (`ExponentPushToken[...]` or `ExpoPushToken[...]`) as `platformToken`; `platform` may be left out for it, and `bundleId` and `environment` are ignored. Registering the same Expo push token again without `platform` keeps the platform it was registered with. `platform` stays required with `apns` and `fcm`. In the Go and Rust libraries the registration's `platform` is now optional (a pointer in Go, an `Option` in Rust), so code that sets it needs a small change. An Expo push token is accepted only with `expo`, and `expo` accepts only an Expo push token.
- Import people in bulk with `personImports`. Create an import (`mode` is `fill`, which sets only the email, name and traits a person does not have yet, or `overwrite`), send its rows in batches of up to 1,000 with `addRows` (each row has a `rowNumber`, a `distinctId` and optionally `email`, `name`, `signedUpAt`, `traits`, a push `device` and a `stripeCustomerId`), then `conclude` it with the number of rows sent. An import keeps the `fileFingerprint` and `mappingFingerprint` you give it, so an interrupted upload can check it continues the same file with the same column mapping. Voidhash then creates or updates a person for every row. A row's `device` (`provider` `apns`, `fcm` or `expo`, `platform`, which an `expo` device may leave out, `token`, and for APNs `bundleId` and `environment`) links a push token to the person; an Expo push token goes under `expo` and only there, so a row that mixes them fails with `device_token_invalid`; a token another person owns, or one the push service reported as no longer valid, is left as it is and the row carries a warning. A row's `stripeCustomerId` makes the purchases Stripe reports for that customer the person's, including those reported before the import; a customer that belongs to another person stays theirs, with a warning. `get` reports the import's progress and counts, `listRows` reports each row's outcome (`created`, `updated`, `unchanged`, `failed` or `pending`) and any warning, `cancel` stops it at once, and `retry` writes again the rows of a failed import that could not be written, for 30 days after it ended.
- Update the generated API clients for mobile flow preview sessions and build delivery.
- Retrieving an agent project's file or folder also returns `path`, the folders above it from the top of its space, each with its id and name.
- Adds agent projects and their own files: `AgentProjectsList` and `AgentProjectsGet`, and `AgentProjectFilesList`, `AgentProjectFilesGet`, `AgentProjectFilesCreate`, `AgentProjectFilesUpdate`, `AgentProjectFilesArchive`, `AgentProjectFilesUnarchive`, `AgentProjectFilesDelete`, `AgentProjectFilesGetContent` and `AgentProjectFilesSetContent`. The new `AgentProjectFileKind` and `AgentProjectFileSpace` values share names with `FileKind` and `ParticipantKind`, so their constants are renamed: `Board`, `Folder`, `FileKindDashboard` and `FileKindReport` are now `FileKindBoard`, `FileKindFolder`, `FileKindFileKindDashboard` and `FileKindFileKindReport`, and `ParticipantKindBot` and `ParticipantKindUser` are now `Bot` and `User`.
- Notices are read in the project inbox. `InboxItemJsonEncoding` has `Notice`: for an item whose `SubjectType` is `notice` (`Kind` `notice`, `Actor` `system`, `Title` the notice's title) it holds the notice's `Type`, `Category`, `Body`, `IsUrgent` and `ResolvedAt`. A project's inbox lists the notices its organization sent the person, and reading or archiving one there applies in every project of the organization. `NoticesList`, `NoticesGetUnreadCount`, `NoticesMarkRead`, `NoticesArchive` and `NoticesUnarchive` are removed with their types; use `InboxList`, `InboxGetUnreadCount`, `InboxMarkRead`, `InboxArchive` and `InboxUnarchive` instead. Notice preferences are unchanged. `InboxListParams` has `IsNotice` (`InboxListParamsIsNoticeTrue` or `InboxListParamsIsNoticeFalse`), which lists only the notices. The unnamed list type `Arrays4` (the removed notice ids) is gone, and `Arrays5` to `Arrays8` are now `Arrays4` to `Arrays7`.
- `NoticePreferencesJsonEncoding` has `Channels`, whether email and desktop notifications are on at all, and `Events`, the channels each of the person's own events (`AgentAsks`, `ChatFinished`, `Mentioned`) is sent on, as the person chose; `UpdateNoticePreferencesBodyJsonEncoding` takes either of them. Turning an event on for a channel it is not sent on fails with `invalid_request` (`notification_channel_not_offered`). The new `NotificationChannel` values share the name `email` with `FeatureFlagIdentityType`, so its constants are renamed: `Cohort`, `DistinctId`, `Email`, `ExternalId` and `PersonId` are now `FeatureFlagIdentityTypeCohort`, `FeatureFlagIdentityTypeDistinctId`, `FeatureFlagIdentityTypeEmail`, `FeatureFlagIdentityTypeExternalId` and `FeatureFlagIdentityTypePersonId`.

### Patch Changes

- Notice preferences list the `run_stopped` event (an agent run you started stopped before finishing), and an inbox notice's `category` may be `run_stopped`; in Go its type is the new `InboxNoticeCategory`. The preference descriptions now say that an event's or category's choice is kept while its whole channel is off, an agent project file's `revision` starts at 0, and a file you can't see is answered "There is no <id> here, or it is in the trash." like a missing one.
- The README now calls a Voidhash project an app, as the dashboard and the documentation do, and points to API keys under **Settings → API keys**. Option names such as `projectId`, environment variables and the API are unchanged: a project in the API is the app you see in the dashboard.
- Error messages call a project an app, as Studio does: looking up a person by a distinct id no one has now fails with a message that begins "This app has no person with". Error codes and fields are unchanged.

## 0.3.0

### Minor Changes

- Paywalls carry `isHardPaywall`: whether a paywall is meant to keep people until they buy, so apps add no close button to a screen of it that has no way out. Set it when updating a paywall; it applies to the paywall's next build. A location's resolved paywall names `screensWithoutExit` in its flow package: the screens a person can't leave without buying, where apps show their own close button.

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
