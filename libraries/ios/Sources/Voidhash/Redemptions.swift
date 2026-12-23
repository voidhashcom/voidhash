import Foundation
@_spi(VoidhashFlows) import VoidhashCore

/// What redeeming a link to a web purchase came to.
public enum RedemptionResult: Sendable, Equatable {
    /// The purchase is the current person's: redeemed now, or by them before.
    ///
    /// `person` has the access they have now, as ``VoidhashClient/getCurrentPerson(forceFetch:)``
    /// answers too. `answers` is what your server attached to the link, such as the answers of a
    /// web quiz.
    case redeemed(person: SdkPerson, answers: [String: JSONValue])
    /// The link is older than an hour. The purchase is safe: your server can make a new link.
    ///
    /// `maskedEmail` is the buyer's address as they can recognize it, such as `a•••@e•••.com`, or
    /// `nil` when your server gave none with the link.
    case expired(maskedEmail: String?)
    /// Someone else redeemed the link.
    case alreadyRedeemed
    /// The buyer signed in to an account, which keeps the purchase. Sign in to it instead.
    case belongsToAnotherPerson
    /// Not a link of this app, or nothing is left of the purchase, such as after a refund.
    case invalid
}

/// The body of a redemption's answer.
struct RedemptionAnswer: Decodable {
    let status: String
    let person: SdkPerson?
    let answers: [String: JSONValue]?
    let maskedEmail: String?

    /// - Throws: When the purchase was redeemed but nobody is named.
    func result() throws -> RedemptionResult {
        switch status {
        case "redeemed":
            guard let person else {
                throw VoidhashApiError.invalidResponse("Missing person", statusCode: 200)
            }
            return .redeemed(person: person, answers: answers ?? [:])
        case "expired":
            return .expired(maskedEmail: maskedEmail)
        case "alreadyRedeemed":
            return .alreadyRedeemed
        case "belongsToAnotherPerson":
            return .belongsToAnotherPerson
        default:
            return .invalid
        }
    }
}

/// The part of `url` that redeems a web purchase; `nil` for any other address.
func redemptionLink(_ url: URL) -> URL? {
    guard var parts = URLComponents(url: url, resolvingAgainstBaseURL: false),
        parts.scheme?.lowercased() == "https", parts.host?.isEmpty == false
    else { return nil }
    let path = parts.percentEncodedPath
    let prefix = "/l/r."
    let token = path.dropFirst(prefix.count)
    guard path.hasPrefix(prefix), token.utf8.count == 32,
        token.allSatisfy({ $0.isASCII && ($0.isLetter || $0.isNumber || $0 == "-" || $0 == "_") })
    else { return nil }
    parts.user = nil
    parts.password = nil
    parts.query = nil
    parts.fragment = nil
    return parts.url
}

/// The redemption links the app was opened with.
///
/// Each is kept until the app heard what came of it, so an offline device or an ended process
/// loses neither the purchase nor its answers: asking again as the same person answers the same.
actor Redemptions {
    private struct PendingLink: Codable, Sendable {
        let url: URL
        let openedAt: Double
    }

    static let pendingKey = "redemptions:pending"
    private static let maxPending = 8
    private static let forgetAfterMilliseconds: Double = 24 * 60 * 60 * 1000
    private static let retryCapMilliseconds: Double = 60_000

    /// What came of the links, kept for the first stream while there is none.
    nonisolated let results = UpdateBroadcaster<RedemptionResult>(
        keepsWhileUnsubscribed: Redemptions.maxPending)

    private let cache: CacheManager
    private let clock: any VoidhashClock
    private let warn: VoidhashWarningHandler
    /// Asks Voidhash for the current person.
    private let redeem: @Sendable (URL) async throws -> RedemptionResult
    private var pending: [PendingLink] = []
    /// The pending links whose result the app has not heard.
    private var settled: Set<URL> = []
    private var isLoaded = false
    private var isClosed = false
    private var worker: Task<Void, Never>?

    init(
        cache: CacheManager, clock: any VoidhashClock, warn: @escaping VoidhashWarningHandler,
        redeem: @escaping @Sendable (URL) async throws -> RedemptionResult
    ) {
        self.cache = cache
        self.clock = clock
        self.warn = warn
        self.redeem = redeem
    }

    /// Redeems `link`, one ``redemptionLink(_:)`` made, as soon as Voidhash can be reached.
    func open(_ link: URL) async {
        await load()
        if !pending.contains(where: { $0.url == link }) {
            pending.append(PendingLink(url: link, openedAt: clock.now()))
            pending = Array(pending.suffix(Self.maxPending))
            await save()
        }
        resume()
    }

    /// Takes up what an earlier launch left.
    func start() async {
        await load()
        resume()
    }

    /// The app has a stream, which was given every result so far.
    func resultsWereHeard() async {
        guard !settled.isEmpty else { return }
        pending.removeAll { settled.contains($0.url) }
        settled = []
        await save()
    }

    /// Forgets what came of links nobody heard about: they were another person's.
    func forgetResults() async {
        results.forgetReplay()
        await resultsWereHeard()
    }

    func shutdown() async {
        isClosed = true
        results.finish()
        worker?.cancel()
        await worker?.value
    }

    private func load() async {
        guard !isLoaded else { return }
        let stored = await cache.get(Self.pendingKey, as: [PendingLink].self)?.value ?? []
        // Another call may have loaded them while this one was suspended.
        guard !isLoaded else { return }
        isLoaded = true
        let now = clock.now()
        pending = stored.filter { now - $0.openedAt < Self.forgetAfterMilliseconds }
    }

    private func save() async {
        if pending.isEmpty {
            await cache.delete(Self.pendingKey)
        } else {
            await cache.set(Self.pendingKey, value: pending)
        }
    }

    private func resume() {
        guard !isClosed, worker == nil else { return }
        worker = Task { await self.settle() }
    }

    private func settle() async {
        defer { worker = nil }
        var attempts = 0
        while !isClosed, !Task.isCancelled,
            let link = pending.first(where: { !settled.contains($0.url) })?.url
        {
            do {
                let result = try await redeem(link)
                guard !isClosed else { return }
                attempts = 0
                settled.insert(link)
                if results.yield(result) { await resultsWereHeard() }
            } catch let error as VoidhashApiError where error.isVerdict {
                warn("A redemption link was refused: \(error.message)")
                attempts = 0
                pending.removeAll { $0.url == link }
                await save()
            } catch {
                attempts += 1
                await clock.sleep(
                    milliseconds: NetworkPolicy.backoffMilliseconds(
                        attempt: attempts, cap: Self.retryCapMilliseconds))
            }
        }
    }
}
