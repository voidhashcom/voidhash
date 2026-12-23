import Foundation
@_spi(VoidhashFlows) import VoidhashCore

/// The person's inbox as the device knows it.
///
/// What the person does to a message is stored on the device first, without its content, and
/// delivered in the background for the person who did it, so it survives an outage, a relaunch and
/// a sign-out. Until it is delivered it is applied over every list.
actor InboxMessages {
    /// What the person did to a message that the backend has not confirmed yet.
    struct Change: Codable, Equatable, Sendable {
        enum Kind: String, Codable, Sendable { case read, deleted }
        let owner: String
        let id: String
        let kind: Kind
    }
    /// The messages last read, with the person they are for.
    private struct Listing: Codable, Sendable {
        let owner: String
        var messages: [InboxMessage]
    }

    static let listingKey = "inbox:messages"
    static let changesKey = "inbox:changes"
    /// The backend takes no more of each in one request.
    private static let changesPerRequest = 200
    /// An app that is opened again and again asks no more often than this.
    static let refreshIntervalMilliseconds: Double = 60_000

    /// Feeds ``VoidhashInbox/messages()``.
    nonisolated let updates = UpdateBroadcaster<[InboxMessage]>(replaysLatest: true)

    private let cache: CacheManager
    private let api: VoidhashApiClient
    private let headers: SdkHeaderFactory
    private let clock: any VoidhashClock
    private let gate: OutboundGate
    private let diagnostics: DiagnosticEmitter

    private var changes: [Change] = []
    private var listing: Listing?
    /// The person ``follow()`` last found in effect; `nil` before it ran.
    private var followed: String?
    private var loading: Task<Void, Never>?
    private var closed = false
    private var worker: Task<Void, Never>?
    private var retry: Task<Void, Never>?
    private var attempts = 0
    /// Whether delivery was asked for since `worker` last looked at the changes.
    private var isWanted = false
    /// The last request started. One runs at a time, so a list never lacks a change that was on
    /// its way when it was read.
    private var lastRequest: Task<Void, Never>?

    /// What the app was given last; `nil` until the device knows any messages for the person.
    private var shown: [InboxMessage]?
    private var expiry: Task<Void, Never>?
    private var refresh: Task<Void, Never>?
    /// Whether there may be messages the device was not told about, whenever it last asked.
    private var isStale = true
    private var refreshedAt: Double = 0

    init(
        cache: CacheManager, api: VoidhashApiClient, headers: SdkHeaderFactory,
        clock: any VoidhashClock, gate: OutboundGate, diagnostics: DiagnosticEmitter
    ) {
        self.cache = cache
        self.api = api
        self.headers = headers
        self.clock = clock
        self.gate = gate
        self.diagnostics = diagnostics
    }

    /// Reads the storage once; from then on what is in memory is what it holds.
    private func load() async {
        if loading == nil {
            loading = Task {
                self.changes = await cache.get(Self.changesKey, as: [Change].self)?.value ?? []
                self.listing = await cache.get(Self.listingKey, as: Listing.self)?.value
            }
        }
        await loading?.value
    }

    private func currentOwner() async -> String {
        return await headers.identityStore.getDistinctId()
    }

    // MARK: - For the app

    /// The messages of the person in effect. When the backend cannot be reached they are the ones
    /// kept on this device, and this throws only without any.
    func list() async throws -> [InboxMessage] {
        await load()
        while true {
            let owner = await currentOwner()
            let asked = await ask(owner)
            // Someone else signed in meanwhile, who must not get this person's.
            guard await currentOwner() == owner else { continue }
            if let known = stored(owner) { return known }
            try asked.get()
            return []
        }
    }

    func unreadIds() async throws -> [String] {
        await load()
        if let known = stored(await currentOwner()) {
            return known.filter { !$0.isRead }.map(\.id)
        }
        return try await list().filter { !$0.isRead }.map(\.id)
    }

    /// Stores what the person in effect did and starts its delivery.
    func change(_ ids: [String], _ kind: Change.Kind) async {
        await load()
        let owner = await currentOwner()
        for id in ids {
            // A message that is deleted needs no more telling that it was read.
            guard !changes.contains(Change(owner: owner, id: id, kind: .deleted)) else { continue }
            changes.removeAll { $0.owner == owner && $0.id == id }
            changes.append(Change(owner: owner, id: id, kind: kind))
        }
        show(owner)
        await saveChanges()
        await sync()
    }

    /// The app began to show the messages or their count.
    func opened() async {
        await load()
        show(await currentOwner())
        startRefresh()
    }

    // MARK: - For the client

    /// Follows the person now in effect: forgets the messages of anyone else, delivers what waits,
    /// and asks for the person's messages if the app shows them.
    func follow() async {
        await load()
        let owner = await currentOwner()
        followed = owner
        if let listing, listing.owner != owner {
            self.listing = nil
            // Whoever sees the list must not see the previous person's until the new one's is there.
            show([])
            await cache.delete(Self.listingKey)
        }
        isStale = true
        await sync()
        refreshIfShown()
    }

    /// A push that was saved to the inbox arrived while the app is open, or was tapped.
    func arrived() {
        isStale = true
        refreshIfShown()
    }

    /// Asks for the messages if the app is showing them and didn't just ask.
    func refreshIfShown() {
        if updates.hasStreams { startRefresh() }
    }

    func shutdown() async {
        closed = true
        updates.finish()
        expiry?.cancel()
        retry?.cancel()
        refresh?.cancel()
        worker?.cancel()
        await worker?.value
    }

    /// Delivers what waits in the background, now and until the backend judged all of it. Those of
    /// someone who signed out that wait for their identity token are left to the next call.
    func sync() async {
        await load()
        guard !closed, !changes.isEmpty else { return }
        retry?.cancel()
        retry = nil
        isWanted = true
        guard worker == nil else { return }
        worker = Task { await self.drain() }
    }

    // MARK: - Requests

    private func startRefresh() {
        guard !closed else { return }
        guard isStale || clock.monotonicNow() - refreshedAt >= Self.refreshIntervalMilliseconds
        else { return }
        isStale = true
        // The one under way asks once more, as it may have been answered before the message came.
        guard refresh == nil else { return }
        refresh = Task { await self.refreshWhileStale() }
    }

    private func refreshWhileStale() async {
        defer { refresh = nil }
        while !closed, isStale {
            // Asked for again when the app is opened or the network is back.
            if case .failure = await ask(await currentOwner()) { return }
        }
    }

    /// Asks for the messages of `owner`, after delivering what was done to them.
    private func ask(_ owner: String) async -> Result<Void, any Error> {
        isStale = false
        refreshedAt = clock.monotonicNow()
        let outcome = await inTurn { inbox -> Result<Void, any Error> in
            do {
                _ = try await inbox.deliverChanges()
                let messages = try await inbox.fetch(owner: owner)
                let current = await inbox.currentOwner()
                // Whoever signed in while this resumed was followed already.
                if current == owner, inbox.followed ?? owner == owner, !inbox.closed {
                    await inbox.store(messages, owner: owner)
                    inbox.show(owner)
                }
                return .success(())
            } catch {
                return .failure(error)
            }
        }
        if case .failure = outcome { isStale = true }
        return outcome
    }

    private func drain() async {
        defer { worker = nil }
        while !closed, !Task.isCancelled, isWanted {
            isWanted = false
            let outcome = await inTurn { inbox -> Result<Set<String>, any Error> in
                do {
                    return .success(try await inbox.deliverChanges())
                } catch {
                    return .failure(error)
                }
            }
            var retryAfter: Double?
            switch outcome {
            case .success(let waiting):
                guard waiting.contains(await currentOwner()) else {
                    attempts = 0
                    continue
                }
            case .failure(let error):
                retryAfter = (error as? VoidhashApiError)?.retryAfterMilliseconds
            }
            guard !closed, !Task.isCancelled else { return }
            attempts += 1
            let delay = retryAfter ?? NetworkPolicy.backoffMilliseconds(attempt: attempts)
            retry?.cancel()
            retry = Task { [weak self, clock] in
                await clock.sleep(milliseconds: delay)
                if !Task.isCancelled { await self?.sync() }
            }
            return
        }
    }

    /// Runs `work` after every request started before it.
    private func inTurn<Value: Sendable>(
        _ work: @escaping @Sendable (isolated InboxMessages) async -> Value
    ) async -> Value {
        let previous = lastRequest
        let request = Task {
            await previous?.value
            return await work(self)
        }
        lastRequest = Task { _ = await request.value }
        return await request.value
    }

    /// Sends what waits, oldest first, and throws at what the backend could not take now. Only its
    /// own refusal drops a change.
    ///
    /// - Returns: The people whose changes wait for their identity token. They hold up nobody
    ///   else's: the app can rarely give the token of someone who signed out.
    private func deliverChanges() async throws -> Set<String> {
        var waiting: Set<String> = []
        while let owner = changes.first(where: { !waiting.contains($0.owner) })?.owner {
            guard !closed, gate.allowsOutbound() else { throw URLError(.notConnectedToInternet) }
            let batch = Array(
                changes.filter { $0.owner == owner }.prefix(Self.changesPerRequest))
            func ids(_ kind: Change.Kind) -> JSONValue {
                return .array(batch.filter { $0.kind == kind }.map { .string($0.id) })
            }
            do {
                _ = try await api.deviceRequest(
                    "inbox/changes", headers: headers.build(distinctId: owner),
                    body: ["readIds": ids(.read), "deletedIds": ids(.deleted)])
                // The messages kept stay as they are shown once the changes leave the queue.
                if let known = stored(owner) { await store(known, owner: owner) }
                changes.removeAll { batch.contains($0) }
            } catch let error as VoidhashApiError where error.isAwaitingIdentityToken {
                waiting.insert(owner)
                continue
            } catch let error as VoidhashApiError where error.isVerdict {
                diagnostics.emit(
                    .transport, code: "INBOX_CHANGE_REFUSED", operation: "inbox.change",
                    httpStatus: error.statusCode,
                    message:
                        "Voidhash refused what was read or deleted in the inbox, so it was dropped."
                )
                changes.removeAll { batch.contains($0) }
                show(await currentOwner())
            }
            await saveChanges()
        }
        return waiting
    }

    private struct Answer: Decodable {
        struct Message: Decodable {
            let id: String
            let title: String
            let body: String
            let imageUrl: String?
            let url: String?
            let data: [String: JSONValue]
            let actions: [InboxAction]
            let isRead: Bool
            let sentAt: String
            let expiresAt: String
        }
        let messages: [Message]
    }

    private func fetch(owner: String) async throws -> [InboxMessage] {
        guard !closed, gate.allowsOutbound() else { throw URLError(.notConnectedToInternet) }
        let data = try await api.deviceRequest(
            "inbox/messages", headers: headers.build(distinctId: owner))
        return try JSONDecoder().decode(Answer.self, from: data).messages.map { message in
            guard let sentAt = Self.timestamp(message.sentAt),
                let expiresAt = Self.timestamp(message.expiresAt)
            else { throw VoidhashApiError.invalidResponse("An inbox message has no valid time") }
            return InboxMessage(
                id: message.id, title: message.title, body: message.body,
                imageUrl: message.imageUrl, url: message.url, data: message.data,
                actions: message.actions, isRead: message.isRead, sentAt: sentAt,
                expiresAt: expiresAt)
        }
    }

    private static func timestamp(_ text: String) -> Date? {
        let formatter = ISO8601DateFormatter()
        formatter.formatOptions = [.withInternetDateTime, .withFractionalSeconds]
        return formatter.date(from: text)
    }

    // MARK: - What the device knows

    /// The messages kept for `owner` that have not expired, with what is still to deliver applied.
    private func stored(_ owner: String) -> [InboxMessage]? {
        guard let listing, listing.owner == owner else { return nil }
        let now = Date(timeIntervalSince1970: clock.now() / 1000)
        let mine = changes.filter { $0.owner == owner }
        let deleted = Set(mine.filter { $0.kind == .deleted }.map(\.id))
        let read = Set(mine.filter { $0.kind == .read }.map(\.id))
        return listing.messages.compactMap { message in
            guard message.expiresAt > now, !deleted.contains(message.id) else { return nil }
            var message = message
            message.isRead = message.isRead || read.contains(message.id)
            return message
        }
    }

    private func store(_ messages: [InboxMessage], owner: String) async {
        let listing = Listing(owner: owner, messages: messages)
        self.listing = listing
        await cache.set(Self.listingKey, value: listing)
    }

    private func saveChanges() async {
        await cache.set(Self.changesKey, value: changes)
    }

    /// Gives the app the messages of `owner`, once the device knows any, and again when the next
    /// one expires.
    private func show(_ owner: String) {
        guard let messages = stored(owner) else { return }
        show(messages)
        expiry?.cancel()
        guard let next = messages.map(\.expiresAt).min() else { return }
        let wait = next.timeIntervalSince1970 * 1000 - clock.now()
        expiry = Task { [weak self, clock] in
            await clock.sleep(milliseconds: wait)
            if !Task.isCancelled { await self?.show(owner) }
        }
    }

    private func show(_ messages: [InboxMessage]) {
        guard messages != shown else { return }
        shown = messages
        updates.yield(messages)
    }
}
