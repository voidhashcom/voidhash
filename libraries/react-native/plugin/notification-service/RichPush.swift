import Foundation

/// What a push notification sent through Voidhash asks the extension to do.
struct RichPush: Equatable, Sendable {
    /// A button under the notification.
    struct Button: Equatable, Sendable {
        let id: String
        let title: String
        let isDestructive: Bool
    }

    static let sendIdKey = "voidhash_send_id"
    static let deliveryIdKey = "voidhash_delivery_id"
    static let richKey = "voidhash_rich"

    /// Names this device's delivery; `nil` when the push can't be confirmed.
    let deliveryId: String?
    let imageUrl: URL?
    let buttons: [Button]
    let badgeIncrement: Int?

    /// `nil` for a notification that wasn't sent through Voidhash. A part that can't be read is left
    /// out and never keeps the text from showing.
    init?(userInfo: [AnyHashable: Any]) {
        // Expo's push service nests the data under `body`.
        let data = userInfo[Self.sendIdKey] == nil ? Self.object(userInfo["body"]) : userInfo
        guard let data, data[Self.sendIdKey] is String else { return nil }
        deliveryId = (data[Self.deliveryIdKey] as? String).flatMap { Self.isId($0) ? $0 : nil }
        let rich = Self.object(data[Self.richKey]) ?? [:]
        imageUrl = (rich["imageUrl"] as? String).flatMap(URL.init(string:))
        let buttons = ((rich["actions"] as? [Any]) ?? []).compactMap { value -> Button? in
            guard let action = Self.object(value), let id = action["id"] as? String,
                let title = action["title"] as? String, Self.isId(id), !title.isEmpty
            else { return nil }
            return Button(
                id: id, title: title, isDestructive: action["isDestructive"] as? Bool ?? false)
        }
        self.buttons = Array(buttons.prefix(3))
        badgeIncrement = (rich["badgeIncrement"] as? Int).flatMap { (1...100).contains($0) ? $0 : nil }
    }

    /// Ids become file and category names, so nothing else passes.
    static func isId(_ value: String) -> Bool {
        return (1...100).contains(value.utf8.count)
            && value.utf8.allSatisfy { byte in
                switch byte {
                case UInt8(ascii: "a")...UInt8(ascii: "z"), UInt8(ascii: "A")...UInt8(ascii: "Z"),
                    UInt8(ascii: "0")...UInt8(ascii: "9"), UInt8(ascii: "-"), UInt8(ascii: "_"):
                    return true
                default: return false
                }
            }
    }

    /// A JSON object, which Firebase delivers as text.
    private static func object(_ value: Any?) -> [AnyHashable: Any]? {
        if let object = value as? [AnyHashable: Any] { return object }
        guard let text = value as? String else { return nil }
        return (try? JSONSerialization.jsonObject(with: Data(text.utf8))) as? [String: Any]
    }
}
