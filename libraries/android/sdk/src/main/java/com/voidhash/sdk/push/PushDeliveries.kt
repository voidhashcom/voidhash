package com.voidhash.sdk.push

import android.content.Context
import android.content.SharedPreferences
import com.voidhash.sdk.network.formatIsoTimestamp
import com.voidhash.sdk.network.lazySdkHttpClient
import kotlinx.coroutines.sync.Mutex
import kotlinx.coroutines.sync.withLock
import okhttp3.Call
import okhttp3.MediaType.Companion.toMediaType
import okhttp3.Request
import okhttp3.RequestBody.Companion.toRequestBody
import org.json.JSONArray
import org.json.JSONException
import org.json.JSONObject
import java.io.IOException

/**
 * Tells Voidhash which pushes this device got.
 *
 * It needs no client: Android starts the app's process for a push without the app configuring the
 * SDK, as in a React Native app. The client leaves whom to report to on the device, and takes it away
 * while the end user doesn't agree to analytics. A push is stored first and reported until Voidhash
 * answered, by the next push or once the app is opened.
 *
 * @param account whom to report to; `null` outside a client, which leaves it as it is.
 */
internal class PushDeliveries(
    private val context: Context,
    private val account: Account? = null,
    private val http: Call.Factory = lazySdkHttpClient(),
) {
    class Account(val publishableKey: String, val baseUrl: String)

    // Opened on first use: a client makes one on the thread that starts the app.
    private val store: SharedPreferences by lazy { context.getSharedPreferences(STORE, Context.MODE_PRIVATE) }

    /**
     * Follows the end user's consent to analytics as it is now. Without it nothing is kept, not
     * even what waited.
     */
    fun follow(mayReport: Boolean): Unit = synchronized(LOCK) {
        val account = account ?: return
        if (!mayReport) {
            val kept = listOf(KEY, URL, WAITING, REPORTED).filter(store::contains)
            if (kept.isNotEmpty()) store.edit().apply { kept.forEach(::remove) }.apply()
        } else if (store.getString(KEY, null) != account.publishableKey ||
            store.getString(URL, null) != account.baseUrl
        ) {
            store.edit().putString(KEY, account.publishableKey).putString(URL, account.baseUrl).apply()
        }
    }

    /** Keeps that the push of [deliveryId] arrived at [time], unless it was reported before. */
    fun arrived(deliveryId: String?, time: Long): Unit = synchronized(LOCK) {
        if (deliveryId.isNullOrBlank() || !store.contains(KEY)) return
        val waiting = waiting()
        if (waiting.has(deliveryId) || waiting.length() >= KEPT || deliveryId in reported()) return
        store.edit().putString(WAITING, waiting.put(deliveryId, time).toString()).apply()
    }

    /** Reports what waits. What Voidhash can't be told now waits on. */
    suspend fun report() = SENDING.withLock {
        while (true) {
            val (batch, request) = synchronized(LOCK) {
                val waiting = waiting()
                val batch = waiting.keys().asSequence().take(REPORT_SIZE).toList()
                if (batch.isEmpty()) return
                batch to (request(batch, waiting) ?: return)
            }
            val status = try {
                http.newCall(request).await { it.code }
            } catch (_: IOException) {
                return
            }
            // Refused for good, asking again wouldn't change it.
            if (status !in 200..299 && (status !in 400..499 || status in setOf(408, 425, 429))) return
            synchronized(LOCK) {
                val waiting = waiting()
                batch.forEach(waiting::remove)
                store.edit()
                    .putString(WAITING, waiting.toString())
                    .putString(REPORTED, JSONArray((reported() + batch).takeLast(REMEMBERED)).toString())
                    .apply()
            }
        }
    }

    private fun request(batch: List<String>, waiting: JSONObject): Request? {
        val key = store.getString(KEY, null) ?: return null
        val deliveries = batch.map { id ->
            JSONObject().put("id", id).put("deliveredAt", formatIsoTimestamp(waiting.optLong(id)))
        }
        val body = JSONObject().put("deliveries", JSONArray(deliveries)).toString()
        return try {
            Request.Builder()
                .url(store.getString(URL, "")!!.trimEnd('/') + "/api/v1/sdk/push-notifications/delivered")
                .header("x-publishable-key", key)
                // Whose device it is isn't known here; the report is about the delivery.
                .header("x-distinct-id", batch.first())
                .header("x-platform", "android")
                .post(body.toRequestBody("application/json".toMediaType()))
                .build()
        } catch (_: IllegalArgumentException) {
            null
        }
    }

    private fun waiting(): JSONObject = try {
        JSONObject(store.getString(WAITING, null) ?: "{}")
    } catch (_: JSONException) {
        JSONObject()
    }

    /** The last ones reported: a tap follows a push the receiver reported already. */
    private fun reported(): List<String> = try {
        val ids = JSONArray(store.getString(REPORTED, null) ?: "[]")
        List(ids.length(), ids::optString)
    } catch (_: JSONException) {
        emptyList()
    }

    private companion object {
        const val STORE = "com.voidhash.sdk.push-deliveries"
        const val KEY = "key"
        const val URL = "url"
        const val WAITING = "waiting"
        const val REPORTED = "reported"
        const val REPORT_SIZE = 100
        const val KEPT = 500
        const val REMEMBERED = 50

        // The receiver and the client each make one of these over the same storage.
        val LOCK = Any()
        val SENDING = Mutex()
    }
}
