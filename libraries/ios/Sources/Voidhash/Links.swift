import Foundation
import VoidhashCore

/// A short link of the person using the app.
public struct VoidhashLink: Codable, Hashable, Sendable {
    public let id: String
    /// The address to share.
    public let url: URL

    public init(id: String, url: URL) {
        self.id = id
        self.url = url
    }
}

/// The card messengers and social apps show for a link.
public struct LinkPreview: Hashable, Sendable {
    /// Up to 255 characters.
    public var title: String
    /// Up to 1000 characters.
    public var description: String?
    /// Address of a picture, beginning with `https://` or `http://`.
    public var imageUrl: String?

    public init(title: String, description: String? = nil, imageUrl: String? = nil) {
        self.title = title
        self.description = description
        self.imageUrl = imageUrl
    }
}

/// ``VoidhashClient/createLink(path:data:campaign:channel:preview:)`` made no link.
///
/// Like the SDK's other errors, the string form is `"CODE: message"`.
public struct VoidhashLinkError: Error, Equatable, Sendable, CustomStringConvertible,
    LocalizedError
{
    /// Why there is no link, where the app or its team can do something about it.
    public enum Reason: String, Sendable, Hashable {
        /// The app has no store connected and no web address for links created in the app, so the
        /// link would lead nowhere.
        case noDestination
        /// Your team archived the link this person has for the same content.
        case archived
        /// Too many new links at once. Try again later.
        case rateLimited
        /// Voidhash could not be reached. Try again when the device is back online.
        case offline
    }

    /// `LINK_NO_DESTINATION`, `LINK_ARCHIVED`, `LINK_RATE_LIMITED` or `LINK_OFFLINE` for a
    /// ``reason``, `INVALID_ARGUMENT` for content a link cannot carry, and `LINK_FAILED` when
    /// Voidhash could not answer, which another attempt later may change.
    public let code: String
    /// Human readable message describing the failure.
    public let message: String
    public let reason: Reason?

    public init(code: String, message: String, reason: Reason? = nil) {
        self.code = code
        self.message = message
        self.reason = reason
    }

    /// What a failed request for a link tells the app.
    init(_ error: VoidhashApiError) {
        message = error.message
        switch (error.tag, error.statusCode) {
        case (.some, 400):
            (code, reason) = ("INVALID_ARGUMENT", nil)
        case ("Api/SdkLinkDestinationMissingError", _):
            (code, reason) = ("LINK_NO_DESTINATION", .noDestination)
        case ("Api/SdkLinkArchivedError", _):
            (code, reason) = ("LINK_ARCHIVED", .archived)
        case (_, 429):
            (code, reason) = ("LINK_RATE_LIMITED", .rateLimited)
        case (nil, nil) where error.code == "NETWORK_ERROR":
            (code, reason) = ("LINK_OFFLINE", .offline)
        default:
            (code, reason) = ("LINK_FAILED", nil)
        }
    }

    public var description: String {
        return "\(code): \(message)"
    }

    public var errorDescription: String? {
        return description
    }

    public var localizedDescription: String {
        return description
    }
}

/// The body that asks for a link. Voidhash checks it, so every SDK refuses the same content.
func linkRequest(
    path: String, data: [String: String], campaign: String?, channel: String?,
    preview: LinkPreview?
) -> [String: JSONValue] {
    var body: [String: JSONValue] = ["path": .string(path)]
    if !data.isEmpty { body["data"] = .object(data.mapValues(JSONValue.string)) }
    body["campaign"] = campaign.map(JSONValue.string)
    body["channel"] = channel.map(JSONValue.string)
    if let preview {
        var card: [String: JSONValue] = ["title": .string(preview.title)]
        card["description"] = preview.description.map(JSONValue.string)
        card["imageUrl"] = preview.imageUrl.map(JSONValue.string)
        body["preview"] = .object(card)
    }
    return body
}
