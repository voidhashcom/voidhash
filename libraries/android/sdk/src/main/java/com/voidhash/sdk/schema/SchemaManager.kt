package com.voidhash.sdk.schema

import com.voidhash.sdk.VoidhashApiException
import com.voidhash.sdk.VoidhashException
import com.voidhash.sdk.api.VoidhashApiClient
import com.voidhash.sdk.cache.CacheManager
import com.voidhash.sdk.diagnostics.DiagnosticEmitter
import com.voidhash.sdk.diagnostics.VoidhashDiagnosticKind
import com.voidhash.sdk.network.CONFIG_BACKOFF_CAP_MS
import com.voidhash.sdk.network.FailureClass
import com.voidhash.sdk.network.MAX_RETRY_AFTER_MS
import com.voidhash.sdk.network.MIN_RETRY_AFTER_MS
import com.voidhash.sdk.network.OutboundGate
import com.voidhash.sdk.network.SdkClock
import com.voidhash.sdk.network.SystemSdkClock
import com.voidhash.sdk.network.backoffDelayMs
import com.voidhash.sdk.network.classifyFailure
import kotlinx.coroutines.CancellationException
import kotlinx.coroutines.CoroutineScope
import kotlinx.coroutines.Job
import kotlinx.coroutines.launch
import org.json.JSONException
import org.json.JSONObject

/**
 * 30 days. Covers long offline gaps (a user reopens the app after a month) while bounding
 * cache staleness. Combined with the background refresh on cache hits this gives a
 * stale-while-revalidate read path.
 */
private const val SCHEMA_CACHE_TTL_MS = 1000L * 60 * 60 * 24 * 30

/** 24 hours — after this a cached schema is still served but scheduled for refresh. */
private const val SCHEMA_CACHE_STALE_TIME_MS = 1000L * 60 * 60 * 24

/** Cache key of the current schema. The app version lives inside the envelope, not in the key. */
const val SCHEMA_CACHE_KEY: String = "schema:current"

/** Raised when no cached schema is available and the server fetch fails. */
class FailedToFetchSchemaException(cause: Throwable) : VoidhashException(
    "FAILED_TO_FETCH_SCHEMA",
    "Failed to fetch schema at init",
    cause,
)

/**
 * Resolves the runtime schema with a stale-while-revalidate cache.
 *
 * The schema is stored under one key with the app version recorded inside the envelope, so
 * a device holds one schema rather than one per release it has ever run. A version change
 * marks the entry stale — a new build may reference products the old schema does not
 * describe — but never unusable, which is what keeps a first offline launch of an update
 * working. Entries written by older SDK releases under the per-version key are adopted on
 * first read.
 *
 * [resolveSchema] never throws for transport: a cold cache with an unreachable server
 * returns `null`. The background refresh then retries **for as long as the SDK is alive**,
 * backing off to a minute between attempts and standing down while the circuit for the API
 * host is open. A device that boots offline and reconnects an hour later still ends up with
 * a schema; giving up after a handful of attempts would leave store operations failing with
 * `CONFIGURATION_MISSING` for the rest of the process.
 *
 * @param awaitForeground suspends while the app is in the background. The retry loop waits on it
 *   before every attempt, so an app left in the background during an outage does not keep
 *   waking the radio for a schema nobody is using.
 */
class SchemaManager(
    private val apiClient: VoidhashApiClient,
    private val cacheManager: CacheManager,
    private val appVersion: String?,
    private val refreshScope: CoroutineScope,
    private val onSchema: (RuntimeSchema) -> Unit = {},
    private val onWarning: (String) -> Unit = {},
    private val clock: SdkClock = SystemSdkClock,
    private val gate: OutboundGate? = null,
    private val diagnostics: DiagnosticEmitter = DiagnosticEmitter(),
    private val awaitForeground: suspend () -> Unit = {},
    /** Receives the server's JSON of every schema [onSchema] receives, for a host that wants it. */
    private val onSchemaJson: (JSONObject) -> Unit = {},
    /** Called after every attempt of the background refresh that brought no schema. */
    private val onUnavailable: () -> Unit = {},
) {
    private data class FetchedSchema(val raw: JSONObject, val value: RuntimeSchema)

    private val refreshLock = Any()
    private var refreshJob: Job? = null

    /** Legacy per-app-version cache key, read once for migration. */
    fun legacyCacheKey(appVersion: String): String = "schema:$appVersion"

    /**
     * Returns the schema, serving any cached copy immediately and revalidating in the
     * background. Returns `null` only when nothing is cached and the server is unreachable;
     * the refresh started here keeps trying.
     * @param localOnly Return immediately on a cache miss and fetch in the background during boot.
     * @param refresh Revalidate a missing or stale schema in the background. Off, only the cache
     *   is read; a boot in a background process leaves the fetch to its first foreground.
     */
    suspend fun resolveSchema(
        distinctId: String,
        localOnly: Boolean = false,
        refresh: Boolean = true,
    ): RuntimeSchema? {
        val cached = readCachedSchema()
        if (cached != null) {
            val schema = RuntimeSchema.fromJson(cached.raw)
            onSchema(schema)
            onSchemaJson(cached.raw)
            if (refresh && (cached.isStale || cached.appVersion != appVersion)) {
                scheduleBackgroundRefresh(distinctId)
            }
            return schema
        }

        if (localOnly) {
            if (refresh) scheduleBackgroundRefresh(distinctId)
            return null
        }

        val fetched = try {
            fetchFromServer(distinctId)
        } catch (error: CancellationException) {
            throw error
        } catch (error: Throwable) {
            // Cold cache and no server: the client still boots, and the background refresh
            // takes over. Analytics and lifecycle observation do not depend on the schema.
            diagnostics.emit(
                VoidhashDiagnosticKind.TRANSPORT,
                code = "SCHEMA_FETCH_FAILED",
                operation = "schema.resolve",
                retryable = true,
                message = "Failed to fetch the Voidhash schema: ${error.message}",
            )
            scheduleBackgroundRefresh(distinctId)
            return null
        }

        writeSchema(fetched)
        onSchema(fetched.value)
        onSchemaJson(fetched.raw)
        return fetched.value
    }

    /**
     * Starts a background refresh, or joins the one already running.
     *
     * Safe to call from every refresh trigger — boot, app foreground, connectivity restored.
     * A refresh already in flight is left alone; a stood-down one is restarted, which is how
     * a device that reconnects picks the schema up again.
     */
    fun scheduleBackgroundRefresh(distinctId: String) {
        synchronized(refreshLock) {
            if (refreshJob?.isActive == true) return
            refreshJob = refreshScope.launch { refreshUntilResolved(distinctId) }
        }
    }

    /** Whether a background refresh is currently running. */
    internal val isRefreshing: Boolean
        get() = synchronized(refreshLock) { refreshJob?.isActive == true }

    /**
     * Whether a schema is cached but due for a refresh: past its stale time, or written for
     * another app version. A long-lived process asks this on foreground and reconnect, which
     * is what makes TTL expiry a refresh trigger. Nothing cached is not stale; the absence of
     * a schema is handled where it is noticed.
     */
    internal fun isCachedSchemaStale(): Boolean {
        val hit = cacheManager.getObject(SCHEMA_CACHE_KEY) ?: return false
        return hit.isStale || hit.value.optString("appVersion").takeIf { it.isNotEmpty() } != appVersion
    }

    /**
     * Fetches until a schema arrives. Only a verdict stops the loop: a transient failure,
     * an authentication pause and an unusable 2xx body all back off and try again, and an
     * open circuit is waited out without spending its probe.
     */
    private suspend fun refreshUntilResolved(distinctId: String) {
        var attempt = 1
        var decodeFailureReported = false
        while (true) {
            awaitForeground()
            var retryAfterMs: Long? = null
            if (gate?.isBlocked(apiClient.circuitKey) != true) {
                try {
                    val fetched = fetchFromServer(distinctId)
                    writeSchema(fetched)
                    onSchema(fetched.value)
                    onSchemaJson(fetched.raw)
                    return
                } catch (error: CancellationException) {
                    throw error
                } catch (error: Throwable) {
                    val cause = (error as? FailedToFetchSchemaException)?.cause ?: error
                    if (classifyFailure(cause) == FailureClass.VERDICT) {
                        onUnavailable()
                        onWarning("Failed to refresh the Voidhash schema: ${error.message}")
                        return
                    }
                    if (!decodeFailureReported && isUndecodable(cause)) {
                        decodeFailureReported = true
                        diagnostics.emit(
                            VoidhashDiagnosticKind.TRANSPORT,
                            code = "SCHEMA_DECODE_FAILED",
                            operation = "schema.refresh",
                            retryable = true,
                            message = "The Voidhash schema response could not be decoded: ${cause.message}",
                        )
                    }
                    if (attempt == 1) {
                        onWarning("Failed to refresh the Voidhash schema: ${error.message}")
                    }
                    retryAfterMs = (cause as? VoidhashApiException)?.retryAfterMs
                }
            }
            onUnavailable()
            clock.sleep(retryDelayMs(attempt, retryAfterMs))
            attempt += 1
        }
    }

    /**
     * The wait before the next attempt: the backoff, or a longer cool-down the server named.
     * Never below a second, so a `Retry-After: 0` cannot turn the loop into a request storm.
     */
    private fun retryDelayMs(attempt: Int, retryAfterMs: Long?): Long = maxOf(
        retryAfterMs?.coerceIn(MIN_RETRY_AFTER_MS, MAX_RETRY_AFTER_MS) ?: 0L,
        backoffDelayMs(attempt, CONFIG_BACKOFF_CAP_MS),
    )

    private fun isUndecodable(error: Throwable): Boolean =
        error is JSONException || (error as? VoidhashApiException)?.code == "MALFORMED_RESPONSE"

    private data class CachedSchema(
        val raw: JSONObject,
        val appVersion: String?,
        val isStale: Boolean,
    )

    private fun readCachedSchema(): CachedSchema? {
        cacheManager.getObject(SCHEMA_CACHE_KEY)?.let { hit ->
            val raw = hit.value.optJSONObject("schema") ?: hit.value
            val version = hit.value.optString("appVersion").takeIf { it.isNotEmpty() }
            if (!decodes(raw, SCHEMA_CACHE_KEY)) return null
            return CachedSchema(raw, version, hit.isStale)
        }

        // Migration: releases before the single-key layout wrote one entry per app version.
        // The legacy prefs migration copies those entries into this namespace first, so this
        // read finds them and rewrites them under `schema:current`.
        val legacyKey = appVersion?.let(::legacyCacheKey) ?: return null
        val legacy = cacheManager.getObject(legacyKey) ?: return null
        cacheManager.delete(legacyKey)
        if (!decodes(legacy.value, legacyKey)) return null
        writeSchema(FetchedSchema(legacy.value, RuntimeSchema.fromJson(legacy.value)))
        return CachedSchema(legacy.value, appVersion, legacy.isStale)
    }

    /**
     * Whether a stored schema still parses. A cache entry is the one input the SDK cannot
     * trust the shape of; one that no longer decodes is a miss with a diagnostic, never a
     * failed boot.
     */
    private fun decodes(raw: JSONObject, key: String): Boolean {
        val failure = runCatching { RuntimeSchema.fromJson(raw) }.exceptionOrNull() ?: return true
        diagnostics.emit(
            VoidhashDiagnosticKind.CACHE,
            code = "CACHE_READ_FAILED",
            operation = "schema.resolve",
            message = "Discarded an undecodable cached schema under $key: ${failure.message}",
        )
        cacheManager.delete(key)
        return false
    }

    private fun writeSchema(fetched: FetchedSchema) {
        cacheManager.set(
            SCHEMA_CACHE_KEY,
            JSONObject()
                .put("appVersion", appVersion ?: JSONObject.NULL)
                .put("schema", fetched.raw),
            ttlMs = SCHEMA_CACHE_TTL_MS,
            staleTimeMs = SCHEMA_CACHE_STALE_TIME_MS,
        )
    }

    private suspend fun fetchFromServer(distinctId: String): FetchedSchema = try {
        val raw = apiClient.getSchema(distinctId)
        FetchedSchema(raw, RuntimeSchema.fromJson(raw))
    } catch (error: CancellationException) {
        throw error
    } catch (error: Throwable) {
        throw FailedToFetchSchemaException(error)
    }
}
