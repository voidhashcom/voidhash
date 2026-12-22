package com.voidhash.sdk.push

import com.voidhash.sdk.cache.CacheManager
import kotlinx.coroutines.CoroutineScope
import kotlinx.coroutines.channels.Channel
import kotlinx.coroutines.flow.Flow
import kotlinx.coroutines.flow.flow
import kotlinx.coroutines.launch
import org.json.JSONArray
import org.json.JSONObject

private const val PUSH_OPENS = "voidhash:push-opens"
private const val REMEMBERED = 50

/**
 * The taps of notifications: each recorded once and given to the app once, however many ways tell
 * the SDK about it, and also after the process ended. An activity can bring its first intent back,
 * and an app may report the same tap itself.
 *
 * @param record records `$push_opened`, asking [claimRecord] before it queues the event.
 */
internal class PushOpens(
    private val cache: CacheManager,
    private val scope: CoroutineScope,
    private val record: (sendId: String) -> Unit,
) {
    private val waiting = ArrayDeque<PushOpened>()
    private val listeners = mutableSetOf<Channel<PushOpened>>()

    /** Taps that came before the storage was read, in order. */
    private val early = ArrayDeque<PushOpened>()

    val opened: Flow<PushOpened> = flow {
        val listener = Channel<PushOpened>(Channel.UNLIMITED)
        synchronized(this@PushOpens) {
            listeners.add(listener)
            while (waiting.isNotEmpty()) listener.trySend(waiting.removeFirst())
        }
        try {
            for (push in listener) emit(push)
        } finally {
            synchronized(this@PushOpens) { listeners.remove(listener) }
            listener.close()
        }
    }

    fun opened(push: PushOpened) {
        if (cache.isWarm && synchronized(this) { early.isEmpty() }) {
            deliver(push)
            return
        }
        synchronized(this) { early.addLast(push) }
        scope.launch {
            cache.awaitWarm()
            while (true) deliver(synchronized(this@PushOpens) { early.removeFirstOrNull() } ?: break)
        }
    }

    private fun deliver(push: PushOpened) {
        // Outside the lock: recording takes the client's own, which may be held while claiming.
        record(push.id)
        synchronized(this) {
            if (!claim("delivered", push.id)) return
            if (listeners.isEmpty()) {
                if (waiting.size >= REMEMBERED) waiting.removeFirst()
                waiting.addLast(push)
            } else {
                listeners.forEach { it.trySend(push) }
            }
        }
    }

    /** Whether the open of [sendId] is still to be recorded; from then on it no longer is. */
    @Synchronized
    fun claimRecord(sendId: String): Boolean = claim("recorded", sendId)

    private fun claim(what: String, sendId: String): Boolean {
        val state = cache.getObject(PUSH_OPENS)?.value ?: JSONObject()
        val ids = state.optJSONArray(what) ?: JSONArray()
        for (index in 0 until ids.length()) if (ids.optString(index) == sendId) return false
        ids.put(sendId)
        while (ids.length() > REMEMBERED) ids.remove(0)
        cache.set(PUSH_OPENS, state.put(what, ids))
        return true
    }
}
