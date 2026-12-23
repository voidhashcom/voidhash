#if os(iOS)
    import Foundation
    import UserNotifications
    import VoidhashCore

    /// The delegate ``VoidhashPush/installDelegate()`` puts in front of the app's.
    ///
    /// It implements the two methods the SDK needs and passes every other one on. The React Native
    /// SDK installs it by its Objective-C names, before the app finishes launching.
    @objc(VoidhashPushDelegate)
    final class PushDelegate: NSObject, UNUserNotificationCenterDelegate, @unchecked Sendable {
        /// Kept here, since the notification center holds its delegate weakly.
        @MainActor private static var installed: PushDelegate?

        /// Weak, as the notification center itself held it.
        private weak var previous: (any UNUserNotificationCenterDelegate)?

        init(previous: (any UNUserNotificationCenterDelegate)?) {
            self.previous = previous
            super.init()
        }

        @MainActor @objc static func install() {
            // A second one could be put in front of a library that already passes on to the first.
            guard installed == nil, ExtensionSafeApplication.hasNotificationCenter else { return }
            AppActivation.shared.observe()
            let center = UNUserNotificationCenter.current()
            let delegate = PushDelegate(previous: center.delegate)
            installed = delegate
            center.delegate = delegate
        }

        override func responds(to selector: Selector!) -> Bool {
            return super.responds(to: selector) || previous?.responds(to: selector) == true
        }

        override func forwardingTarget(for selector: Selector!) -> Any? {
            return previous
        }

        func userNotificationCenter(
            _ center: UNUserNotificationCenter, didReceive response: UNNotificationResponse,
            withCompletionHandler completionHandler: @escaping () -> Void
        ) {
            VoidhashPush.didReceive(response)
            // The app's own handling keeps hearing of every one; only the open is recorded once.
            let handled: Void? = previous?.userNotificationCenter?(
                center, didReceive: response, withCompletionHandler: completionHandler)
            if handled == nil { completionHandler() }
        }

        func userNotificationCenter(
            _ center: UNUserNotificationCenter, willPresent notification: UNNotification,
            withCompletionHandler completionHandler:
                @escaping (UNNotificationPresentationOptions) -> Void
        ) {
            if VoidhashPush.willPresent(notification, withCompletionHandler: completionHandler) {
                return
            }
            let handled: Void? = previous?.userNotificationCenter?(
                center, willPresent: notification, withCompletionHandler: completionHandler)
            if handled == nil { completionHandler([]) }
        }
    }
#endif
