package com.voidhash.sdk.identity

import com.voidhash.sdk.IdentityTokenFailure
import com.voidhash.sdk.IdentityTokenFailureReason
import com.voidhash.sdk.VoidhashApiException
import com.voidhash.sdk.isAnonymousDistinctId
import com.voidhash.sdk.network.SdkClock
import com.voidhash.sdk.network.SystemSdkClock
import kotlinx.coroutines.CompletableDeferred
import kotlinx.coroutines.CoroutineScope
import kotlinx.coroutines.CoroutineStart
import kotlinx.coroutines.currentCoroutineContext
import kotlinx.coroutines.ensureActive
import kotlinx.coroutines.launch
import kotlinx.coroutines.withTimeoutOrNull
import okio.ByteString.Companion.decodeBase64
import org.json.JSONObject

/** The header a request names its person's identity token in. */
internal const val IDENTITY_TOKEN_HEADER = "x-identity-token"

/** Sent in place of a token by an app that can sign but has no token now. */
internal const val IDENTITY_TOKEN_PENDING = "pending"

/** Codes of a [VoidhashApiException] about the identity token of a request. */
internal const val IDENTITY_TOKEN_REQUIRED = "IDENTITY_TOKEN_REQUIRED"
internal const val IDENTITY_TOKEN_INVALID = "IDENTITY_TOKEN_INVALID"

/** How long one request waits for the app's callback before it goes out without a token. */
internal const val IDENTITY_TOKEN_WAIT_MS = 5_000L

/** The same for a request Voidhash also answers without a token, such as resolving a paywall. */
internal const val IDENTITY_TOKEN_SHORT_WAIT_MS = 2_000L

/** A callback that has not answered by then is asked again. */
private const val CALLBACK_TIMEOUT_MS = 30_000L

/** How long before it expires a token is replaced. */
private const val REFRESH_AHEAD_MS = 60_000L

/** How long the callback is left alone after it gave no usable token. */
internal const val IDENTITY_TOKEN_PAUSE_MS = 10_000L

/** The same for a person who is not signed in now, whose token the app can rarely get. */
private const val PAUSE_FOR_OTHERS_MS = 5 * 60_000L

/** How long requests are held back once Voidhash said it takes none without a token. */
internal const val IDENTITY_TOKEN_REQUIRED_MS = 5 * 60_000L

/**
 * The error [body], an answer of the client or the ingest API with [status], stands for when it is
 * about the request's identity token; `null` when it is about anything else. [canSign] says whether
 * the app has a callback, so that whatever the request carried can still be sent with a token.
 */
internal fun identityTokenRefusal(status: Int, body: String?, canSign: Boolean): VoidhashApiException? {
    if (status != 400 && status != 401 || body.isNullOrBlank()) return null
    val json = runCatching { JSONObject(body) }.getOrNull() ?: return null
    // The ingest API names its errors by `code`, the client API by `_tag`.
    val tag = json.opt("_tag") as? String
    val code = when {
        tag == "Api/SdkIdentityTokenRequiredError" || json.opt("code") == "identity_token_required" ->
            IDENTITY_TOKEN_REQUIRED
        tag == "Api/SdkIdentityTokenInvalidError" || json.opt("code") == "identity_token_invalid" ->
            IDENTITY_TOKEN_INVALID
        else -> return null
    }
    val description = json.opt("message") as? String ?: json.opt("error") as? String
        ?: "Voidhash refused the request's identity token"
    return VoidhashApiException.identityTokenRefusal(
        status, code, description, tag, reason = json.opt("reason") as? String, canSign = canSign,
    )
}

/**
 * The tokens that prove whose requests these are, from the app's `identityToken` callback.
 *
 * They are kept in memory only, by person: work queued for someone who has signed out can still be
 * sent with theirs. The callback runs once at a time per person, on [scope], and never holds up a
 * request for more than [IDENTITY_TOKEN_WAIT_MS].
 *
 * @param currentPerson the distinct id in effect. Only failures for that person are reported: what
 *   someone else left behind is not the app's concern.
 * @param onArrival called with a person whose requests went out without a token, once there is one.
 */
internal class IdentityTokens(
    private val callback: suspend (String) -> String?,
    private val onFailure: ((IdentityTokenFailure) -> Unit)?,
    private val scope: CoroutineScope,
    private val currentPerson: () -> String,
    private val onArrival: (String) -> Unit,
    private val clock: SdkClock = SystemSdkClock,
) {
    /** Times on the monotonic clock, like every other time here. */
    private class Held(val token: String, val refreshAt: Long, val expiresAt: Long)

    private class Asked(val startedAt: Long) {
        val answered = CompletableDeferred<Unit>()
        var isLateReported = false
    }

    private class Claims(val sub: String, val issuedAt: Long, val expiresAt: Long)

    // Everything below is guarded by `lock`.
    private val lock = Any()
    private val held = HashMap<String, Held>()
    private val asked = HashMap<String, Asked>()
    private val pausedUntil = HashMap<String, Long>()
    private val waiting = HashSet<String>()
    private var requiredUntil = Long.MIN_VALUE

    /** Asks the app at the next request for [person], as someone who just signed in. */
    fun resume(person: String) {
        synchronized(lock) { pausedUntil.remove(person) }
    }

    /** Whether something of [person]'s was held back or refused for want of a token. */
    fun isAwaiting(person: String): Boolean = synchronized(lock) { person in waiting }

    /**
     * Sends a request made for [person] through [request], which gets the header's value: `null`
     * for a person who needs none. A token Voidhash refuses is replaced once.
     *
     * While Voidhash takes no request without a token and there is none, the request is not sent
     * and fails as Voidhash would refuse it, unless [isOptional] says that Voidhash answers it
     * anyway. With [ask] unset only a token already held is used.
     */
    suspend fun <T> send(
        person: String,
        isOptional: Boolean = false,
        ask: Boolean = true,
        request: suspend (String?) -> T,
    ): T {
        if (isAnonymousDistinctId(person)) return request(null)
        if (ask) await(person, if (isOptional) IDENTITY_TOKEN_SHORT_WAIT_MS else IDENTITY_TOKEN_WAIT_MS)
        val token = take(person)
        if (token == IDENTITY_TOKEN_PENDING && ask && !isOptional && isRequired()) {
            throw VoidhashApiException.identityTokenRefusal(
                400, IDENTITY_TOKEN_REQUIRED, "Waiting for an identity token from the app",
                tag = "Api/SdkIdentityTokenRequiredError", reason = null, canSign = true,
            )
        }
        val refusal = try {
            return request(token)
        } catch (error: VoidhashApiException) {
            when (error.code) {
                IDENTITY_TOKEN_REQUIRED -> {
                    synchronized(lock) { requiredUntil = clock.elapsed() + IDENTITY_TOKEN_REQUIRED_MS }
                    report(
                        person, IdentityTokenFailureReason.PROVIDER_FAILED,
                        "Voidhash needs an identity token for this person, and the identityToken callback gave none.",
                    )
                    throw error
                }
                IDENTITY_TOKEN_INVALID -> error
                else -> throw error
            }
        }

        synchronized(lock) { if (held[person]?.token == token) held.remove(person) }
        await(person, IDENTITY_TOKEN_WAIT_MS)
        val next = take(person)
        if (next == IDENTITY_TOKEN_PENDING || next == token) return refused(person, refusal)
        return try {
            request(next)
        } catch (error: VoidhashApiException) {
            if (error.code == IDENTITY_TOKEN_INVALID) refused(person, error) else throw error
        }
    }

    /** Voidhash refused [person]'s token again: the callback is left alone for a while. */
    private fun refused(person: String, error: VoidhashApiException): Nothing {
        synchronized(lock) {
            held.remove(person)
            waiting.add(person)
        }
        fail(
            person,
            when (error.identityTokenReason) {
                "expired" -> IdentityTokenFailureReason.EXPIRED
                "wrong_person" -> IdentityTokenFailureReason.WRONG_PERSON
                "invalid_signature", "unknown_key" -> IdentityTokenFailureReason.INVALID_SIGNATURE
                else -> IdentityTokenFailureReason.INVALID_TOKEN
            },
            error.description,
        )
        throw error
    }

    private fun isRequired(): Boolean = synchronized(lock) { clock.elapsed() < requiredUntil }

    /** The token held for [person], or [IDENTITY_TOKEN_PENDING], in which case its arrival is announced. */
    private fun take(person: String): String = synchronized(lock) {
        held[person]?.takeIf { clock.elapsed() < it.expiresAt }?.token ?: IDENTITY_TOKEN_PENDING.also { waiting.add(person) }
    }

    /**
     * Asks the app for a token when [person]'s is missing or about to expire, and waits up to
     * [waitMs] from the start of the call when the one held cannot be used for this request.
     */
    private suspend fun await(person: String, waitMs: Long) {
        val request = synchronized(lock) {
            val now = clock.elapsed()
            val token = held[person]
            if (token != null && now < token.refreshAt || now < (pausedUntil[person] ?: Long.MIN_VALUE)) return
            val running = asked[person] ?: Asked(now).also {
                asked[person] = it
                ask(person, it)
            }
            if (token != null && now < token.expiresAt) return
            running
        }
        // Never negative: the callback may have been running for longer than this request waits.
        val left = (request.startedAt + waitMs - clock.elapsed()).coerceAtLeast(0L)
        if (withTimeoutOrNull(left) { request.answered.await() } != null) return
        val isLate = synchronized(lock) {
            if (request.isLateReported || waitMs < IDENTITY_TOKEN_WAIT_MS) false else true.also { request.isLateReported = it }
        }
        if (isLate) {
            report(
                person, IdentityTokenFailureReason.PROVIDER_FAILED,
                "The identityToken callback took more than ${IDENTITY_TOKEN_WAIT_MS / 1000} seconds. Requests wait for it.",
            )
        }
    }

    private fun ask(person: String, request: Asked) {
        // Atomically started, so that a client shutting down cannot leave the request unanswered.
        scope.launch(start = CoroutineStart.ATOMIC) {
            try {
                currentCoroutineContext().ensureActive()
                val token = try {
                    withTimeoutOrNull(CALLBACK_TIMEOUT_MS) { Result.success(callback(person)) }
                } catch (error: Throwable) {
                    // A cancellation of the app's own is a failure like any other; the client's is not.
                    currentCoroutineContext().ensureActive()
                    null
                }
                if (token == null) {
                    fail(person, IdentityTokenFailureReason.PROVIDER_FAILED, "The identityToken callback failed.")
                } else {
                    accept(person, token.getOrNull())
                }
            } finally {
                synchronized(lock) { asked.remove(person) }
                request.answered.complete(Unit)
            }
        }
    }

    private fun accept(person: String, token: String?) {
        // The app has no token for this person now, such as after they signed out.
        if (token.isNullOrEmpty()) return pause(person)
        val claims = claimsOf(token) ?: return fail(
            person, IdentityTokenFailureReason.INVALID_TOKEN, "The identityToken callback returned no JWT.",
        )
        if (claims.sub != person) {
            return fail(
                person, IdentityTokenFailureReason.WRONG_PERSON,
                "The identityToken callback returned a token signed for another person.",
            )
        }
        val lifetime = claims.expiresAt - claims.issuedAt
        val left = claims.expiresAt - clock.now()
        // By the token's own lifetime when this device's clock says it has expired.
        val lasts = if (left > 0) minOf(left, lifetime) else lifetime
        val wasAwaited = synchronized(lock) {
            val now = clock.elapsed()
            held[person] = Held(token, now + maxOf(lasts - REFRESH_AHEAD_MS, lasts / 2), now + lasts)
            pausedUntil.remove(person)
            waiting.remove(person)
        }
        if (wasAwaited) onArrival(person)
    }

    private fun fail(person: String, reason: IdentityTokenFailureReason, message: String) {
        pause(person)
        report(person, reason, message)
    }

    private fun pause(person: String) {
        val pause = if (person == currentPerson()) IDENTITY_TOKEN_PAUSE_MS else PAUSE_FOR_OTHERS_MS
        synchronized(lock) { pausedUntil[person] = clock.elapsed() + pause }
    }

    private fun report(person: String, reason: IdentityTokenFailureReason, message: String) {
        val listener = onFailure ?: return
        if (person != currentPerson()) return
        // Off the request's coroutine: whatever the app does here must not hold it up or fail it.
        scope.launch { runCatching { listener(IdentityTokenFailure(person, reason, message)) } }
    }

    /** The claims the SDK needs of a token. Only Voidhash checks the signature. */
    private fun claimsOf(token: String): Claims? {
        // Such a value cannot be sent in a header at all.
        if (token.any { it <= ' ' || it > '~' }) return null
        val payload = token.split('.').getOrNull(1)?.decodeBase64()?.utf8() ?: return null
        val json = runCatching { JSONObject(payload) }.getOrNull() ?: return null
        val sub = json.opt("sub") as? String ?: return null
        val issuedAt = (json.opt("iat") as? Number)?.toLong() ?: return null
        val expiresAt = (json.opt("exp") as? Number)?.toLong() ?: return null
        // Seconds no clock reaches would overflow as milliseconds.
        if (expiresAt <= issuedAt || expiresAt > MAX_EPOCH_SECONDS || issuedAt < 0) return null
        return Claims(sub, issuedAt * 1000, expiresAt * 1000)
    }

    private companion object {
        const val MAX_EPOCH_SECONDS = 253_402_300_799L
    }
}
