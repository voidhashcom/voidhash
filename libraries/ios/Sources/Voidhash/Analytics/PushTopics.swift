import Foundation
@_spi(VoidhashFlows) import VoidhashCore

/// What some of your app's push notifications are about, as the current person has it.
public struct Topic: Sendable, Codable, Equatable, Identifiable {
    public let id: String
    public let name: String
    public let description: String?
    /// Whether the person gets the topic's push notifications: their choice, or the topic's
    /// default while they never chose.
    public let isSubscribed: Bool

    public init(id: String, name: String, description: String? = nil, isSubscribed: Bool) {
        self.id = id
        self.name = name
        self.description = description
        self.isSubscribed = isSubscribed
    }
}

/// The person's push topics.
///
/// A choice is stored on the device first and delivered in the background, with the time it was
/// made and for the person who made it, so it survives an outage, a relaunch and a sign-out.
actor PushTopics {
    /// One choice the backend has not confirmed yet.
    struct Choice: Codable, Equatable, Sendable {
        let owner: String
        let topicId: String
        let isSubscribed: Bool
        let chosenAt: Double
    }
    /// The topics last read, with the person they were read for.
    private struct Listing: Codable, Sendable {
        let owner: String
        let topics: [Topic]
    }
    private struct Answer: Decodable { let topics: [Topic] }

    static let listingKey = "push:topics"
    static let choicesKey = "push:topic-choices"

    private let cache: CacheManager
    private let api: VoidhashApiClient
    private let headers: SdkHeaderFactory
    private let clock: any VoidhashClock
    private let gate: OutboundGate
    private let diagnostics: DiagnosticEmitter
    private var choices: [Choice] = []
    private var loaded = false
    private var closed = false
    private var worker: Task<Void, Never>?
    private var retry: Task<Void, Never>?
    private var attempts = 0
    /// Whether delivery was asked for since `worker` last looked at the choices.
    private var isWanted = false
    /// The last request started. One runs at a time, so a list read while a choice is on its way
    /// cannot answer with what the person had before it.
    private var lastRequest: Task<Void, Never>?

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

    private func load() async {
        guard !loaded else { return }
        let stored = await cache.get(Self.choicesKey, as: [Choice].self)?.value ?? []
        if !loaded {
            loaded = true
            choices = stored
        }
    }

    /// The topics of the person in effect. When the backend cannot be reached they are the ones
    /// last read on this device, and this throws only without any. Choices still to deliver are
    /// applied either way.
    func list() async throws -> [Topic] {
        await load()
        let owner = await headers.identityStore.getDistinctId()
        let fetched = await inTurn { topics -> Result<[Topic], any Error> in
            do {
                _ = try await topics.deliverChoices()
                let answer = try await topics.fetch(owner: owner)
                if await topics.headers.identityStore.getDistinctId() == owner {
                    await topics.store(answer, owner: owner)
                }
                return .success(answer)
            } catch {
                return .failure(error)
            }
        }
        if let known = await stored(owner: owner) { return known }
        return try fetched.get()
    }

    /// Stores the choice of the person in effect and starts its delivery.
    func set(_ topicId: String, isSubscribed: Bool) async {
        await load()
        let owner = await headers.identityStore.getDistinctId()
        choices.removeAll { $0.owner == owner && $0.topicId == topicId }
        choices.append(
            Choice(
                owner: owner, topicId: topicId, isSubscribed: isSubscribed, chosenAt: clock.now()))
        await saveChoices()
        await sync()
    }

    /// Delivers the stored choices in the background, now and until the backend judged each. Those
    /// waiting for the identity token of someone who signed out are left to the next call.
    func sync() async {
        await load()
        guard !closed, !choices.isEmpty else { return }
        retry?.cancel()
        retry = nil
        isWanted = true
        guard worker == nil else { return }
        worker = Task { await self.drain() }
    }

    func shutdown() async {
        closed = true
        retry?.cancel()
        worker?.cancel()
        await worker?.value
    }

    private func drain() async {
        defer { worker = nil }
        while !closed, !Task.isCancelled, isWanted {
            isWanted = false
            let outcome = await inTurn { topics -> Result<Set<String>, any Error> in
                do {
                    return .success(try await topics.deliverChoices())
                } catch {
                    return .failure(error)
                }
            }
            var retryAfter: Double?
            switch outcome {
            case .success(let waiting):
                guard waiting.contains(await headers.identityStore.getDistinctId()) else {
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
        _ work: @escaping @Sendable (isolated PushTopics) async -> Value
    ) async -> Value {
        let previous = lastRequest
        let request = Task {
            await previous?.value
            return await work(self)
        }
        lastRequest = Task { _ = await request.value }
        return await request.value
    }

    /// Sends the stored choices, oldest first, and throws at one the backend could not take now.
    /// Only its own refusal drops a choice, as one about a topic that no longer exists.
    ///
    /// - Returns: The people whose choices wait for their identity token. They hold up nobody
    ///   else's: the app can rarely give the token of someone who signed out.
    private func deliverChoices() async throws -> Set<String> {
        var waiting: Set<String> = []
        while let choice = choices.first(where: { !waiting.contains($0.owner) }) {
            guard !closed, gate.allowsOutbound() else { throw URLError(.notConnectedToInternet) }
            do {
                try await api.setPushTopic(
                    choice.topicId, headers: headers.build(distinctId: choice.owner),
                    isSubscribed: choice.isSubscribed,
                    chosenAt: AnalyticsClient.iso8601(choice.chosenAt))
                // Delivered, so the topics last read keep it once it leaves the queue.
                if let known = await stored(owner: choice.owner) {
                    await store(known, owner: choice.owner)
                }
            } catch let error as VoidhashApiError where error.isAwaitingIdentityToken {
                waiting.insert(choice.owner)
                continue
            } catch let error as VoidhashApiError where error.isVerdict {
                diagnostics.emit(
                    .transport, code: "PUSH_TOPIC_CHOICE_REFUSED", operation: "pushTopics.set",
                    httpStatus: error.statusCode,
                    message:
                        "Voidhash refused the choice about the push topic \"\(choice.topicId)\", so it was dropped."
                )
            }
            // A newer choice about the same topic stays.
            choices.removeAll { $0 == choice }
            await saveChoices()
        }
        return waiting
    }

    private func fetch(owner: String) async throws -> [Topic] {
        guard !closed, gate.allowsOutbound() else { throw URLError(.notConnectedToInternet) }
        let data = try await api.deviceRequest(
            "push-topics", headers: headers.build(distinctId: owner))
        return try JSONDecoder().decode(Answer.self, from: data).topics
    }

    /// The topics last read for `owner`, with the choices still to deliver applied.
    private func stored(owner: String) async -> [Topic]? {
        guard let listing = await cache.get(Self.listingKey, as: Listing.self)?.value,
            listing.owner == owner
        else { return nil }
        return listing.topics.map { topic in
            guard let choice = choices.first(where: { $0.owner == owner && $0.topicId == topic.id })
            else { return topic }
            return Topic(
                id: topic.id, name: topic.name, description: topic.description,
                isSubscribed: choice.isSubscribed)
        }
    }

    private func store(_ topics: [Topic], owner: String) async {
        await cache.set(Self.listingKey, value: Listing(owner: owner, topics: topics))
    }

    private func saveChoices() async {
        await cache.set(Self.choicesKey, value: choices)
    }
}
