package com.voidhash.sdk.analytics

import com.voidhash.sdk.VoidhashException
import com.voidhash.sdk.api.VoidhashApiClient
import com.voidhash.sdk.cache.CacheManager
import kotlinx.coroutines.CoroutineScope
import kotlinx.coroutines.async
import kotlinx.coroutines.withTimeoutOrNull
import org.json.JSONObject

private const val CONFIG_KEY = "voidhash:measurement-config"

internal class MeasurementConfig(
    private val cache: CacheManager,
    private val api: VoidhashApiClient,
    private val distinctId: () -> String,
    private val scope: CoroutineScope,
) {
    private val refresh by lazy {
        scope.async {
            try {
                cache.set(CONFIG_KEY, api.measurementConfig(distinctId()))
            } catch (_: VoidhashException) {
                // Use the last good configuration offline.
            }
        }
    }

    suspend fun load(): JSONObject {
        cache.awaitWarm()
        val cached = cache.getObject(CONFIG_KEY)?.value
        val fetch = refresh
        if (cached == null) withTimeoutOrNull(2_000) { fetch.await() }
        return cache.getObject(CONFIG_KEY)?.value ?: JSONObject()
    }
}

internal fun JSONObject.stringSet(key: String): Set<String> {
    val array = optJSONArray(key) ?: return emptySet()
    return (0 until array.length()).mapNotNull { array.opt(it) as? String }.toSet()
}
