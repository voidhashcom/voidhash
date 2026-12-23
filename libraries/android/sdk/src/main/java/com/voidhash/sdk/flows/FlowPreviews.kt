package com.voidhash.sdk.flows

import android.app.Activity
import android.os.Build
import android.os.Handler
import android.os.Looper
import com.voidhash.sdk.FlowException
import com.voidhash.sdk.FlowFailure
import com.voidhash.sdk.api.VoidhashApiClient
import java.util.UUID
import kotlinx.coroutines.CancellationException
import kotlinx.coroutines.CoroutineScope
import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.Job
import kotlinx.coroutines.delay
import kotlinx.coroutines.isActive
import kotlinx.coroutines.launch
import kotlinx.coroutines.withContext
import kotlinx.coroutines.withTimeoutOrNull
import org.json.JSONObject

/** Keeps the gesture, the preview window and its network work within this client's lifetime. */
internal class FlowPreviews(
    private val automatic: Boolean,
    private val scope: CoroutineScope,
    private val renderer: FlowRenderer,
    private val api: () -> VoidhashApiClient,
    private val download: (String) -> ByteArray,
    private val downloadImage: suspend (String, Boolean) -> ByteArray,
    private val trust: FlowDeliveryTrust,
    private val now: () -> Long,
    /** Where a debug build says how previews are checked; `null` in any other. */
    private val debugLog: ((String) -> Unit)?,
) {
    private var gesture: PreviewGesture? = null
    @Volatile private var preview: Preview? = null
    @Volatile private var closed = false

    fun resumed(activity: Activity) {
        if (closed || activity.isFinishing || activity.isDestroyed) return
        preview?.takeIf { it.activity === activity }?.resume()
        if (!automatic || gesture?.belongsTo(activity) == true) return
        gesture?.detach()
        gesture = PreviewGesture(activity, { if (!closed) present(it) })
    }

    fun configuredIn(currentActivity: () -> Activity?) {
        if (automatic) Handler(Looper.getMainLooper()).post {
            if (closed) return@post
            val activity = currentActivity() ?: return@post
            if (activity.hasWindowFocus()) resumed(activity)
        }
    }

    fun paused(activity: Activity) {
        if (gesture?.belongsTo(activity) == true) {
            gesture?.detach()
            gesture = null
        }
        preview?.takeIf { it.activity === activity }?.pause()
    }

    fun destroyed(activity: Activity) {
        paused(activity)
        preview?.takeIf { it.activity === activity }?.close()
    }

    fun present(activity: Activity) {
        if (closed || activity.isFinishing || activity.isDestroyed) {
            throw FlowException(FlowFailure.PRESENTATION_FAILED, "Open previews from a visible activity.")
        }
        if (preview != null) return
        val session = Preview(activity, api())
        preview = session
        debugLog?.invoke(
            if (trust.checksPreviews) {
                "Device preview shows only builds signed for this device."
            } else {
                "Device preview checks a build's contents, not its signature: this SDK version has no " +
                    "signing key for the ${trust.environment} environment."
            },
        )
        session.start()
    }

    fun shutdown() {
        closed = true
        // No Handler (or main-thread work) for a client that never opened the preview.
        if (automatic || preview != null) Handler(Looper.getMainLooper()).post {
            gesture?.detach()
            gesture = null
            preview?.close()
        }
    }

    private inner class Preview(val activity: Activity, val client: VoidhashApiClient) {
        val ui = PreviewWindow(activity, scope, FlowImageStore({ null }, downloadImage), ::close)
        val distinctId = "vh_anon_" + UUID.randomUUID()
        var credentials: JSONObject? = null
        var lastDelivery: String? = null
        val lease = PreviewLease(trust, now)
        var polling: Job? = null
        var ended = false

        fun start() {
            ui.waiting()
            resume()
        }

        fun pause() {
            polling?.cancel()
            polling = null
        }

        fun resume() {
            if (polling != null || ended) return
            polling = scope.launch(Dispatchers.Main.immediate) {
                try {
                    val session = credentials ?: run {
                        val model = Build.MODEL?.take(80)?.ifBlank { "Android" } ?: "Android"
                        val answer = client.preview(distinctId, JSONObject().put("device", model))
                        val code = answer.getString("code")
                        val token = answer.getString("token")
                        require(code.matches(Regex("[0-9]{6}")) && token.isNotBlank())
                        ui.waiting(code)
                        JSONObject().put("code", code).put("token", token).also { credentials = it }
                    }
                    var failures = 0
                    while (isActive) {
                        val nonce = UUID.randomUUID().toString()
                        val update = try {
                            // Without the id the server delivers the same build again, with a new lease.
                            val known = lastDelivery.takeUnless { lease.needsRenewal }
                            client.preview(distinctId, JSONObject(session.toString()).put("lastDeliveryId", known), nonce)
                        } catch (cancelled: CancellationException) {
                            throw cancelled
                        } catch (error: Exception) {
                            endExpiredPreview()
                            if (++failures >= 4) throw error
                            delay(1_000L shl failures)
                            continue
                        }
                        failures = 0
                        when (update.getString("state")) {
                            "ended" -> {
                                credentials = null
                                end("Preview ended", "Start a new session to pair this device again.")
                                return@launch
                            }
                            "withdrawn" -> {
                                lease.drop()
                                ui.withdrawn()
                            }
                            "paired" -> update.optJSONObject("delivery")?.let { json ->
                                val build = PreviewBuild(json)
                                val allowed = lease.accept(
                                    json,
                                    FlowDeliveryTrust.PreviewRequest(
                                        session.getString("code"), session.getString("token"), distinctId, nonce,
                                    ),
                                )
                                if (build.id != lastDelivery) {
                                    if (allowed) show(build) else refuse()
                                    lastDelivery = build.id
                                }
                            }
                            "waiting" -> Unit
                            else -> error("Unknown preview state")
                        }
                        endExpiredPreview()
                        delay(if (lastDelivery == null) 1_000L else 2_000L)
                    }
                } catch (cancelled: CancellationException) {
                    throw cancelled
                } catch (_: Exception) {
                    end("Couldn’t connect", "Check your network and the app’s publishable key, then try again.")
                }
            }
        }

        private fun refuse() {
            lease.drop()
            ui.refused()
        }

        private fun endExpiredPreview() {
            if (lease.isExpired) refuse()
        }

        private suspend fun show(build: PreviewBuild) {
            ui.loading(build)
            val reference = build.reference
            try {
                val bytes = withContext(Dispatchers.IO) {
                    require(renderer.supports(reference))
                    val bytes = download(reference.url)
                    require(FlowPackageStore.sha256Hex(bytes) == reference.sha256)
                    renderer.prepare(activity, reference)
                    bytes
                }
                if (lease.isExpired) refuse() else ui.show(build, bytes, renderer)
            } catch (cancelled: CancellationException) {
                throw cancelled
            } catch (_: Exception) {
                ui.unavailable()
            }
        }

        private fun end(title: String, message: String) {
            ended = true
            ui.ended(title, message) {
                close()
                present(activity)
            }
        }

        fun close() {
            if (preview !== this) return
            preview = null
            pause()
            ui.dismiss()
            val session = credentials ?: return
            credentials = null
            // Best effort when closing offline. Redis also expires every session independently.
            scope.launch {
                withTimeoutOrNull(3_000) {
                    try {
                        client.preview(distinctId, session.put("end", true))
                    } catch (cancelled: CancellationException) {
                        throw cancelled
                    } catch (_: Exception) {
                        // The preview has already left the screen.
                    }
                }
            }
        }
    }
}
