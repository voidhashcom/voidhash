import Foundation
import VoidhashCore

#if os(iOS)
    import UIKit
    import UserNotifications
#endif

/// The notification settings of the device, injectable so tests need no system prompt.
protocol PushDevice: Sendable {
    /// `nil` where the platform has no notifications the SDK handles.
    func permission() async -> PushPermission?
    /// Shows the system's prompt, or asks for quiet delivery without one.
    func request(provisional: Bool) async throws
    /// Opens the app's notification settings and returns once the end user is back.
    func openSettings() async
    func setBadgeCount(_ count: Int) async throws
}

/// The device of a client that is not a real app's, as in tests.
struct NoPushDevice: PushDevice {
    func permission() async -> PushPermission? { nil }
    func request(provisional: Bool) async throws {}
    func openSettings() async {}
    func setBadgeCount(_ count: Int) async throws {}
}

#if os(iOS)
    struct SystemPushDevice: PushDevice {
        func permission() async -> PushPermission? {
            switch await UNUserNotificationCenter.current().notificationSettings()
                .authorizationStatus
            {
            case .authorized, .ephemeral: return .granted
            case .provisional: return .provisional
            case .denied: return .denied
            case .notDetermined: return .notDetermined
            @unknown default: return .notDetermined
            }
        }

        func request(provisional: Bool) async throws {
            var options: UNAuthorizationOptions = [.alert, .badge, .sound]
            if provisional { options.insert(.provisional) }
            _ = try await UNUserNotificationCenter.current().requestAuthorization(options: options)
        }

        @MainActor func openSettings() async {
            guard let application = ExtensionSafeApplication.shared else { return }
            var address = UIApplication.openSettingsURLString
            if #available(iOS 16.0, *) { address = UIApplication.openNotificationSettingsURLString }
            guard let url = URL(string: address) else { return }
            guard await application.open(url) else { return }
            // Settings beside the app, as in Split View, leave it open: stop waiting then.
            for _ in 0..<100 where application.applicationState != .background {
                await NetworkPolicy.sleep(milliseconds: 100)
            }
            while application.applicationState != .active, !Task.isCancelled {
                await NetworkPolicy.sleep(milliseconds: 200)
            }
        }

        func setBadgeCount(_ count: Int) async throws {
            if #available(iOS 16.0, *) {
                try await UNUserNotificationCenter.current().setBadgeCount(count)
            } else {
                await MainActor.run {
                    ExtensionSafeApplication.shared?.applicationIconBadgeNumber = count
                }
            }
        }
    }
#endif

/// Whether the app was in front of the end user before a tap, in this process.
final class AppActivation: @unchecked Sendable {
    static let shared = AppActivation()

    /// iOS may report the tap that started the app just after the app became active.
    private static let launchMilliseconds: Double = 1_000

    private let clock: any VoidhashClock
    private let lock = NSLock()
    private var firstActiveAt: Double?
    private var observing = false

    init(clock: any VoidhashClock = SystemVoidhashClock()) {
        self.clock = clock
    }

    var wasActive: Bool {
        let now = clock.monotonicNow()
        return lock.withLock {
            firstActiveAt.map { now - $0 > AppActivation.launchMilliseconds } ?? false
        }
    }

    func becameActive(at time: Double) {
        lock.withLock { firstActiveAt = firstActiveAt ?? time }
    }

    /// Watches for the first activation, from as early as the SDK runs.
    func observe() {
        #if os(iOS)
            guard lock.withLock({ () -> Bool in
                defer { observing = true }
                return !observing
            }) else { return }
            NotificationCenter.default.addObserver(
                forName: UIApplication.didBecomeActiveNotification, object: nil, queue: nil
            ) { [weak self] _ in
                guard let self else { return }
                self.becameActive(at: self.clock.monotonicNow())
            }
            Task { @MainActor in
                if ExtensionSafeApplication.shared?.applicationState == .active {
                    self.becameActive(at: -.infinity)
                }
            }
        #endif
    }
}
