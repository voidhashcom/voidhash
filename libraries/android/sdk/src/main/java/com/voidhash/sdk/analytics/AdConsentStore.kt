package com.voidhash.sdk.analytics

import com.voidhash.sdk.Consent
import com.voidhash.sdk.cache.CacheManager
import org.json.JSONObject

/** Cache key of the person's answers given on this device. */
internal const val AD_CONSENT_CACHE_KEY = "voidhash:consent:ad-choices"

/**
 * What this device knows of one person's answers, about ad platforms and about sharing their
 * purchases for a refund request, by person trait, stored with the distinct id they are for.
 * Voidhash holds the answers themselves, so this only says what was written from here:
 * [Consent.PENDING] when it does not know.
 *
 * A grant stays until it is taken back, also when analytics consent is withdrawn: what Voidhash
 * received still stands, and calling it anything else would hide that sharing is on.
 */
internal class AdConsentStore(private val cacheManager: CacheManager) {
    /** The answer of [distinctId] to [trait]; [Consent.PENDING] before the storage has loaded. */
    fun current(distinctId: String?, trait: String): Consent =
        when (answersOf(distinctId)?.opt(trait)) {
            true -> Consent.GRANTED
            false -> Consent.DENIED
            else -> Consent.PENDING
        }

    /** Remembers [answers], by trait, as those of [distinctId]. Any value but a boolean is no answer. */
    @Synchronized
    fun record(distinctId: String, answers: Map<String, Any?>) {
        if (answers.isEmpty()) return
        val stored = JSONObject().put(DISTINCT_ID, distinctId)
        answersOf(distinctId)?.let { known -> known.keys().forEach { stored.put(it, known.get(it)) } }
        for ((trait, answer) in answers) {
            if (answer is Boolean) stored.put(trait, answer) else stored.remove(trait)
        }
        cacheManager.set(AD_CONSENT_CACHE_KEY, stored)
    }

    /**
     * Follows a change of identity: the answers go along when both ids are the same person, and
     * are forgotten otherwise.
     */
    @Synchronized
    fun follow(previousDistinctId: String, distinctId: String, isSamePerson: Boolean) {
        val known = answersOf(previousDistinctId) ?: return
        cacheManager.delete(AD_CONSENT_CACHE_KEY)
        if (isSamePerson) {
            record(distinctId, known.keys().asSequence().filter { it != DISTINCT_ID }.associateWith(known::get))
        }
    }

    private fun answersOf(distinctId: String?): JSONObject? =
        cacheManager.getObject(AD_CONSENT_CACHE_KEY)?.value
            ?.takeIf { distinctId != null && it.opt(DISTINCT_ID) == distinctId }

    private companion object {
        const val DISTINCT_ID = "distinctId"
    }
}
