package com.voidhash.sdk.errors

import com.voidhash.sdk.cache.CacheManager
import org.json.JSONArray
import org.json.JSONObject

internal const val CRASH_TIMELINE_CACHE_KEY = "voidhash:analytics:crash-timeline"

private const val MAX_ENTRIES = 20

/** Android forgets crashes long before; whoever left before then is forgotten too. */
private const val MAX_AGE_MS = 30L * 24 * 60 * 60 * 1000

/**
 * Who used the app, in which version and when, kept on the device while crash reports are on.
 *
 * Android tells of a crash at a later launch, when someone else may be signed in and the app
 * updated. A crash is credited to who used the app then, and to nobody when that is not known.
 */
internal class CrashTimeline(private val cache: CacheManager) {
    /** From [since] (epoch millis), a launch or a sign-in, until the next entry. */
    data class Entry(val since: Long, val distinctId: String, val appVersion: String?, val processId: Int)

    /** Who and which version was running from now on. */
    @Synchronized
    fun note(entry: Entry) {
        val entries = read()
        if (entries.lastOrNull()?.copy(since = entry.since) == entry) return
        val kept = entries.filter { entry.since - it.since <= MAX_AGE_MS } + entry
        cache.set(CRASH_TIMELINE_CACHE_KEY, JSONObject().put("entries", JSONArray(kept.takeLast(MAX_ENTRIES).map(::encode))))
    }

    /** Who used the app at [timestamp]; `null` for a time before anyone was noted. */
    @Synchronized
    fun at(timestamp: Long): Entry? = read().lastOrNull { it.since <= timestamp }

    /** Since when it is known who used the app. */
    @Synchronized
    fun startedAt(): Long? = read().firstOrNull()?.since

    @Synchronized
    fun forget() = cache.delete(CRASH_TIMELINE_CACHE_KEY)

    private fun read(): List<Entry> {
        val stored = cache.getObject(CRASH_TIMELINE_CACHE_KEY)?.value?.optJSONArray("entries") ?: return emptyList()
        return List(stored.length()) { stored.optJSONObject(it) }.mapNotNull { entry ->
            entry?.optString("distinctId")?.takeIf { it.isNotEmpty() }?.let { distinctId ->
                Entry(
                    since = entry.optLong("since"),
                    distinctId = distinctId,
                    appVersion = entry.optString("appVersion").takeIf { it.isNotEmpty() },
                    processId = entry.optInt("processId"),
                )
            }
        }
    }

    private fun encode(entry: Entry): JSONObject = JSONObject()
        .put("since", entry.since)
        .put("distinctId", entry.distinctId)
        .put("appVersion", entry.appVersion.orEmpty())
        .put("processId", entry.processId)
}
