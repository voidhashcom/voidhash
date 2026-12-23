#if canImport(UserNotifications) && !os(tvOS)
    import Foundation
    @preconcurrency import UserNotifications

    /// Shows the image and buttons of push notifications sent through Voidhash, and reports that
    /// they arrived.
    ///
    /// Make it the principal class of a Notification Service Extension target:
    ///
    /// ```swift
    /// import VoidhashNotificationService
    ///
    /// final class NotificationService: VoidhashNotificationService {}
    /// ```
    ///
    /// An app has one such extension. When yours does something of its own too, override
    /// ``didReceive(_:withContentHandler:)`` and call `super` for the notifications
    /// ``isVoidhash(_:)`` answers `true` for.
    ///
    /// The text always shows: an image that is slow, larger than 10 MB, not on `https` or no JPEG,
    /// PNG or GIF is left out. Buttons and images need nothing else. Reports and raising the badge
    /// need the App Group the app passes as its `appGroup` option, named by `VoidhashAppGroup` in
    /// the extension's Info.plist or by ``appGroup``.
    open class VoidhashNotificationService: UNNotificationServiceExtension {
        private let lock = NSLock()
        private var answer: Answer?

        /// The App Group shared with the app. `VoidhashAppGroup` of the extension's Info.plist,
        /// unless you override it.
        open var appGroup: String? {
            return Bundle.main.object(forInfoDictionaryKey: "VoidhashAppGroup") as? String
        }

        /// Whether a notification was sent through Voidhash.
        public static func isVoidhash(_ request: UNNotificationRequest) -> Bool {
            return RichPush(userInfo: request.content.userInfo) != nil
        }

        open override func didReceive(
            _ request: UNNotificationRequest,
            withContentHandler contentHandler: @escaping (UNNotificationContent) -> Void
        ) {
            guard let push = RichPush(userInfo: request.content.userInfo),
                let content = request.content.mutableCopy() as? UNMutableNotificationContent
            else {
                contentHandler(request.content)
                return
            }
            let answer = Answer(content: content, handler: contentHandler)
            lock.withLock { self.answer = answer }
            let group = sharedGroup()
            if let group {
                setBadge(of: content, push: push, group: group)
                report(push, group: group)
            }
            guard push.imageUrl != nil || !push.buttons.isEmpty else {
                answer.send()
                return
            }
            Task {
                if !push.buttons.isEmpty {
                    let category = await PushButtons.category(for: push.buttons)
                    answer.change { content in
                        if content.categoryIdentifier.isEmpty {
                            content.categoryIdentifier = category
                        }
                    }
                }
                if let url = push.imageUrl, let file = await PushImage.download(url) {
                    // Refuses a file that only starts like an image.
                    if let image = try? UNNotificationAttachment(identifier: "", url: file) {
                        answer.change { $0.attachments = [image] }
                    }
                    try? FileManager.default.removeItem(at: file)
                }
                answer.send()
            }
        }

        /// iOS is about to stop the extension: the notification shows with what there is.
        open override func serviceExtensionTimeWillExpire() {
            lock.withLock { answer }?.send()
        }

        private func sharedGroup() -> PushGroup? {
            // The extension sits two folders inside its app.
            let app = Bundle.main.bundleURL.deletingLastPathComponent().deletingLastPathComponent()
            guard let appGroup, let appId = Bundle(url: app)?.bundleIdentifier,
                let container = FileManager.default.containerURL(
                    forSecurityApplicationGroupIdentifier: appGroup)
            else { return nil }
            return PushGroup(container: container, appId: appId)
        }

        private func setBadge(
            of content: UNMutableNotificationContent, push: RichPush, group: PushGroup
        ) {
            if let badge = content.badge?.intValue {
                _ = group.changeBadge { _ in badge }
            } else if let increment = push.badgeIncrement,
                let badge = group.changeBadge({ $0 + increment })
            {
                content.badge = NSNumber(value: badge)
            }
        }

        /// Beside showing the notification, which waits for none of it.
        private func report(_ push: RichPush, group: PushGroup) {
            guard let id = push.deliveryId else { return }
            let report = PushReport(group: group)
            guard report.record(id, at: Date().timeIntervalSince1970 * 1000) else { return }
            let done = DispatchSemaphore(value: 0)
            Task {
                await report.send(first: id)
                done.signal()
            }
            #if !os(macOS)
                // iOS may suspend the extension once the notification shows; this asks for the
                // moment the report takes. Denied, the report waits on disk.
                ProcessInfo.processInfo.performExpiringActivity(
                    withReason: "Voidhash push report"
                ) { expired in
                    if expired { done.signal() } else { done.wait() }
                }
            #endif
        }
    }

    /// The one answer iOS takes about a notification, given by whichever comes first: the work or
    /// the end of its time.
    private final class Answer: @unchecked Sendable {
        private let lock = NSLock()
        private let content: UNMutableNotificationContent
        private var handler: ((UNNotificationContent) -> Void)?

        init(
            content: UNMutableNotificationContent,
            handler: @escaping (UNNotificationContent) -> Void
        ) {
            self.content = content
            self.handler = handler
        }

        func change(_ change: (UNMutableNotificationContent) -> Void) {
            lock.withLock {
                if handler != nil { change(content) }
            }
        }

        func send() {
            let handler = lock.withLock { () -> ((UNNotificationContent) -> Void)? in
                defer { self.handler = nil }
                return self.handler
            }
            handler?(content)
        }
    }

    /// iOS shows buttons only through categories registered beforehand, so each set of them gets one.
    private enum PushButtons {
        private static let prefix = "voidhash:"
        /// The oldest ones beyond these are taken away, so they don't pile up.
        private static let kept = 50

        /// The id of the category showing `buttons`, registered beside the app's own.
        static func category(for buttons: [RichPush.Button]) async -> String {
            let center = UNUserNotificationCenter.current()
            let known = await center.notificationCategories()
            let actions = buttons.map { button in
                // The app opens for each, since it is what is told which was pressed.
                UNNotificationAction(
                    identifier: button.id, title: button.title,
                    options: button.isDestructive ? [.foreground, .destructive] : .foreground)
            }
            let same = known.first { category in
                category.identifier.hasPrefix(prefix)
                    && category.actions.elementsEqual(actions) {
                        $0.identifier == $1.identifier && $0.title == $1.title
                            && $0.options == $1.options
                    }
            }
            if let same { return same.identifier }
            // The time first, so the ids sort by age.
            let id = "\(prefix)\(Int(Date().timeIntervalSince1970 * 1000)):\(UUID().uuidString)"
            let category = UNNotificationCategory(
                identifier: id, actions: actions, intentIdentifiers: [],
                options: .customDismissAction)
            let outdated = known.filter { $0.identifier.hasPrefix(prefix) }
                .sorted { $0.identifier > $1.identifier }.dropFirst(kept - 1)
            center.setNotificationCategories(known.subtracting(outdated).union([category]))
            // Reading them back waits until they are registered; the notification needs them then.
            _ = await center.notificationCategories()
            return id
        }
    }
#endif
