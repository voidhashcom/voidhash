import Foundation
@_spi(VoidhashFlows) import VoidhashCore

/// What a person gets for a referral.
public struct ReferralReward: Hashable, Sendable, Identifiable {
    /// What they get it for.
    public enum Side: String, Sendable, Hashable {
        /// They invited the friend.
        case inviter
        /// They are the friend who joined.
        case friend
    }

    public enum Status: String, Sendable, Hashable {
        /// Earned, and given at ``ReferralReward/availableAt`` unless the purchase is refunded.
        case waiting
        case granted
        case cancelled
    }

    public let id: String
    public let side: Side
    public let status: Status
    /// The slug of the perk it gives; `nil` for credits.
    public let perk: String?
    /// How many credits it gives, by currency code; `nil` for a perk.
    public let credits: [String: Int]?
    /// When a waiting reward is given, as an ISO 8601 timestamp; `nil` for any other.
    public let availableAt: String?

    public init(
        id: String, side: Side, status: Status, perk: String? = nil, credits: [String: Int]? = nil,
        availableAt: String? = nil
    ) {
        self.id = id
        self.side = side
        self.status = status
        self.perk = perk
        self.credits = credits
        self.availableAt = availableAt
    }
}

/// What the current person shares to invite friends, and what came of it.
public struct Referral: Hashable, Sendable {
    /// The invite link to share.
    public let url: URL
    /// The code a friend can type instead, such as `K7M-2RT-9XF`.
    public let code: String
    /// How many friends joined and count. Voidhash never says who they are.
    public let invitedCount: Int
    /// Their own rewards in the program, newest first.
    public let rewards: [ReferralReward]

    public init(url: URL, code: String, invitedCount: Int, rewards: [ReferralReward]) {
        self.url = url
        self.code = code
        self.invitedCount = invitedCount
        self.rewards = rewards
    }
}

/// What came of a referral code someone entered.
public enum ReferralCodeAnswer: String, Sendable, Hashable {
    /// They joined with it, now or before.
    case applied
    /// Nobody has this code, or its program is off.
    case unknown
    /// It is their own code, or was made on this device.
    case ownCode = "own_code"
    /// They, or someone on this device, joined with another invitation before.
    case alreadyReferred = "already_referred"
    /// They used or bought the app before.
    case notNew = "not_new"
}

/// ``VoidhashClient/getReferral(program:)`` or ``VoidhashClient/applyReferralCode(_:)`` failed.
///
/// Like the SDK's other errors, the string form is `"CODE: message"`.
public struct VoidhashReferralError: Error, Equatable, Sendable, CustomStringConvertible,
    LocalizedError
{
    /// Why it failed, where the app or its team can do something about it.
    public enum Reason: String, Sendable, Hashable {
        /// The app has no referral program with this key, or it is off.
        case programNotFound
        /// The app has no store connected and no web address for links created in the app, so the
        /// invite link would lead nowhere.
        case noDestination
        /// Your team archived this person's invite link.
        case archived
        /// Too many attempts for now. Try again later.
        case rateLimited
        /// Voidhash could not be reached. Try again when the device is back online.
        case offline
    }

    /// `REFERRAL_PROGRAM_NOT_FOUND`, `REFERRAL_NO_DESTINATION`, `REFERRAL_ARCHIVED`,
    /// `REFERRAL_RATE_LIMITED` or `REFERRAL_OFFLINE` for a ``reason``, `INVALID_ARGUMENT` for an
    /// argument that cannot be a key or code, and `REFERRAL_FAILED` when Voidhash could not
    /// answer, which another attempt later may change.
    public let code: String
    /// Human readable message describing the failure.
    public let message: String
    public let reason: Reason?

    public init(code: String, message: String, reason: Reason? = nil) {
        self.code = code
        self.message = message
        self.reason = reason
    }

    /// What a failed request about referrals tells the app.
    init(_ error: VoidhashApiError) {
        message = error.message
        switch (error.tag, error.statusCode) {
        case (.some, 400):
            (code, reason) = ("INVALID_ARGUMENT", nil)
        case ("Api/SdkReferralProgramNotFoundError", _):
            (code, reason) = ("REFERRAL_PROGRAM_NOT_FOUND", .programNotFound)
        case ("Api/SdkLinkDestinationMissingError", _):
            (code, reason) = ("REFERRAL_NO_DESTINATION", .noDestination)
        case ("Api/SdkLinkArchivedError", _):
            (code, reason) = ("REFERRAL_ARCHIVED", .archived)
        case (_, 429):
            (code, reason) = ("REFERRAL_RATE_LIMITED", .rateLimited)
        // The limit answered an attempt before, and its time is not over.
        case (nil, nil) where error.code == VoidhashApiError.circuitOpenCode:
            (code, reason) = ("REFERRAL_RATE_LIMITED", .rateLimited)
        case (nil, nil) where error.code == "NETWORK_ERROR":
            (code, reason) = ("REFERRAL_OFFLINE", .offline)
        default:
            (code, reason) = ("REFERRAL_FAILED", nil)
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

/// Voidhash's answer to `getReferral`, as it is sent.
private struct ReferralResponse: Decodable {
    struct Reward: Decodable {
        let id: String
        let side: String
        let status: String
        let perk: String?
        let credits: [String: Int]?
        let availableAt: String?
    }
    let url: URL
    let code: String
    let invitedCount: Int
    let rewards: [Reward]
}

private struct ReferralCodeResponse: Decodable {
    let status: String
}

extension VoidhashApiClient {
    func referral(program: String, deviceId: String?, headers: [String: String]) async throws
        -> Referral
    {
        var body: [String: JSONValue] = ["program": .string(program)]
        body["deviceId"] = deviceId.map(JSONValue.string)
        let data = try await deviceRequest("referral", headers: headers, body: body)
        guard let answer = try? JSONDecoder().decode(ReferralResponse.self, from: data) else {
            throw VoidhashApiError.invalidResponse("Missing referral", statusCode: 200)
        }
        return Referral(
            url: answer.url, code: answer.code, invitedCount: answer.invitedCount,
            // A kind of reward this version does not know yet is left out.
            rewards: answer.rewards.compactMap { reward in
                guard let side = ReferralReward.Side(rawValue: reward.side),
                    let status = ReferralReward.Status(rawValue: reward.status)
                else { return nil }
                return ReferralReward(
                    id: reward.id, side: side, status: status, perk: reward.perk,
                    credits: reward.credits, availableAt: reward.availableAt)
            })
    }

    func applyReferralCode(_ code: String, deviceId: String?, headers: [String: String])
        async throws -> ReferralCodeAnswer
    {
        var body: [String: JSONValue] = ["code": .string(code)]
        body["deviceId"] = deviceId.map(JSONValue.string)
        let data = try await deviceRequest("referral/apply", headers: headers, body: body)
        guard let answer = try? JSONDecoder().decode(ReferralCodeResponse.self, from: data),
            let status = ReferralCodeAnswer(rawValue: answer.status)
        else {
            throw VoidhashApiError.invalidResponse("Missing referral answer", statusCode: 200)
        }
        return status
    }
}
