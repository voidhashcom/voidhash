package com.voidhash.sdk.analytics

import com.voidhash.sdk.AdAttributionConsent
import com.voidhash.sdk.AnalyticsConsent
import com.voidhash.sdk.cache.CacheManager

/** Cache key of the end user's ad attribution consent; absent until the app set one at runtime. */
internal const val AD_ATTRIBUTION_CONSENT_CACHE_KEY = "voidhash:consent:ad-attribution"

/**
 * Owns the ad attribution consent and its persistence.
 *
 * As for [AnalyticsConsentStore], a consent set at runtime is stored and wins over the configured
 * option on every later launch. An app that does neither has not separated the two consents, and
 * its installs are attributed under the [analytics] consent, as before this one existed.
 */
internal class AdAttributionConsentStore(
    private val cacheManager: CacheManager,
    configured: AdAttributionConsent?,
    private val analytics: AnalyticsConsentStore,
) {
    @Volatile
    private var own = configured

    /** Whether the stored value was adopted, or replaced by one set at runtime. */
    @Volatile
    private var settled = false

    /** The consent in effect. */
    val current: AdAttributionConsent
        get() {
            settle()
            return own ?: when (analytics.current) {
                AnalyticsConsent.GRANTED -> AdAttributionConsent.GRANTED
                AnalyticsConsent.DENIED -> AdAttributionConsent.DENIED
                AnalyticsConsent.PENDING -> AdAttributionConsent.PENDING
            }
        }

    val isGranted: Boolean get() = current == AdAttributionConsent.GRANTED

    /** Switches to [next] and stores it. */
    @Synchronized
    fun set(next: AdAttributionConsent) {
        own = next
        // Written before the warm-up, the value is in memory first and the warm-up keeps it.
        settled = true
        cacheManager.set(AD_ATTRIBUTION_CONSENT_CACHE_KEY, next.wireValue)
    }

    private fun settle() {
        if (settled || !cacheManager.isWarm) return
        synchronized(this) {
            if (settled) return
            cacheManager.getString(AD_ATTRIBUTION_CONSENT_CACHE_KEY)
                ?.let { AdAttributionConsent.fromWireValue(it.value) }
                ?.let { own = it }
            settled = true
        }
    }
}
