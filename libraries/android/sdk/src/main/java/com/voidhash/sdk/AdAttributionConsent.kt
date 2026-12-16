package com.voidhash.sdk

/**
 * Whether the end user agreed to Voidhash reading which ad brought this install.
 *
 * Only [GRANTED] reads it: the Google Play install referrer, and the install referrers of Meta's
 * apps when [VoidhashOptions.metaAppId] is set. With [DENIED] and [PENDING] none of them is asked,
 * and nothing read before is sent. The consent is the end user's answer to that one question:
 * [AnalyticsConsent] covers what they do in the app, and [VoidhashClient.setAdDataSharing] covers
 * sharing with ad platforms.
 */
enum class AdAttributionConsent {
    /** The install is attributed. */
    GRANTED,

    /** The end user declined; nothing is read. */
    DENIED,

    /** The end user has not decided yet; nothing is read until they grant consent. */
    PENDING,
    ;

    /** The value stored on the device. */
    internal val wireValue: String get() = name.lowercase()

    internal companion object {
        fun fromWireValue(value: String): AdAttributionConsent? = entries.firstOrNull { it.wireValue == value }
    }
}
