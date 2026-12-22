import Foundation
import VoidhashCore

extension PushMessage {
    /// The notification with this `userInfo`; `nil` when it was not sent through Voidhash.
    init?(userInfo: [AnyHashable: Any], title: String?, body: String?) {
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
    }

    /// The keys Apple, and Firebase where it carries the notification, add beside the custom data.
    private static func isReserved(_ key: String) -> Bool {
        return key == "aps" || key == PushOpenedEvent.sendIdDataKey || key.hasPrefix("gcm.")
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
