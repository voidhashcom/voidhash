# @voidhash/web

## 0.2.0

### Minor Changes

- Ask for ad attribution on its own, apart from analytics. Set `adAttributionConsent` to `pending` (or `data-ad-attribution-consent` on the script tag) and pass the answer to `setAdAttributionConsent()`. Click ids, ad ids, `utm_term`, `utm_content` and Meta's cookies are used only with that consent. The plain campaign tags stay with analytics consent. Sites that don't use the option keep following analytics consent.

  Also new: `getAttribution()` returns the visitor's first and latest campaign, `appLinkUrl()` carries the campaign through a Voidhash short link into your app, `setAdPersonalization()` records agreement to personalized ads, and `setEventProperties()`, `unsetEventProperty()` and `clearEventProperties()` manage properties sent with every later event.

- Enable `tcfConsent` to follow your IAB TCF v2 consent management platform for ad attribution, ad data sharing and ad personalization. It is off by default. Your app still sets analytics consent. Voidhash is not a registered TCF vendor, so your consent management platform must cover Voidhash.

## 0.1.1

### Patch Changes

- The README now calls a Voidhash project an app, as the dashboard and the documentation do, and points to API keys under **Settings → API keys**. Option names such as `projectId`, environment variables and the API are unchanged: a project in the API is the app you see in the dashboard.

## 0.1.0

### Minor Changes

- First release on npm.
