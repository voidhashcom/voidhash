import Foundation
import Security

/// A random id that stays on this device when the app is deleted and installed again. It is sent
/// only with referral codes and invite links, so that Voidhash can tell a second account on one
/// device from another person. It never leaves the device in a backup.
enum ReferralDevice {
    private static var item: [CFString: Any] {
        return [
            kSecClass: kSecClassGenericPassword,
            kSecAttrService: "com.voidhash.sdk.referral-device",
            kSecAttrAccount: "id",
        ]
    }

    /// The device's id, made on the first call, or `nil` when the Keychain can't be used.
    static func id() -> String? {
        if let stored = stored() { return stored }
        let created = UUID().uuidString.lowercased()
        var added = item
        added[kSecValueData] = Data(created.utf8)
        added[kSecAttrAccessible] = kSecAttrAccessibleAfterFirstUnlockThisDeviceOnly
        switch SecItemAdd(added as CFDictionary, nil) {
        case errSecSuccess: return created
        // Another call made it meanwhile, or the device has not been unlocked since it started.
        case errSecDuplicateItem: return stored()
        default: return nil
        }
    }

    private static func stored() -> String? {
        var query = item
        query[kSecReturnData] = true
        var found: CFTypeRef?
        guard SecItemCopyMatching(query as CFDictionary, &found) == errSecSuccess,
            let data = found as? Data
        else { return nil }
        return String(data: data, encoding: .utf8)
    }
}
