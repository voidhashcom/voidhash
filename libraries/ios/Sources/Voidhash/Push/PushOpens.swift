import Foundation
import VoidhashCore

/// Which taps were recorded and given to the app, so that each is once, however many ways tell
/// the SDK about it, and also after the process ended.
actor PushOpens {
    private struct State: Codable, Sendable {
        var recorded: [String] = []
        var delivered: [String] = []
    }

    private static let key = "push:opens"
    private static let remembered = 50

    private let cache: CacheManager
    private var state: State?

    init(cache: CacheManager) {
        self.cache = cache
    }

    /// Whether the open of `sendId` is still to be recorded; from then on it no longer is.
    func claimRecord(_ sendId: String) async -> Bool {
        return await claim(\.recorded, sendId)
    }

    /// Whether the open of `sendId` is still to be given to the app; from then on it no longer is.
    func claimDelivery(_ sendId: String) async -> Bool {
        return await claim(\.delivered, sendId)
    }

    private func claim(_ ids: WritableKeyPath<State, [String]>, _ sendId: String) async -> Bool {
        if state == nil {
            let stored = await cache.get(PushOpens.key, as: State.self)?.value
            // Another claim may have loaded it while this one was suspended.
            state = state ?? stored ?? State()
        }
        var next = state ?? State()
        guard !next[keyPath: ids].contains(sendId) else { return false }
        next[keyPath: ids].append(sendId)
        next[keyPath: ids] = next[keyPath: ids].suffix(PushOpens.remembered)
        state = next
        await cache.set(PushOpens.key, value: next)
        return true
    }
}
