package com.voidhash.sdk

/** One answer of the end user, for [VoidhashClient.setConsent]. */
enum class Consent {
    /** They agreed. */
    GRANTED,

    /** They refused. */
    DENIED,

    /** They gave no answer: nothing is recorded or shared. */
    PENDING,
}

/**
 * The answers [VoidhashClient.setConsent] records. One left out, or `null`, stays as it is.
 *
 * @property analytics usage analytics. Kept on the device, whoever is signed in.
 * @property adAttribution which ad brought this install. Kept on the device; follows [analytics]
 *   until it is answered.
 * @property adDataSharing sharing the person's purchases with ad platforms. Belongs to the person,
 *   and granting it needs [analytics].
 * @property adPersonalization personalized ads. Belongs to the person, and granting it needs
 *   [analytics].
 * @property refundData telling a store about a purchase when the person asks that store for a
 *   refund. Belongs to the person, and does not depend on [analytics]. A refusal is final over the
 *   project's setting; without an answer, that setting decides.
 */
data class ConsentChoices @JvmOverloads constructor(
    val analytics: Consent? = null,
    val adAttribution: Consent? = null,
    val adDataSharing: Consent? = null,
    val adPersonalization: Consent? = null,
    val refundData: Consent? = null,
)

/** Every choice of [ConsentChoices] in effect on this device, as [VoidhashClient.consent] reads it. */
data class ConsentState(
    val analytics: Consent,
    val adAttribution: Consent,
    val adDataSharing: Consent,
    val adPersonalization: Consent,
    val refundData: Consent,
)

/**
 * [VoidhashClient.setConsent] could not record the answers named in [choices], as `CONSENT_NOT_STORED`:
 * sharing with ad platforms was granted without analytics consent. Every other answer was recorded.
 *
 * @property choices the names of the properties of [ConsentChoices] that were not recorded.
 */
class VoidhashConsentException(val choices: List<String>) : VoidhashException(
    "CONSENT_NOT_STORED",
    "These choices need analytics consent and were not recorded: ${choices.joinToString()}",
)
