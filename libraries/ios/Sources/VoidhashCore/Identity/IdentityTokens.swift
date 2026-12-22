import Foundation

/// Why there is no usable identity token for a person.
public enum IdentityTokenFailureReason: String, Sendable, Equatable {
    /// Voidhash refused the token as expired: the backend's clock is wrong, or the token was reused.
    case expired
    /// Voidhash knows no key that made the token's signature: the key was removed, or is another
    /// project's.
    case invalidSignature
    /// The callback returned something other than an identity token, or one signed the wrong way.
    case invalidToken
    /// The callback threw, took too long, or returned nothing while Voidhash needs a token.
    case providerFailed
    /// The token was signed for another person than the one the callback was asked for.
    case wrongPerson
}

/// What the `onIdentityTokenFailure` option is told.
public struct IdentityTokenFailure: Error, Sendable, Equatable {
    /// The person the token was for, who is signed in now.
    public let distinctId: String
    public let reason: IdentityTokenFailureReason
    /// A sentence for the app's logs. It never holds the token.
    public let message: String

    public init(distinctId: String, reason: IdentityTokenFailureReason, message: String) {
        self.distinctId = distinctId
        self.reason = reason
        self.message = message
    }
}

/// Returns the identity token the app's backend signed for the person with the given distinct id,
/// or `nil` when it has none.
public typealias IdentityTokenProvider =
    @Sendable (_ distinctId: String) async throws -> String?

/// Told why there is no usable identity token for the person who is signed in.
public typealias IdentityTokenFailureHandler = @Sendable (IdentityTokenFailure) -> Void

/// The tokens that prove whose requests these are, from the app's `identityToken` callback.
///
/// They are kept in memory only, by person: work queued for someone who has signed out can still be
/// sent with theirs. The callback runs once at a time per person and never holds up a request for
/// more than ``waitMilliseconds``.
public actor IdentityTokens {
    /// The header a request names its person's identity token in.
    public static let header = "x-identity-token"
    /// Sent in place of a token by an app that can sign but has no token now.
    public static let pending = "pending"

    /// How long one request waits for the callback before it goes out without a token.
    public static let waitMilliseconds: Double = 5000
    /// The same for a request Voidhash also answers without a token, such as resolving a paywall.
    public static let optionalWaitMilliseconds: Double = 2000
    /// A callback that has not answered by then is asked again.
    static let callbackTimeoutMilliseconds: Double = 30_000
    /// How long before it expires a token is replaced.
    static let refreshAheadMilliseconds: Double = 60_000
    /// How long the callback is left alone after it gave no usable token.
    static let pauseMilliseconds: Double = 10_000
    /// The same for a person who is not signed in now, whose token the app can rarely get.
    static let pauseForOthersMilliseconds: Double = 300_000
    /// How long requests are held back once Voidhash said it takes none without a token.
    static let requiredMilliseconds: Double = 300_000

    /// Times on the monotonic clock, like every other time here.
    private struct Held {
        let token: String
        let refreshAt: Double
        let expiresAt: Double
    }

    private struct Asked {
        let id: Int
        let startedAt: Double
        var isLateReported = false
        var isAnswered = false
        var timeout: Task<Void, Never>?
        var waiters: [Int: CheckedContinuation<Void, Never>] = [:]
    }

    private struct Claims: Decodable {
        let sub: String
        let iat: Double
        let exp: Double
    }

    private let provider: IdentityTokenProvider
    private let onFailure: IdentityTokenFailureHandler?
    private let currentPerson: @Sendable () async -> String
    private let onArrival: @Sendable (String) -> Void
    private let clock: any VoidhashClock
    private let sleep: @Sendable (Double) async -> Void

    private var held: [String: Held] = [:]
    private var asked: [String: Asked] = [:]
    private var pausedUntil: [String: Double] = [:]
    private var waiting: Set<String> = []
    private var requiredUntil = -Double.infinity
    private var lastId = 0

    /// - Parameters:
    ///   - provider: The app's `identityToken` callback.
    ///   - onFailure: The app's `onIdentityTokenFailure` callback.
    ///   - currentPerson: The distinct id in effect. Only failures for that person are reported:
    ///     what someone else left behind is not the app's concern.
    ///   - onArrival: Called with a person whose requests went out without a token, once there is
    ///     one.
    ///   - clock: Time source for expiry and pauses.
    ///   - sleep: What the waits are measured with; real time, whatever `clock` is.
    public init(
        provider: @escaping IdentityTokenProvider,
        onFailure: IdentityTokenFailureHandler? = nil,
        currentPerson: @escaping @Sendable () async -> String,
        onArrival: @escaping @Sendable (String) -> Void = { _ in },
        clock: any VoidhashClock = SystemVoidhashClock(),
        sleep: @escaping @Sendable (Double) async -> Void = { milliseconds in
            await NetworkPolicy.sleep(milliseconds: milliseconds)
        }
    ) {
        self.provider = provider
        self.onFailure = onFailure
        self.currentPerson = currentPerson
        self.onArrival = onArrival
        self.clock = clock
        self.sleep = sleep
    }

    /// Asks the app at the next request for `person`, as someone who just signed in.
    public func resume(_ person: String) {
        pausedUntil[person] = nil
    }

    /// Whether something of `person`'s was held back or refused for want of a token.
    public func isAwaiting(_ person: String) -> Bool {
        return waiting.contains(person)
    }

    /// Sends a request made for `person` through `request`, which gets the header's value: `nil`
    /// for a person who needs none. A token Voidhash refuses is replaced once.
    ///
    /// While Voidhash takes no request without a token and there is none, the request is not sent
    /// and fails as Voidhash would refuse it.
    ///
    /// - Parameters:
    ///   - isOptional: Voidhash answers the request without a token too, so it is sent anyway.
    ///   - asks: Whether the app may be asked; without it only a token already held is used.
    public func send<Value: Sendable>(
        for person: String, isOptional: Bool = false, asks: Bool = true,
        _ request: @Sendable (String?) async throws -> Value
    ) async throws -> Value {
        guard !IdentityStore.isAnonymous(person) else {
            return try await request(nil)
        }
        if asks {
            await waitForToken(
                of: person,
                milliseconds: isOptional
                    ? IdentityTokens.optionalWaitMilliseconds : IdentityTokens.waitMilliseconds)
        }
        let token = take(person)
        if token == IdentityTokens.pending, asks, !isOptional,
            clock.monotonicNow() < requiredUntil
        {
            throw VoidhashApiError.http(
                statusCode: 400, tag: VoidhashApiError.identityTokenRequiredTag,
                message: "Waiting for an identity token from the app"
            ).awaitingIdentityToken()
        }
        let refusal: VoidhashApiError
        do {
            return try await request(token)
        } catch let error as VoidhashApiError where error.isIdentityTokenInvalid {
            refusal = error
        } catch let error as VoidhashApiError where error.isIdentityTokenRequired {
            requiredUntil = clock.monotonicNow() + IdentityTokens.requiredMilliseconds
            await report(
                person, .providerFailed,
                "Voidhash needs an identity token for this person, and the identityToken callback gave none."
            )
            throw error
        }

        if held[person]?.token == token {
            held[person] = nil
        }
        await waitForToken(of: person, milliseconds: IdentityTokens.waitMilliseconds)
        let next = take(person)
        guard next != IdentityTokens.pending, next != token else {
            await refused(person, refusal)
            throw refusal
        }
        do {
            return try await request(next)
        } catch let error as VoidhashApiError where error.isIdentityTokenInvalid {
            await refused(person, error)
            throw error
        }
    }

    /// Voidhash refused `person`'s token again: the callback is left alone for a while.
    private func refused(_ person: String, _ error: VoidhashApiError) async {
        held[person] = nil
        waiting.insert(person)
        let reason: IdentityTokenFailureReason
        switch error.identityTokenReason {
        case "expired":
            reason = .expired
        case "wrong_person":
            reason = .wrongPerson
        case "invalid_signature", "unknown_key":
            reason = .invalidSignature
        default:
            reason = .invalidToken
        }
        await fail(person, reason, error.message)
    }

    /// The token held for `person`, or ``pending``, in which case its arrival is announced.
    private func take(_ person: String) -> String {
        if let token = held[person], clock.monotonicNow() < token.expiresAt {
            return token.token
        }
        waiting.insert(person)
        return IdentityTokens.pending
    }

    /// Asks the app for a token when `person`'s is missing or about to expire, and waits up to
    /// `milliseconds` from the start of the call when the one held cannot be used for this request.
    private func waitForToken(of person: String, milliseconds: Double) async {
        let now = clock.monotonicNow()
        let token = held[person]
        if let token, now < token.refreshAt {
            return
        }
        if let paused = pausedUntil[person], now < paused {
            return
        }
        if asked[person] == nil {
            ask(person)
        }
        if let token, now < token.expiresAt {
            return
        }
        guard let request = asked[person] else {
            return
        }
        // The callback may have been running for longer than this request waits.
        let left = request.startedAt + milliseconds - now
        if left > 0 {
            lastId += 1
            let waiter = lastId
            let expiry = Task { [sleep] in
                await sleep(left)
                self.stopWaiting(for: person, waiter)
            }
            await withCheckedContinuation { asked[person]?.waiters[waiter] = $0 }
            expiry.cancel()
        }
        guard let running = asked[person], running.id == request.id, !running.isAnswered,
            !running.isLateReported,
            milliseconds == IdentityTokens.waitMilliseconds
        else {
            return
        }
        asked[person]?.isLateReported = true
        await report(
            person, .providerFailed,
            "The identityToken callback took more than \(Int(IdentityTokens.waitMilliseconds / 1000)) seconds. Requests wait for it."
        )
    }

    private func stopWaiting(for person: String, _ waiter: Int) {
        asked[person]?.waiters.removeValue(forKey: waiter)?.resume()
    }

    private func ask(_ person: String) {
        lastId += 1
        let id = lastId
        asked[person] = Asked(id: id, startedAt: clock.monotonicNow())
        // The callback may ignore cancellation, so the timeout ends the wait, not the call.
        asked[person]?.timeout = Task { [sleep] in
            await sleep(IdentityTokens.callbackTimeoutMilliseconds)
            guard !Task.isCancelled else {
                return
            }
            await self.finish(person, id: id, answer: .failure(CancellationError()))
        }
        Task { [provider] in
            let answer: Result<String?, any Error>
            do {
                answer = .success(try await provider(person))
            } catch {
                answer = .failure(error)
            }
            await self.finish(person, id: id, answer: answer)
        }
    }

    private func finish(_ person: String, id: Int, answer: Result<String?, any Error>) async {
        // One that comes after the timeout is dropped: the app may have been asked again.
        guard let request = asked[person], request.id == id, !request.isAnswered else {
            return
        }
        // Stays in `asked` until the answer is settled, so nobody asks again meanwhile.
        asked[person]?.isAnswered = true
        request.timeout?.cancel()
        switch answer {
        case .success(let token):
            await accept(person, token)
        case .failure:
            await fail(person, .providerFailed, "The identityToken callback failed.")
        }
        let waiters = asked.removeValue(forKey: person)?.waiters.values.map { $0 } ?? []
        for waiter in waiters {
            waiter.resume()
        }
    }

    private func accept(_ person: String, _ token: String?) async {
        guard let token, !token.isEmpty else {
            // The app has no token for this person now, such as after they signed out.
            await pause(person)
            return
        }
        guard let claims = IdentityTokens.claims(of: token) else {
            await fail(person, .invalidToken, "The identityToken callback returned no JWT.")
            return
        }
        guard claims.sub == person else {
            await fail(
                person, .wrongPerson,
                "The identityToken callback returned a token signed for another person.")
            return
        }
        let lifetime = (claims.exp - claims.iat) * 1000
        let left = claims.exp * 1000 - clock.now()
        // By the token's own lifetime when this device's clock says it has expired.
        let lasts = left > 0 ? min(left, lifetime) : lifetime
        let now = clock.monotonicNow()
        held[person] = Held(
            token: token,
            refreshAt: now + max(lasts - IdentityTokens.refreshAheadMilliseconds, lasts / 2),
            expiresAt: now + lasts)
        pausedUntil[person] = nil
        if waiting.remove(person) != nil {
            onArrival(person)
        }
    }

    private func fail(_ person: String, _ reason: IdentityTokenFailureReason, _ message: String)
        async
    {
        await pause(person)
        await report(person, reason, message)
    }

    private func pause(_ person: String) async {
        let isCurrent = await currentPerson() == person
        pausedUntil[person] =
            clock.monotonicNow()
            + (isCurrent
                ? IdentityTokens.pauseMilliseconds : IdentityTokens.pauseForOthersMilliseconds)
    }

    private func report(_ person: String, _ reason: IdentityTokenFailureReason, _ message: String)
        async
    {
        guard let onFailure, await currentPerson() == person else {
            return
        }
        onFailure(IdentityTokenFailure(distinctId: person, reason: reason, message: message))
    }

    /// The claims the SDK needs of a token. Only Voidhash checks the signature.
    private static func claims(of token: String) -> Claims? {
        let parts = token.split(separator: ".", omittingEmptySubsequences: false)
        // A value with other characters cannot be sent in a header at all.
        guard parts.count == 3, token.utf8.allSatisfy({ $0 > 0x20 && $0 < 0x7F }) else {
            return nil
        }
        var payload = parts[1]
            .replacingOccurrences(of: "-", with: "+")
            .replacingOccurrences(of: "_", with: "/")
        payload += String(repeating: "=", count: (4 - payload.count % 4) % 4)
        guard let data = Data(base64Encoded: payload),
            let claims = try? JSONDecoder().decode(Claims.self, from: data),
            claims.exp > claims.iat
        else {
            return nil
        }
        return claims
    }
}
