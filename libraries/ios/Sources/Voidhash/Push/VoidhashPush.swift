import Foundation
import VoidhashCore

#if os(iOS)
    import UserNotifications
#endif

/// Whether the end user lets the app show notifications.
public enum PushPermission: String, Sendable, Codable {
    /// The app may show notifications.
    case granted
    /// Notifications arrive quietly, in Notification Center only. The end user was not asked.
    case provisional
    /// The end user refused, or turned the app's notifications off in Settings.
    case denied
    /// Nobody asked yet.
    case notDetermined = "not_determined"
}

/// A push notification sent through Voidhash.
public struct PushMessage: Sendable, Equatable {
    /// The id of the send, the same on every device it reached.
    public let id: String
    public let title: String?
    public let body: String?
    /// `url` of the notification's custom data, to open your screen for it.
    public let url: String?
    /// The notification's custom data.
    public let data: [String: JSONValue]
    /// Names this device's delivery; `nil` when the push can't be confirmed.
    let deliveryId: String?
    let buttonUrls: [String: String]
    /// Whether it was saved to the person's inbox too.
    let isInInbox: Bool
}

/// A notification the end user tapped.
public struct PushOpened: Sendable, Equatable {
    public let message: PushMessage
    /// The id of the button pressed; `nil` when the notification itself was tapped.
    public let actionId: String?
    /// Whether the tap started the app, rather than returning to it.
    public let launchedApp: Bool

    public var id: String { message.id }
    /// The URL of the button pressed, or of the notification when the button has none of its own.
    /// Like the notification's data it is what the sender wrote: open only what your app knows.
    public var url: String? {
        return actionId.flatMap { message.buttonUrls[$0] } ?? message.url
    }
    public var data: [String: JSONValue] { message.data }
}

/// What becomes of a notification that arrives while the app is open.
public enum PushPresentation: Sendable, Equatable {
    case show, hide
}

/// Push notifications in the app: the permission, what a tap opens, what shows while the app is
/// open and the app's own switch. From ``VoidhashClient/push``.
///
/// iOS tells one object about notifications, the app's `UNUserNotificationCenterDelegate`. Pass
/// what yours hears to ``didReceive(_:)`` and ``willPresent(_:withCompletionHandler:)``, or let the SDK listen
/// with ``installDelegate()``. Either way it concerns only notifications sent through Voidhash and
/// leaves every other library's alone.
public struct VoidhashPush: Sendable {
    let client: VoidhashClient

    /// Whether the app may show notifications. Reading it never prompts.
    public func getPermission() async -> PushPermission {
        return await client.pushHandling.permission() ?? .notDetermined
    }

    /// Asks the end user to allow notifications and returns what they chose. iOS shows its prompt
    /// once; from then on this returns what the end user set.
    ///
    /// - Parameters:
    ///   - openSettingsIfDenied: Where the end user refused before, open the app's notification
    ///     settings instead and answer when they are back.
    ///   - provisional: Deliver quietly without asking. Ask again without it to show the prompt.
    @discardableResult
    public func requestPermission(openSettingsIfDenied: Bool = false, provisional: Bool = false)
        async -> PushPermission
    {
        guard client.options.enabled else { return .notDetermined }
        let permission = await client.pushHandling.request(
            openSettingsIfDenied: openSettingsIfDenied, provisional: provisional)
        await client.pushPermissionChanged()
        return permission
    }

    /// Decides whether a notification that arrives while the app is open is shown. Without a
    /// handler, or when it takes longer than two seconds, the notification is shown.
    public func setForegroundHandler(
        _ handler: (@Sendable (PushMessage) async -> PushPresentation)?
    ) {
        client.pushHandling.foregroundHandler = handler
    }

    /// The notifications the end user tapped. The first stream also gets the ones tapped before
    /// it, so the tap that started the app reaches it however late you listen. Each tap is given
    /// once, and its `$push_opened` is recorded for you: ``VoidhashClient/trackPushOpened(userInfo:)``
    /// is not needed beside it, and does no harm.
    public func opened() -> AsyncStream<PushOpened> {
        guard client.options.enabled else { return AsyncStream { $0.finish() } }
        return client.pushHandling.opened.stream()
    }

    /// The app's own switch for push notifications on this device. While it is off Voidhash sends
    /// this device nothing. It stays off through a new token, a restart and another end user
    /// signing in, until you turn it on. Retried until Voidhash knows it.
    public func setEnabled(_ enabled: Bool) async {
        await client.setPushEnabled(enabled)
    }

    /// The switch ``setEnabled(_:)`` sets; `true` until it is turned off.
    public func isEnabled() async -> Bool {
        return await client.isPushEnabled()
    }

    /// Sets the number on the app's icon; 0 removes it. It shows once the end user allowed
    /// notifications. A push that raises the badge counts on from it, with
    /// ``VoidhashOptions/appGroup`` and the notification service extension.
    public func setBadgeCount(_ count: Int) async {
        guard client.options.enabled else { return }
        await client.pushHandling.setBadgeCount(max(0, count))
    }

    #if os(iOS)
        /// Hands Voidhash a notification the end user opened, from your delegate, and returns
        /// whether it was one of Voidhash's:
        ///
        /// ```swift
        /// nonisolated func userNotificationCenter(
        ///     _ center: UNUserNotificationCenter, didReceive response: UNNotificationResponse,
        ///     withCompletionHandler completionHandler: @escaping () -> Void
        /// ) {
        ///     VoidhashPush.didReceive(response)
        ///     completionHandler()
        /// }
        /// ```
        ///
        /// Works before the client is configured: the tap waits for it. Set your delegate before
        /// the app finishes launching, or iOS drops the tap that started it.
        @discardableResult
        public static func didReceive(_ response: UNNotificationResponse) -> Bool {
            let content = response.notification.request.content
            guard
                let message = PushMessage(
                    userInfo: content.userInfo, title: content.title, body: content.body)
            else { return false }
            // Clearing a notification is not opening it.
            guard response.actionIdentifier != UNNotificationDismissActionIdentifier else {
                return true
            }
            PushInbox.shared.opened(
                message,
                actionId: response.actionIdentifier == UNNotificationDefaultActionIdentifier
                    ? nil : response.actionIdentifier,
                deliveredAt: response.notification.date.timeIntervalSince1970 * 1000)
            return true
        }

        /// Presents a notification that arrived while the app is open, from your delegate, and
        /// returns whether it was one of Voidhash's: then the SDK calls `completionHandler`, and
        /// your delegate must not.
        ///
        /// ```swift
        /// nonisolated func userNotificationCenter(
        ///     _ center: UNUserNotificationCenter, willPresent notification: UNNotification,
        ///     withCompletionHandler completionHandler:
        ///         @escaping (UNNotificationPresentationOptions) -> Void
        /// ) {
        ///     if VoidhashPush.willPresent(notification, withCompletionHandler: completionHandler) {
        ///         return
        ///     }
        ///     completionHandler([])  // Other notifications.
        /// }
        /// ```
        public static func willPresent(
            _ notification: UNNotification,
            withCompletionHandler completionHandler:
                @escaping (UNNotificationPresentationOptions) -> Void
        ) -> Bool {
            let content = notification.request.content
            guard
                let message = PushMessage(
                    userInfo: content.userInfo, title: content.title, body: content.body)
            else { return false }
            let answer = PresentationAnswer(send: completionHandler)
            Task { @MainActor in
                let presentation = await PushInbox.shared.presentation(of: message)
                answer.send(presentation == .show ? [.banner, .list, .sound, .badge] : [])
            }
            return true
        }

        /// Makes the SDK the app's notification delegate, for an app that has none of its own or
        /// does not want to call ``didReceive(_:)`` and ``willPresent(_:withCompletionHandler:)`` from it.
        ///
        /// The delegate set before keeps hearing about every notification opened, and still
        /// decides how notifications that are not Voidhash's are presented. Call it once, before
        /// the app finishes launching and after other libraries set theirs: one that sets its own
        /// delegate later replaces this one.
        @MainActor public static func installDelegate() {
            PushDelegate.install()
        }
    #endif
}

#if os(iOS)
    /// iOS takes the answer once, on any thread; its completion handler is only not annotated so.
    private struct PresentationAnswer: @unchecked Sendable {
        let send: (UNNotificationPresentationOptions) -> Void
    }
#endif
