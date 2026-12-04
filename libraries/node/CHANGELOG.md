# @voidhash/node

## 0.5.0

### Minor Changes

- Paywalls carry `isHardPaywall`: whether a paywall is meant to keep people until they buy, so apps add no close button to a screen of it that has no way out. Set it when updating a paywall; it applies to the paywall's next build. A location's resolved paywall names `screensWithoutExit` in its flow package: the screens a person can't leave without buying, where apps show their own close button.

## 0.4.0

### Minor Changes

- Import App Store subscribers from before you connected the App Store. The Node client gains `payment_provider_history_imports.addIdentifiers`, `listIdentifiers` and `conclude`: start an App Store import, add the original transaction ids of your subscribers (each with your own user id when you have it), conclude it, and read what became of each id. The App Store is asked for every purchase's history and status, and imported purchases send no webhooks.
- Import Google Play subscribers from before you connected Google Play. A Google Play import takes each purchase's `purchaseToken` through `payment_provider_history_imports.addIdentifiers`, as an App Store import takes `transactionId`, and its report (`listIdentifiers`, which now takes an `outcome` filter) gains `no_longer_available` (Google Play no longer answers for a purchase that ended long ago), `not_paid` and `other_environment` (the store has the purchase in the other environment, such as a license tester's purchase in a production import) outcomes. Imported purchases send no webhooks and are not acknowledged.
- Grant a person a perk without a purchase, and revoke it. `voidhash person grant <person> <perk>` gives it for `--days`, `--until` a date or for life, and `voidhash person revoke <person> <grant>` takes it back; `voidhash person view` shows the grant behind access granted by hand. The Node client gains `persons.listGrants`, `persons.createGrant` and `persons.revokeGrant`. Access from a grant is reported with the source `manual` and the grant's id as `sourceId`.

  A person holds at most one active grant of a perk: when two persons who each hold one are merged, the grant that lasts longer stays and the other is revoked with `revokedBy.type` `system` and `revokedBy.id` `person_merge`; erasing a person revokes their grants the same way, with `person_erasure`.

- Create and change Meta campaigns, ad groups and ads: the `ads` group gains create, update, duplicate, archive and delete for each, reads an ad group's targeting, and reads a campaign again from Meta (`syncCampaign`) before you decide from its budget or status. What a change answers is the object the reads answer, with the delivery status `unknown` while it could not be read back; an `Idempotency-Key` makes a create with the same body safe to repeat, and `ad_write_outcome_unknown` means to look before sending one again. The `ad_accounts` group gains an account's management settings (whether its ads can be changed, the defaults new ads use and the daily budget limit), the options to choose from, and registering an image; only a person can turn managing on or raise the limit, in Studio. Ad accounts carry `isManagementEnabled`, and the changes report's decisions carry who made them (`madeBy`). The `assets` group can add files: `createUpload` describes the request that sends a file to storage, and `create` adds it to the library.
- Read the notes your team puts on days of a project's charts, such as "Price raised to 9.99" or "Outage": `analyticsAnnotations.list`, `get`, `create`, `update` and `delete`. Each annotation is on a day (`YYYY-MM-DD`), with an optional time of day, a title, an optional description, and who wrote it (`createdBy`; `authorName` names a bot or an API key, and is null for a person when read with a project secret key). `list` narrows by `from`, `to` and `search`, the latest day first. A project secret key can also `create`, `update` and `delete` annotations: one it creates has a null `createdBy`, and `authorName` is the key's name (null once the key is deleted). Updating an annotation never changes who wrote it. The `chart_markers` chart includes a project's annotations among its markers, as kind `annotation`, when the request names that kind in `options.knownMarkerKinds`.
- Experiments carry an audience: who an A/B test may enroll (only new end users, conditions on their traits and app, static cohorts, and the share of them it takes), set with `audience` in `experiments.update` and read on the experiment with `firstStartedAt`, when it first started. `experiments.getResults` reports `exposuresLeftOut`: end users shown an arm whom an audience of new end users left out of every number, because they turned out not to be new.
- New webhook events: `subscription.billing_issue` and `subscription.billing_recovered`, `subscription.uncancelled`, `subscription.paused` and `subscription.resumed`, `subscription.transferred` and `purchase.transferred`, and `perk_access.granted` and `perk_access.revoked`, which follow a person's access to a perk whatever gives it. `subscription.renewed` gains `convertedFromTrial`. The CLI's `webhook create` and `webhook edit` accept the new events and the `perk_access.*` group, and the Node SDK's `WEBHOOK_EVENT_TYPES` lists them.

### Patch Changes

- The generated API clients, and the Node SDK's management client, send `templateProducts` and `templateLinks` when creating a paywall from a template, read a template's `products` and `links`, and read a paywall build's `warnings`.
- The SDK depends on any Effect 4 release from 4.0.7 on (`effect@^4.0.7`) instead of exactly 4.0.7, so an app on a newer Effect 4 shares one copy with it, which `@voidhash/node/effect` needs.
- Every client API endpoint can now answer `429` with an `Api/SdkRateLimitedError` body and a `Retry-After` header, and the generated clients declare it.

## 0.3.0

### Minor Changes

- Read and write reports, documents with live analytics in a project's Files: `reports.get` and `reports.update` read and write a report's Markdown body, where each number and chart can show a period of its own, and `reports.createInsight`, `updateInsight` and `deleteInsight` manage the insights it shows, each a whole query that covers the last 30 days and compares with the period before unless it says otherwise. Files of kind `report` are created, listed, moved and trashed with `files`. A metric query can also compare with a fixed range, `comparisonRange`.

## 0.2.0

### Minor Changes

- `voidhash location bundle <location>... --out <dir>` writes the files an app ships to show a flow when a location can't be loaded: `<location>.json`, the location's answer, and `<location>.vhfp`, its flow package, checked against the answer's SHA-256. The answer is what a new anonymous person is shown in production, never a pin or a targeting rule, and the control arm of an A/B test, running or paused, which the command notes. While the build a location shows is withdrawn, it bundles the earlier build apps are served instead and warns. `--revision <location>=<n>` takes the answer for the interface revision the app presents the location at. The SDK stops showing the files after `notAfter`, 90 days from the day the command runs unless `--not-after` or `--no-expiry` says otherwise, so run it in the release build. Each result, and `--json`, says what an app's SDK needs to show the flow: its flow package format and the native components the build has no fallback for. Packages are written before answers, replacing files of the same names, and unchanged files are left untouched. A location that shows nothing, or has no build that can be served, is refused, and nothing is written.

  The Node SDK adds `paywallLocations.getDefaultAnswer`, which reads what a location answers a new anonymous person in production, in the shape the SDK's resolve returns, for an app at a given interface revision, with the A/B test whose control arm it is, a withdrawn build it passed over, and what an app's SDK needs to show its build.

- An experiment's arms keep the paywall build they started with. Deploying a paywall no longer changes what a running or paused experiment's arms show; `voidhash paywall deploy` names each arm that keeps another build. `voidhash experiment deploy-arm` moves one arm to another build, such as one that fixes a crash, and `voidhash experiment view` shows the build each arm keeps. `voidhash experiment conclude` says when the winner ran another build than the paywall's deployed one, which the locations show afterwards, and `--roll-out tested` deploys the build the winner ran first instead. The Node SDK's management client adds `experiments.deployVariant`; `experiments.conclude` takes an optional `rollOut`, experiments report `rolloutDifferences`, arm placements report their `builds` and `buildChanges`, and builds report `testArms`. `experiments.replaceVariants` now refuses a concluded or archived experiment, whose arms are the record of what it compared. Otherwise no existing method changes.
- The management client's paywall builds include `flowPackage.isFollowingTextSize`: whether the build's texts follow the text size the end user chose on their device. Builds made before flows did keep their designed sizes and report false.
- The management client's paywall builds include `missingTranslations`: each language a ready build shows partly untranslated, with how many texts have no translation out of how many.
- Withdraw a bad paywall build: `voidhash paywall withdraw <paywall> --build <number>` stops it being served anywhere, in production and test and in A/B test variants, after listing what each place shows instead; `voidhash paywall restore` serves it again, also a build older than the recent ones. `voidhash paywall view` marks withdrawn builds, `voidhash location show`, `pin`, `rule` and `voidhash experiment start` warn when a paywall's live build is withdrawn, and `voidhash location show`, `clear` and `archive` say to pause an A/B test running at the location. The Node.js management client adds `paywalls.withdrawBuild`, `paywalls.restoreBuild`, `paywalls.getBuildWithdrawal` and the `isWithdrawn` filter of `paywalls.listBuilds`, and builds carry `isWithdrawn` and `withdrawnAt`. The React Native SDK's generated API types include the optional `withdrawnPackages` of a paywall answer.
- A paywall build can be deployed to test before production. `voidhash paywall deploy --env test` makes a build live only for apps using a test key, without asking, and `--env production` promotes it; without `--env` a deploy reaches both, as before. A server that cannot deploy to one environment yet is reported as such, and nothing is deployed. `voidhash paywall view` and `list` say which build test has while it differs from production's. The Node SDK's management client adds `paywalls.setEnvironment`, which deploys a build to one environment, and builds report `isDeployedInTest` and `deployedToTestAt`. No existing method changes: `paywalls.deployBuild` still takes no payload and deploys to both, and the generated Go and PHP clients only gain `PaywallsSetEnvironment` / `paywallsSetEnvironment` and the new build fields.
- `voidhash paywall duplicate` copies a paywall's current design into a new paywall of the same project, made for the same locations, with nothing deployed or shown; `--name` and `--slug` name the copy. The Node SDK's management client adds `paywalls.duplicate`.
- `voidhash paywall create --template <template>` starts a paywall or onboarding flow as a template's design, and `voidhash paywall template list` lists the templates with the product slugs each sells. The Node SDK's management client adds `paywallTemplates.list` and `template` on `paywalls.create`.
- Move a store product mapping to another product of the same type and duration with everything recorded under it, and choose which of a product's store products it is sold as. The Node.js SDK adds `paymentProviderProducts.move`, `explainMove` and `sell`, and mappings carry `isSold`. The CLI adds `voidhash provider move` and `voidhash provider sell`, and `voidhash provider products` marks store products that are not offered to new buyers.

### Patch Changes

- `voidhash paywall delete` refuses before asking when a paywall is in use, and lists every place: a location showing it, a location's rule or pin naming it, or an A/B test placing it, for production or test keys. The Node SDK's management client adds `paywalls.listUses`, which lists those places.
- `voidhash provider map` asks, in a terminal, which store product a product sells when it already sells another one on that provider: the new one from now on, or the current one. `--sell` and `--keep` answer for scripts; without either, the current one stays sold and the command says how to sell the new one. Listings mark store products as sold, not offered or an earlier link. The Node.js SDK's descriptions of store product mappings use the same words.

## 0.1.1

### Patch Changes

- The management client sets what an app provides at a location (`paywallLocations.setInterface`) and manages the locations a paywall is made for (`paywalls.listLocations`, `paywalls.addLocation`, `paywalls.removeLocation`). A project key that may edit paywalls can build one without deploying it.

## 0.1.0

### Minor Changes

- First release on npm.
