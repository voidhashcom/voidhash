package com.voidhash.sdk

import android.content.SharedPreferences
import kotlinx.coroutines.channels.Channel

/** Only the two independent decisions are kept. The TC string never leaves preferences. */
internal data class TcfAnswer(val sharing: Boolean, val personalization: Boolean) {
    companion object {
        const val CACHE_KEY = "voidhash:consent:tcf"

        fun read(values: Map<String, *>): TcfAnswer? {
            val applies = when (val value = values["IABTCF_gdprApplies"]) {
                is Boolean -> value
                is Int -> value == 1
                is Long -> value == 1L
                is String -> value == "1" || value.equals("true", ignoreCase = true)
                else -> false
            }
            if (!applies || (values["IABTCF_TCString"] as? String).isNullOrBlank()) return null
            val bits = values["IABTCF_PurposeConsents"] as? String ?: return null
            if (bits.length < 7 || bits.any { it != '0' && it != '1' }) return null
            return TcfAnswer(bits[0] == '1' && bits[6] == '1', bits[0] == '1' && bits[2] == '1' && bits[3] == '1')
        }
    }
}

/** Opened on the SDK scope after unlock. Android keeps only a weak reference to the listener. */
internal class TcfConsent(private val preferences: () -> SharedPreferences) {
    private val changes = Channel<TcfAnswer?>(Channel.UNLIMITED)
    private val listener = SharedPreferences.OnSharedPreferenceChangeListener { prefs, key ->
        if (key == null || key == "IABTCF_gdprApplies" || key == "IABTCF_PurposeConsents" || key == "IABTCF_TCString") {
            // The edit has loaded preferences already. Snapshot the answer before a
            // subsequent grant can mask a withdrawal still waiting to be processed.
            changes.trySend(TcfAnswer.read(prefs.all))
        }
    }

    fun current(): TcfAnswer? = TcfAnswer.read(preferences().all)

    suspend fun observe(accept: suspend (TcfAnswer?, Boolean) -> Unit) {
        val prefs = preferences()
        prefs.registerOnSharedPreferenceChangeListener(listener)
        try {
            accept(TcfAnswer.read(prefs.all), true)
            for (answer in changes) accept(answer, false)
        } finally {
            prefs.unregisterOnSharedPreferenceChangeListener(listener)
        }
    }
}
