import Foundation
import VoidhashCore

extension PushMessage {
    /// The notification with this `userInfo`; `nil` when it was not sent through Voidhash.
    init?(userInfo: [AnyHashable: Any], title: String?, body: String?) {
        // Expo's push service nests the custom data under `body`.
        let userInfo =
            userInfo[PushOpenedEvent.sendIdDataKey] == nil
            ? userInfo["body"] as? [AnyHashable: Any] ?? userInfo : userInfo
        guard let id = userInfo[PushOpenedEvent.sendIdDataKey] as? String,
            !id.trimmingCharacters(in: .whitespacesAndNewlines).isEmpty
        else { return nil }
        var data: [String: JSONValue] = [:]
        for (key, value) in userInfo {
            guard let key = key as? String, !PushMessage.isReserved(key) else { continue }
            data[key] = JSONValue(foundation: value)
        }
        self.id = id
        self.title = title.flatMap { $0.isEmpty ? nil : $0 }
        self.body = body.flatMap { $0.isEmpty ? nil : $0 }
        if case .string(let url)? = data["url"],
            !url.trimmingCharacters(in: .whitespacesAndNewlines).isEmpty
        {
            self.url = url
        } else {
            url = nil
        }
        self.data = data
        deliveryId = userInfo["voidhash_delivery_id"] as? String
        buttonUrls = PushMessage.buttonUrls(userInfo["voidhash_rich"])
        isInInbox = userInfo["voidhash_inbox"] as? String == "1"
    }

    /// The URLs of the buttons that have one of their own, by the button's id.
    private static func buttonUrls(_ rich: Any?) -> [String: String] {
        // Firebase carries text only.
        let object =
            (rich as? String).map { try? JSONSerialization.jsonObject(with: Data($0.utf8)) } ?? rich
        let actions = (object as? [String: Any])?["actions"] as? [Any] ?? []
        var urls: [String: String] = [:]
        for case let action as [String: Any] in actions {
            guard let id = action["id"] as? String, let url = action["url"] as? String else {
                continue
            }
            urls[id] = url
        }
        return urls
    }

    /// The keys Apple, and Firebase where it carries the notification, add beside the custom data.
    private static func isReserved(_ key: String) -> Bool {
        return key == "aps" || key.hasPrefix("voidhash_") || key.hasPrefix("gcm.")
            || key.hasPrefix("google.") || key == "fcm_options"
    }
}

extension JSONValue {
    /// A property-list or JSON object as Foundation hands it out; `nil` for any other object.
    init?(foundation value: Any) {
        switch value {
        case let number as NSNumber:
            self =
                CFGetTypeID(number) == CFBooleanGetTypeID()
                ? .bool(number.boolValue) : .number(number.doubleValue)
        case let string as String:
            self = .string(string)
        case let array as [Any]:
            self = .array(array.compactMap { JSONValue(foundation: $0) })
        case let object as [String: Any]:
            self = .object(object.compactMapValues { JSONValue(foundation: $0) })
        case is NSNull:
            self = .null
        default:
            return nil
        }
    }
}
