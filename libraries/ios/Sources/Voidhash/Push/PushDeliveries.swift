import Foundation
@_spi(VoidhashFlows) import VoidhashCore

/// Tells Voidhash which pushes reached this device: the ones the app saw itself, while it was open
/// or by a tap, and the ones its Notification Service Extension could not report.
///
/// Each is stored first and reported until Voidhash answered. Without the end user's consent to
/// analytics nothing is stored or reported, and withdrawing it drops what waits.
actor PushDeliveries {
    private struct Arrival: Codable, Sendable {
        let id: String
        let deliveredAt: Double
    }
    private struct State: Codable, Sendable {
        var waiting: [Arrival] = []
        /// The last ones reported, since a tap follows most pushes shown while the app was open.
        var reported: [String] = []
    }

    static let path = "push-notifications/delivered"
    private static let key = "push:deliveries"
    private static let reportSize = 100
    private static let kept = 500
    private static let remembered = 50

    private let cache: CacheManager
    private let api: VoidhashApiClient
    private let headers: SdkHeaderFactory
    private let clock: any VoidhashClock
    private let gate: OutboundGate
    private let mayReport: @Sendable () -> Bool
    private let files: PushExtensionFiles?
    private var state: State?
    private var closed = false
    private var worker: Task<Void, Never>?
    private var retry: Task<Void, Never>?
    private var attempts = 0

    init(
        cache: CacheManager, api: VoidhashApiClient, headers: SdkHeaderFactory,
        clock: any VoidhashClock, gate: OutboundGate, files: PushExtensionFiles?,
        mayReport: @escaping @Sendable () -> Bool
    ) {
        self.cache = cache
        self.api = api
        self.headers = headers
        self.clock = clock
        self.gate = gate
        self.files = files
        self.mayReport = mayReport
    }

    /// Follows the end user's consent as it is now, and reports what the extension left.
    func refresh() async {
        guard !closed else { return }
        let mayReport = mayReport()
        files?.publish(reportsDeliveries: mayReport)
        guard mayReport else {
            files?.forgetAllDelivered()
            await change { $0.waiting = [] }
            return
        }
        await sync()
    }

    func arrived(_ id: String, at time: Double) async {
        guard !closed, mayReport() else { return }
        await change { state in
            guard !state.reported.contains(id), !state.waiting.contains(where: { $0.id == id })
            else { return }
            state.waiting.append(Arrival(id: id, deliveredAt: time))
            state.waiting = state.waiting.suffix(Self.kept)
        }
        await sync()
    }

    func shutdown() async {
        closed = true
        retry?.cancel()
        worker?.cancel()
        await worker?.value
    }

    private func sync() async {
        guard !closed, worker == nil else { return }
        retry?.cancel()
        worker = Task { await self.drain() }
    }

    private func drain() async {
        defer { worker = nil }
        while !closed, !Task.isCancelled, mayReport() {
            let left = files?.delivered() ?? [:]
            let waiting = await load().waiting
            let known = Set(waiting.map(\.id))
            let batch = Array(
                (waiting
                    + left.filter { !known.contains($0.key) }.sorted { $0.value < $1.value }
                    .map { Arrival(id: $0.key, deliveredAt: $0.value) }).prefix(Self.reportSize))
            guard !batch.isEmpty else { return }
            do {
                guard gate.allowsOutbound() else { throw URLError(.notConnectedToInternet) }
                let distinctId = await headers.identityStore.getDistinctId()
                _ = try await api.deviceRequest(
                    Self.path, headers: headers.build(distinctId: distinctId),
                    body: [
                        "deliveries": .array(
                            batch.map {
                                .object([
                                    "id": .string($0.id),
                                    "deliveredAt": .string(
                                        AnalyticsClient.iso8601($0.deliveredAt)),
                                ])
                            })
                    ])
            } catch {
                guard !closed, !Task.isCancelled else { return }
                // Voidhash judged them, and would judge them so again.
                if (error as? VoidhashApiError)?.isVerdict != true {
                    attempts += 1
                    let delay =
                        (error as? VoidhashApiError)?.retryAfterMilliseconds
                        ?? NetworkPolicy.backoffMilliseconds(attempt: attempts)
                    retry = Task { [weak self, clock] in
                        await clock.sleep(milliseconds: delay)
                        if !Task.isCancelled { await self?.sync() }
                    }
                    return
                }
            }
            attempts = 0
            let settled = Set(batch.map(\.id))
            files?.forgetDelivered(settled)
            await change { state in
                state.waiting.removeAll { settled.contains($0.id) }
                state.reported = (state.reported + batch.map(\.id)).suffix(Self.remembered)
            }
        }
    }

    private func load() async -> State {
        if let state { return state }
        let stored = await cache.get(Self.key, as: State.self)?.value
        // Another call may have loaded it while this one was suspended.
        let loaded = state ?? stored ?? State()
        state = loaded
        return loaded
    }

    private func change(_ change: (inout State) -> Void) async {
        let current = await load()
        var next = state ?? current
        change(&next)
        state = next
        await cache.set(Self.key, value: next)
    }
}
