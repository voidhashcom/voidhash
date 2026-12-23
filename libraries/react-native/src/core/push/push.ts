import { Result } from "better-result";
import * as Option from "effect/Option";
import * as P from "effect/Predicate";

import { InvalidArgumentError, type VoidhashError } from "../../errors";
import type { NativeClientAdapter } from "../native/native-client";

/** A push notification sent through Voidhash. */
export interface PushMessage {
  /** The id of the send, the same on every device it reached. */
  readonly id: string;
  /** The title. Android does not tell it for a tap on a notification it showed itself. */
  readonly title?: string;
  /** The text, as `title`. */
  readonly body?: string;
  /** `url` of the notification's custom data, to open your screen for it. */
  readonly url?: string;
  /**
   * The notification's custom data. Android gives every value as text, so read a number or an
   * object you sent with `JSON.parse` there.
   */
  readonly data: Readonly<Record<string, unknown>>;
}

/** A notification the end user tapped. */
export interface PushOpened extends PushMessage {
  /** The id of the button pressed; absent when the notification itself was tapped. */
  readonly actionId?: string;
  /**
   * The URL of the button pressed, or of the notification when the button has none of its own.
   * Like `data` it is what the sender wrote: open only what your app knows.
   */
  readonly url?: string;
  /** Whether the tap started the app, rather than returning to it. */
  readonly launchedApp: boolean;
}

/**
 * Whether the end user lets the app show notifications. `provisional` is iOS only: they arrive
 * quietly, without the end user having been asked. Android 12 and earlier start `granted`.
 */
export type PushPermission = "granted" | "provisional" | "denied" | "not_determined";

/** What becomes of a notification that arrives while the app is open. */
export type PushPresentation = "show" | "hide";

/** Decides about a notification that arrives while the app is open. */
export type PushForegroundHandler = (
  message: PushMessage,
) => PushPresentation | Promise<PushPresentation>;

/**
 * Push notifications in the app, as `client.push`: the permission, what a tap opens, what shows
 * while the app is open and the app's own switch. It concerns only notifications sent through
 * Voidhash and leaves every other library's alone.
 */
export interface VoidhashPush {
  /** Whether the app may show notifications, without asking. */
  readonly getPermission: () => Promise<Result<PushPermission, VoidhashError>>;
  /**
   * Asks the end user to allow notifications and answers what they chose. The system shows its
   * prompt once on iOS and at most twice on Android 13 and later; Android 12 and earlier have none.
   *
   * With `openSettingsIfDenied`, where no prompt can appear any more the app's notification
   * settings open instead, and the answer comes when the end user is back. With `provisional`, iOS
   * delivers quietly without asking; ask again without it to show the prompt.
   */
  readonly requestPermission: (options?: {
    readonly openSettingsIfDenied?: boolean;
    readonly provisional?: boolean;
  }) => Promise<Result<PushPermission, VoidhashError>>;
  /**
   * Decides whether a notification that arrives while the app is open is shown. Without a handler,
   * or when it throws or takes longer than two seconds, it is shown. The last handler set is
   * asked; `undefined` removes it.
   */
  // oxlint-disable-next-line effect/prefer-option-over-null -- the SDK's public type: app code removes its handler with `undefined`.
  readonly setForegroundHandler: (handler: PushForegroundHandler | undefined) => void;
  /**
   * Hears of the notifications the end user taps, each once, and returns a function that stops
   * it. The first listener also gets the taps made before it, so the tap that started the app
   * reaches it however late it is added. The open is recorded for you: `trackPushOpened()` is
   * needed only for a notification another library shows.
   */
  readonly onOpened: (listener: (opened: PushOpened) => void) => () => void;
  /**
   * The app's own switch for push notifications on this device. While it is off Voidhash sends
   * this device nothing. It stays off through a new token, a restart and another end user signing
   * in, until you turn it on.
   */
  readonly setEnabled: (enabled: boolean) => Promise<Result<void, VoidhashError>>;
  /** The switch `setEnabled` sets; `true` until it is turned off. */
  readonly isEnabled: () => Promise<Result<boolean, VoidhashError>>;
  /**
   * Sets the number on the app's icon; 0 removes it. Answers `false` on Android, which has no way
   * to set one: launchers count the notifications shown.
   */
  readonly setBadgeCount: (count: number) => Promise<Result<boolean, VoidhashError>>;
}

/** What `client.push` uses of the client it belongs to. */
interface PushHost {
  readonly enabled: boolean;
  /** The running native client, if any. */
  readonly native: () => Option.Option<NativeClientAdapter>;
  /** Runs once the client started, on the client that replaced this one if one did. */
  readonly whenStarted: <T>(
    replaced: (push: VoidhashPush) => Promise<Result<T, VoidhashError>>,
    run: (native: NativeClientAdapter) => Promise<Result<T, VoidhashError>>,
  ) => Promise<Result<T, VoidhashError>>;
  readonly observeOpened: (listener: (opened: PushOpened) => void) => () => void;
  readonly onHandlerFailure: (error: unknown) => void;
}

/** `client.push`, and what the client passes on to it. */
export const makePush = (host: PushHost) => {
  let handler = Option.none<PushForegroundHandler>();

  const push: VoidhashPush = {
    getPermission: async () => {
      if (!host.enabled) return Result.ok("not_determined");
      return host.whenStarted(
        (replacement) => replacement.getPermission(),
        (native) => native.getPushPermission(),
      );
    },
    requestPermission: async (options) => {
      if (!host.enabled) return Result.ok("not_determined");
      return host.whenStarted(
        (replacement) => replacement.requestPermission(options),
        (native) =>
          native.requestPushPermission(
            options?.openSettingsIfDenied === true,
            options?.provisional === true,
          ),
      );
    },
    setForegroundHandler: (next) => {
      handler = Option.fromNullishOr(next);
      if (!host.enabled) return;
      Option.map(host.native(), (native) =>
        native.setPushForegroundHandler(Option.isSome(handler)),
      );
    },
    onOpened: (listener) => host.observeOpened(listener),
    setEnabled: async (enabled) => {
      if (!P.isBoolean(enabled)) {
        return Result.err(new InvalidArgumentError("Expected push.setEnabled(true or false)"));
      }
      if (!host.enabled) return Result.ok(undefined);
      return host.whenStarted(
        (replacement) => replacement.setEnabled(enabled),
        (native) => native.setPushEnabled(enabled),
      );
    },
    isEnabled: async () => {
      if (!host.enabled) return Result.ok(true);
      return host.whenStarted(
        (replacement) => replacement.isEnabled(),
        (native) => native.isPushEnabled(),
      );
    },
    setBadgeCount: async (count) => {
      if (!Number.isInteger(count) || count < 0 || count > 2147483647) {
        return Result.err(new InvalidArgumentError("The badge count must be 0 or a whole number"));
      }
      if (!host.enabled) return Result.ok(false);
      return host.whenStarted(
        (replacement) => replacement.setBadgeCount(count),
        (native) => native.setPushBadgeCount(count),
      );
    },
  };

  return {
    push,
    /** The native client started: it is told of a handler set before. */
    onStarted: (native: NativeClientAdapter) => {
      if (Option.isSome(handler)) native.setPushForegroundHandler(true);
    },
    /** Asks the handler about a notification; one that fails shows it. */
    onForeground: async (requestId: number, message: PushMessage) => {
      let presentation: PushPresentation = "show";
      // oxlint-disable-next-line effect/avoid-try-catch -- boundary with host application code: the handler is a function the app supplies and may throw or reject with anything.
      try {
        if (Option.isSome(handler)) presentation = await handler.value(message);
      } catch (error) {
        host.onHandlerFailure(error);
      }
      Option.map(host.native(), (native) =>
        native.answerPushForeground(requestId, presentation !== "hide"),
      );
    },
  };
};
