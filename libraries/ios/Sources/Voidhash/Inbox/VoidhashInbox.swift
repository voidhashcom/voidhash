import Foundation
import VoidhashCore

/// A message in the person's inbox.
public struct InboxMessage: Sendable, Codable, Equatable, Identifiable {
    /// The id of the push notification it was saved with, if there was one.
    public let id: String
    /// Empty when the message was written without one.
    public let title: String
    /// Empty when the message was written without one.
    public let body: String
    public let imageUrl: String?
    /// What opening it leads to: a web address or one of your app's. It is what the sender wrote,
    /// so open only what your app knows.
    public let url: String?
    /// Your custom data, as you sent it.
    public let data: [String: JSONValue]
    /// Its buttons, in the order they were written.
    public let actions: [InboxAction]
    /// Whether the person read it, on any of their devices.
    public internal(set) var isRead: Bool
    /// When it came into the inbox.
    public let sentAt: Date
    /// When it leaves the inbox.
    public let expiresAt: Date

    public init(
        id: String, title: String, body: String, imageUrl: String? = nil, url: String? = nil,
        data: [String: JSONValue] = [:], actions: [InboxAction] = [], isRead: Bool = false,
        sentAt: Date, expiresAt: Date
    ) {
        self.id = id
        self.title = title
        self.body = body
        self.imageUrl = imageUrl
        self.url = url
        self.data = data
        self.actions = actions
        self.isRead = isRead
        self.sentAt = sentAt
        self.expiresAt = expiresAt
    }
}

/// A button of an ``InboxMessage``.
public struct InboxAction: Sendable, Codable, Equatable, Identifiable {
    public let id: String
    public let title: String
    /// `nil` when it leads where the message does.
    public let url: String?

    public init(id: String, title: String, url: String? = nil) {
        self.id = id
        self.title = title
        self.url = url
    }
}

/// The messages in the current person's inbox: what you saved there with a push notification or an
/// automation, also for people who refused notifications. From ``VoidhashClient/inbox``; you draw
/// the list.
///
/// The SDK asks Voidhash for messages only when you call ``getMessages()`` or iterate
/// ``messages()`` or ``unreadCount()``. They are kept on the device for the person they are for,
/// and removed when that person signs out. What the person reads or deletes counts at once and is
/// delivered in the background, also after an outage or a relaunch, so all of their devices agree.
public struct VoidhashInbox: Sendable {
    let client: VoidhashClient

    /// The person's messages, the newest first, at most 100, asked for now. While Voidhash cannot
    /// be reached these are the ones kept on the device, and this throws only when there are none.
    public func getMessages() async throws -> [InboxMessage] {
        return try await client.readInbox { try await $0.list() } ?? []
    }

    /// The person's messages, the newest first: those kept on the device at once, then whenever a
    /// message arrives, is read, is deleted or expires, and when another person signs in. While it
    /// is iterated the SDK asks Voidhash for new ones whenever the app is opened and when a push
    /// that was saved to the inbox arrives.
    public func messages() -> AsyncStream<[InboxMessage]> {
        return client.inboxUpdates()
    }

    /// How many of ``messages()`` the person has not read, kept current in the same way.
    public func unreadCount() -> AsyncStream<Int> {
        let messages = messages()
        return AsyncStream { continuation in
            let task = Task {
                var last: Int?
                for await list in messages {
                    let count = list.filter { !$0.isRead }.count
                    if count != last { continuation.yield(count) }
                    last = count
                }
                continuation.finish()
            }
            continuation.onTermination = { _ in task.cancel() }
        }
    }

    /// Marks a message read, on all of the person's devices. Returns once that is stored on this
    /// one. The id of a push notification is that of its message, so a tapped one can be marked too.
    public func markRead(_ messageId: String) async {
        await client.changeInbox([messageId], .read)
    }

    /// Marks every message read that is in the inbox on this device. Throws only when the device
    /// knows no messages yet and Voidhash cannot be reached.
    public func markAllRead() async throws {
        let unread = try await client.readInbox { try await $0.unreadIds() } ?? []
        await client.changeInbox(unread, .read)
    }

    /// Deletes a message for good, on all of the person's devices. Returns once that is stored on
    /// this one.
    public func delete(_ messageId: String) async {
        await client.changeInbox([messageId], .deleted)
    }
}
