import Foundation
import VoidhashCore

#if os(iOS)
    import AppTrackingTransparency
    import UIKit
    import UserNotifications
#endif

/// Whether the user allowed a permission, as a flow reads it without asking.
public enum FlowPermissionStatus: String, Sendable, Equatable {
    case granted
    case denied
    /// Not asked yet: asking shows the system prompt.
    case notDetermined
    /// The platform has no such permission, or the app is not set up to ask for it.
    case unavailable
}

/// How the user answered a flow's request for a permission.
public enum FlowPermissionResult: String, Sendable, Equatable {
    case granted
    case denied
    /// The app could not ask: the platform has no such permission, or the app is not set up to
    /// ask for it.
    case unavailable
}

/// How the app reads and asks for one permission a flow requests, in place of the SDK's own
/// prompt, registered in ``VoidhashOptions/flowPermissionHandlers`` under the permission's
/// name: ``FlowCapability/notifications`` or ``FlowCapability/tracking``'s `rawValue`.
///
/// - The SDK calls both off the main actor, from its own tasks; hop to the main actor yourself
///   for UI work.
/// - `status` runs whenever a flow is configured and whenever the app becomes active while a
///   flow is shown, for each permission the app grants flows: keep it cheap, and never prompt
///   from it.
/// - `request` must return once the user answered, or at once when they decided before. Until
///   it returns, that flow's request waits, and so does any other flow's request for the same
///   permission. A presentation that ends stops waiting; once no presentation waits, the next
///   request calls `request` again.
/// - A handler cannot throw; answer ``FlowPermissionResult/unavailable`` for a failure.
///
/// By default the SDK asks for notifications (alert, badge and sound) and, when the app
/// declares why it needs tracking, App Tracking Transparency.
public struct FlowPermissionHandler: Sendable {
    /// The permission's status, without asking.
    public var status: @Sendable () async -> FlowPermissionStatus
    /// Asks the user, or answers at once when they already decided.
    public var request: @Sendable () async -> FlowPermissionResult

    public init(
        status: @escaping @Sendable () async -> FlowPermissionStatus,
        request: @escaping @Sendable () async -> FlowPermissionResult
    ) {
        self.status = status
        self.request = request
    }
}

/// The handlers of the permissions flows ask for.
enum FlowPermissions {
    /// The app's handler of `permission`, else the SDK's own; `nil` when neither knows it, which
    /// flows read as unavailable.
    static func handler(
        of permission: String, app: [String: FlowPermissionHandler],
        trackingPurpose: @escaping @Sendable () -> String? = appTrackingPurpose,
        warn: @escaping VoidhashWarningHandler
    ) -> FlowPermissionHandler? {
        return app[permission] ?? builtIn(permission, trackingPurpose: trackingPurpose, warn: warn)
    }

    /// A permission that is unsupported on this device answers unavailable.
    private static func builtIn(
        _ permission: String, trackingPurpose: @escaping @Sendable () -> String?,
        warn: @escaping VoidhashWarningHandler
    ) -> FlowPermissionHandler? {
        if permission == FlowCapability.tracking.rawValue {
            return FlowPermissionHandler(
                status: { trackingStatus(purpose: trackingPurpose()) },
                request: { await requestTracking(purpose: trackingPurpose(), warn: warn) })
        }
        guard permission == FlowCapability.notifications.rawValue else {
            return nil
        }
        return FlowPermissionHandler(
            status: { await notificationStatus() },
            request: { await requestNotifications(warn: warn) })
    }

    /// The app's own reason for tracking, which iOS shows in its prompt.
    static let appTrackingPurpose: @Sendable () -> String? = {
        Bundle.main.object(forInfoDictionaryKey: "NSUserTrackingUsageDescription") as? String
    }

    static func canRequestTracking(purpose: String? = appTrackingPurpose()) -> Bool {
        #if os(iOS)
            guard !ExtensionSafeApplication.isAppExtension, let purpose else { return false }
            return !purpose.trimmingCharacters(in: .whitespacesAndNewlines).isEmpty
        #else
            return false
        #endif
    }

    private static func trackingStatus(purpose: String?) -> FlowPermissionStatus {
        guard canRequestTracking(purpose: purpose) else { return .unavailable }
        switch TrackingAuthorizationStatus.current {
        case .authorized: return .granted
        case .denied, .restricted: return .denied
        case .notDetermined: return .notDetermined
        }
    }

    @MainActor
    static func requestTracking(purpose: String?, warn: VoidhashWarningHandler) async
        -> FlowPermissionResult
    {
        switch trackingStatus(purpose: purpose) {
        case .unavailable:
            warn("Tracking permission is unavailable. On iOS the app needs NSUserTrackingUsageDescription.")
            return .unavailable
        case .granted: return .granted
        case .denied: return .denied
        case .notDetermined:
            #if os(iOS)
                guard let application = ExtensionSafeApplication.shared else { return .unavailable }
                // A notification prompt may just have closed. ATT ignores requests until
                // the application is active again.
                if application.applicationState != .active {
                    // Send only the activation signal across actors. A notification can carry non-Sendable data.
                    let active = NotificationCenter.default
                        .notifications(named: UIApplication.didBecomeActiveNotification)
                        .map { @Sendable _ in () }
                    for await _ in active { break }
                }
                guard !Task.isCancelled, application.applicationState == .active else { return .unavailable }
                switch await ATTrackingManager.requestTrackingAuthorization() {
                case .authorized: return .granted
                case .denied, .restricted: return .denied
                default: return .unavailable
                }
            #else
                return .unavailable
            #endif
        }
    }

    private static func notificationStatus() async -> FlowPermissionStatus {
        #if os(iOS)
            guard ExtensionSafeApplication.hasNotificationCenter else { return .unavailable }
            switch await UNUserNotificationCenter.current().notificationSettings()
                .authorizationStatus
            {
            case .authorized, .ephemeral:
                return .granted
            case .denied:
                return .denied
            // Quiet notifications the user never chose: asking still shows the prompt.
            case .notDetermined, .provisional:
                return .notDetermined
            @unknown default:
                return .unavailable
            }
        #else
            return .unavailable
        #endif
    }

    private static func requestNotifications(warn: VoidhashWarningHandler) async
        -> FlowPermissionResult
    {
        #if os(iOS)
            guard ExtensionSafeApplication.hasNotificationCenter else { return .unavailable }
            do {
                let granted = try await UNUserNotificationCenter.current().requestAuthorization(
                    options: [.alert, .badge, .sound])
                return granted ? .granted : .denied
            } catch {
                warn("Asking for notification permission failed: \(error.localizedDescription)")
                return .unavailable
            }
        #else
            warn("A flow asked for notification permission, which this platform lacks")
            return .unavailable
        #endif
    }
}
