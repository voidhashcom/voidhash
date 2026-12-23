package com.voidhash.sdk.analytics

import com.voidhash.sdk.VoidhashApiException
import com.voidhash.sdk.VoidhashException
import com.voidhash.sdk.api.VoidhashApiClient
import com.voidhash.sdk.api.optStringOrNull
import com.voidhash.sdk.cache.CacheManager
import com.voidhash.sdk.network.FailureClass
import com.voidhash.sdk.network.SdkClock
import com.voidhash.sdk.network.backoffDelayMs
import com.voidhash.sdk.network.classifyFailure
import com.voidhash.sdk.push.PushChoice
import kotlinx.coroutines.CoroutineScope
import kotlinx.coroutines.Job
import kotlinx.coroutines.ensureActive
import kotlinx.coroutines.launch
import org.json.JSONObject

internal const val PUSH_KEY = "voidhash:push-device"

/**
 * Keep the desired token alongside the last confirmed registration. A registration in flight
 * is itself durable: after an interrupted request, replay it to recover the id for unregister.
 */
internal class PushDevices(
    private val cache: CacheManager,
    private val api: VoidhashApiClient,
    private val distinctId: () -> String,
    private val scope: CoroutineScope,
    private val clock: SdkClock,
    private val persist: suspend () -> Unit,
    private val choice: PushChoice,
    /** The device's language, which the registration's headers tell and which decides a push's. */
    private val locale: String?,
    private val installId: suspend () -> String?,
) {
    private var worker: Job? = null
    private var confirmed = false
    private var linked = false

    // A first registration can beat install ingestion. Link it once the server knows the install.
    @Synchronized
    fun installConfirmed() {
        confirmed = true
        reconcile()
    }

    @Synchronized
    fun forgetInstall() {
        confirmed = false
        linked = false
    }

    @Synchronized
    fun set(token: String?, provider: String?) {
        val state = cache.getObject(PUSH_KEY)?.value ?: JSONObject()
        state.put("token", token).put("provider", provider)
        cache.set(PUSH_KEY, state)
        reconcile()
    }

    @Synchronized
    fun reconcile() {
        if (worker?.isActive == true || cache.getObject(PUSH_KEY) == null) return
        worker = scope.launch {
            var attempts = 0
            while (true) {
                val request = synchronized(this@PushDevices) {
                    ensureActive()
                    val state = cache.getObject(PUSH_KEY)?.value ?: return@launch
                    val next = state.optJSONObject("sending") ?: next(state)
                    if (next == null) {
                        worker = null
                        return@launch
                    }
                    cache.set(PUSH_KEY, state.put("sending", next))
                    next
                }
                persist()
                val owner = request.getString("owner")
                val token = request.optStringOrNull("token")
                // Never persist an attribution id in the push retry queue.
                val canLink = synchronized(this@PushDevices) { confirmed }
                val install = try {
                    if (token != null) installId() else null
                } catch (_: java.io.IOException) {
                    // A temporarily unreadable install must not prevent ordinary push registration.
                    null
                }
                val device = try {
                    if (token == null) {
                        api.unregisterPush(owner, request.getString("device"))
                        null
                    } else {
                        api.registerPush(
                            owner, token, request.getString("provider"), request.optStringOrNull("previous"), install,
                            enabled = request.optBoolean("enabled", true),
                            permission = request.optStringOrNull("permission"),
                        )
                    }
                } catch (error: VoidhashException) {
                    if (token != null && error is VoidhashApiException && error.tag == "Api/PushDeviceValidationError") {
                        synchronized(this@PushDevices) {
                            ensureActive()
                            val state = cache.getObject(PUSH_KEY)?.value ?: return@launch
                            state.remove("sending")
                            if (token == state.optStringOrNull("token")) {
                                state.remove("token")
                                state.remove("provider")
                            }
                            cache.set(PUSH_KEY, state)
                        }
                        continue
                    }
                    // A device registered for someone who signed out cannot wait for their identity token:
                    // whoever is signed in now would get no notifications.
                    val isLeftBehind = error is VoidhashApiException && error.isAwaitingIdentityToken && owner != distinctId()
                    // The same request would be refused again: wait for the next launch or change.
                    if (isLeftBehind || classifyFailure(error) == FailureClass.VERDICT) {
                        synchronized(this@PushDevices) {
                            ensureActive()
                            val state = cache.getObject(PUSH_KEY)?.value ?: return@launch
                            state.remove("sending")
                            cache.set(PUSH_KEY, state)
                            if (request.toString() == next(state)?.toString()) {
                                worker = null
                                return@launch
                            }
                        }
                        continue
                    }
                    clock.sleep(backoffDelayMs(++attempts))
                    continue
                }
                synchronized(this@PushDevices) {
                    ensureActive()
                    val state = cache.getObject(PUSH_KEY)?.value ?: return@launch
                    state.remove("sending")
                    if (canLink && install == null) confirmed = false
                    linked = canLink && confirmed && install != null
                    state.put("registered", device?.let { request.put("device", it) })
                    if (device == null && !state.has("token")) {
                        cache.delete(PUSH_KEY)
                        worker = null
                        return@launch
                    }
                    cache.set(PUSH_KEY, state)
                    attempts = 0
                }
            }
        }
    }

    private fun next(state: JSONObject): JSONObject? {
        val current = state.optJSONObject("registered")
        val owner = distinctId()
        val token = state.optStringOrNull("token")
        val provider = state.optStringOrNull("provider")
        if (token == null) return current?.let {
            JSONObject().put("device", it.getString("device")).put("owner", it.getString("owner"))
        }
        val sameOwner = current?.optString("owner") == owner
        val request = choice.addTo(
            JSONObject().put("owner", owner).put("token", token).put("provider", provider).put("locale", locale)
                .put("previous", if (sameOwner) current?.optString("device") else null),
        )
        if (sameOwner && current?.optString("token") == token && current.optString("provider") == provider &&
            // A registration made before the SDK knew them says neither, as the default does.
            current.optBoolean("enabled", true) == request.getBoolean("enabled") &&
            current.optStringOrNull("permission") == request.optStringOrNull("permission") &&
            current.optStringOrNull("locale") == locale &&
            (!confirmed || linked)) return null
        return request
    }
}
