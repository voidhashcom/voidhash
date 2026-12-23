package com.voidhash.sdk

import com.voidhash.sdk.api.optStringOrNull
import com.voidhash.sdk.network.VoidhashCircuitOpenException
import org.json.JSONObject

/** What a person gets a referral reward for. */
enum class ReferralSide {
    /** They invited the friend. */
    INVITER,

    /** They are the friend who joined. */
    FRIEND,
}

enum class ReferralRewardStatus {
    /** Earned, and given at [ReferralReward.availableAt] unless the purchase is refunded. */
    WAITING,
    GRANTED,
    CANCELLED,
}

/**
 * What a person gets for a referral.
 *
 * @property perk the slug of the perk it gives; `null` for credits.
 * @property credits how many credits it gives, by currency code; `null` for a perk.
 * @property availableAt when a waiting reward is given, as an ISO 8601 timestamp; `null` for any
 *   other.
 */
data class ReferralReward(
    val id: String,
    val side: ReferralSide,
    val status: ReferralRewardStatus,
    val perk: String? = null,
    val credits: Map<String, Int>? = null,
    val availableAt: String? = null,
)

/**
 * What the current person shares to invite friends, and what came of it.
 *
 * @property url the invite link to share.
 * @property code the code a friend can type instead, such as `K7M-2RT-9XF`.
 * @property invitedCount how many friends joined and count. Voidhash never says who they are.
 * @property rewards their own rewards in the program, newest first.
 */
data class Referral(
    val url: String,
    val code: String,
    val invitedCount: Int,
    val rewards: List<ReferralReward>,
)

/** What came of a referral code someone entered. */
enum class ReferralCodeAnswer {
    /** They joined with it, now or before. */
    APPLIED,

    /** Nobody has this code, or its program is off. */
    UNKNOWN,

    /** It is their own code, or was made on this device. */
    OWN_CODE,

    /** They, or someone on this device, joined with another invitation before. */
    ALREADY_REFERRED,

    /** They used or bought the app before. */
    NOT_NEW,
}

/** Why [VoidhashClient.getReferral] or [VoidhashClient.applyReferralCode] failed. */
enum class ReferralFailureReason {
    /** The app has no referral program with this key, or it is off. */
    PROGRAM_NOT_FOUND,

    /**
     * The app has no store connected and no web address for links created in the app, so the invite
     * link would lead nowhere.
     */
    NO_DESTINATION,

    /** Your team archived this person's invite link. */
    ARCHIVED,

    /** Too many attempts for now. Try again later. */
    RATE_LIMITED,

    /** Voidhash could not be reached. Try again when the device is back online. */
    OFFLINE,
}

/**
 * [VoidhashClient.getReferral] or [VoidhashClient.applyReferralCode] failed.
 *
 * @property reason what to do about it; `null` when Voidhash could not answer, which another
 *   attempt later may change.
 */
class VoidhashReferralException(
    description: String,
    cause: Throwable? = null,
    val reason: ReferralFailureReason? = null,
) : VoidhashException(if (reason == null) "REFERRAL_FAILED" else "REFERRAL_${reason.name}", description, cause)

/** What a failed request about referrals tells the app. */
internal fun referralFailure(error: VoidhashException): VoidhashException {
    val answer = error as? VoidhashApiException
    val reason = when {
        answer?.tag != null && answer.status == 400 ->
            return VoidhashException("INVALID_ARGUMENT", answer.description, error)
        answer?.tag == "Api/SdkReferralProgramNotFoundError" -> ReferralFailureReason.PROGRAM_NOT_FOUND
        answer?.tag == "Api/SdkLinkDestinationMissingError" -> ReferralFailureReason.NO_DESTINATION
        answer?.tag == "Api/SdkLinkArchivedError" -> ReferralFailureReason.ARCHIVED
        // An open circuit is a limit that answered an attempt before, and whose time is not over.
        answer?.status == 429 || error is VoidhashCircuitOpenException -> ReferralFailureReason.RATE_LIMITED
        error is VoidhashNetworkException -> ReferralFailureReason.OFFLINE
        else -> null
    }
    return VoidhashReferralException(error.description, error, reason)
}

private inline fun <reified T : Enum<T>> named(json: JSONObject, key: String): T? {
    val name = json.optStringOrNull(key)?.uppercase(java.util.Locale.ROOT)
    return enumValues<T>().firstOrNull { it.name == name }
}

internal fun referralOf(json: JSONObject?): Referral? {
    val url = json?.optStringOrNull("url") ?: return null
    val code = json.optStringOrNull("code") ?: return null
    val rewards = json.optJSONArray("rewards") ?: return null
    return Referral(
        url = url,
        code = code,
        invitedCount = json.optInt("invitedCount"),
        rewards = (0 until rewards.length()).mapNotNull { rewards.optJSONObject(it)?.let(::rewardOf) },
    )
}

/** A kind of reward this version does not know yet is left out. */
private fun rewardOf(json: JSONObject): ReferralReward? {
    return ReferralReward(
        id = json.optStringOrNull("id") ?: return null,
        side = named<ReferralSide>(json, "side") ?: return null,
        status = named<ReferralRewardStatus>(json, "status") ?: return null,
        perk = json.optStringOrNull("perk"),
        credits = json.optJSONObject("credits")?.let { credits ->
            credits.keys().asSequence().associateWith(credits::optInt)
        },
        availableAt = json.optStringOrNull("availableAt"),
    )
}

internal fun referralCodeAnswerOf(json: JSONObject?): ReferralCodeAnswer? =
    json?.let { named<ReferralCodeAnswer>(it, "status") }
