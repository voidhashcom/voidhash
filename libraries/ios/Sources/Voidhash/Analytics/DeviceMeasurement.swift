import Foundation
import VoidhashCore

#if os(iOS)
    import AppTrackingTransparency
    import UIKit
#endif

/// App Tracking Transparency status, independent of the app's attribution consent.
public enum TrackingAuthorizationStatus: String, Sendable, Codable {
    case authorized, denied, restricted
    case notDetermined = "not_determined"

    static var current: Self {
        #if os(iOS)
            guard FlowPermissions.canRequestTracking() else { return .notDetermined }
            switch ATTrackingManager.trackingAuthorizationStatus {
            case .authorized: return .authorized
            case .denied: return .denied
            case .restricted: return .restricted
            default: return .notDetermined
            }
        #else
            return .notDetermined
        #endif
    }
}

struct DeviceMeasurement: Sendable {
    let att: TrackingAuthorizationStatus
    var identifiers: [String: JSONValue] = [:]
    var facts: [String: JSONValue] = [:]

    static func read(
        device: SdkDeviceInfo, collectAdvertisingId: Bool,
        consent: AdAttributionConsentState
    ) async -> Self {
        var result = Self(att: .current)
        result.facts = [
            "manufacturer": .string(device.deviceBrand ?? "Apple"),
            "model": .string(device.deviceName ?? ""),
            "locale": .string(
                device.locales.first
                    ?? Locale.current.identifier.replacingOccurrences(of: "_", with: "-")),
            "timezone": .string(TimeZone.current.identifier),
        ]
        #if os(iOS)
            guard consent.value == .granted, !Task.isCancelled else { return result }
            let (vendor, width, height, density) = await MainActor.run {
                let screen =
                    ExtensionSafeApplication.shared?.connectedScenes
                    .compactMap { $0 as? UIWindowScene }.first?.screen ?? UIScreen.main
                return (
                    UIDevice.current.identifierForVendor?.uuidString, screen.nativeBounds.width,
                    screen.nativeBounds.height, screen.scale
                )
            }
            result.facts["screen_width"] = .number(Double(width))
            result.facts["screen_height"] = .number(Double(height))
            result.facts["screen_density"] = .number(Double(density))
            result.identifiers["idfv"] = nonzero(vendor)
            guard consent.value == .granted, !Task.isCancelled else { return result }
            if collectAdvertisingId, result.att == .authorized {
                // Loading only after both opt-ins keeps AdSupport out of the default link graph.
                _ = Bundle(path: "/System/Library/Frameworks/AdSupport.framework")?.load()
                if TrackingAuthorizationStatus.current == .authorized, consent.value == .granted,
                    let id = property(
                        "ASIdentifierManager", shared: "sharedManager", key: "advertisingIdentifier"
                    ) as? UUID
                {
                    result.identifiers["idfa"] = nonzero(id.uuidString)
                }
            }
            if consent.value == .granted,
                let id = property("FBSDKAppEvents", shared: "shared", key: "anonymousID")
                    as? String, !id.isEmpty
            {
                result.identifiers["meta_anon_id"] = .string(id)
            }
        #endif
        return result
    }

    private static func nonzero(_ id: String?) -> JSONValue? {
        guard let id, id != "00000000-0000-0000-0000-000000000000" else { return nil }
        return .string(id.lowercased())
    }

    #if os(iOS)
        private static func property(_ name: String, shared: String, key: String) -> AnyObject? {
            let getter = NSSelectorFromString(shared)
            let selector = NSSelectorFromString(key)
            guard let type = NSClassFromString(name) as? NSObject.Type, type.responds(to: getter),
                let instance = type.perform(getter)?.takeUnretainedValue() as? NSObject,
                instance.responds(to: selector)
            else { return nil }
            return instance.perform(selector)?.takeUnretainedValue()
        }
    #endif
}
