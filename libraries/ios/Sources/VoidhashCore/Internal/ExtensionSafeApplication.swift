#if canImport(UIKit)
    import Foundation
    import UIKit

    /// Reaches the shared `UIApplication` without naming `UIApplication.shared`, which is
    /// unavailable to code linked into an app extension.
    public enum ExtensionSafeApplication {
        /// Whether the process is an app extension, which has no application.
        public static var isAppExtension: Bool {
            return Bundle.main.bundlePath.hasSuffix(".appex")
        }

        /// Whether the process is an app or an app extension. Unit tests without a host app run in
        /// neither, and iOS ends such a process for asking about notifications.
        public static var hasNotificationCenter: Bool {
            return hasNotificationCenter(bundle: Bundle.main.bundleURL)
        }

        static func hasNotificationCenter(bundle: URL) -> Bool {
            return ["app", "appex"].contains(bundle.pathExtension.lowercased())
        }

        /// The running application; `nil` inside an app extension, where there is none.
        @MainActor
        public static var shared: UIApplication? {
            guard !isAppExtension else {
                return nil
            }
            let selector = NSSelectorFromString("sharedApplication")
            guard UIApplication.responds(to: selector) else {
                return nil
            }
            return UIApplication.perform(selector)?.takeUnretainedValue() as? UIApplication
        }
    }
#endif
