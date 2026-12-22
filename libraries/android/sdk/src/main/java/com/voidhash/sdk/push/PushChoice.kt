package com.voidhash.sdk.push

import com.voidhash.sdk.cache.CacheManager
import org.json.JSONObject

private const val PUSH_CHOICE = "voidhash:push-choice"

/**
 * The app's own switch and the system's permission on this device, apart from the token they are
 * registered with: they outlive a removed or replaced token and the end user who set them.
 *
 * @param onChange registers the device again with what changed.
 */
internal class PushChoice(
    private val cache: CacheManager,
    private val onChange: () -> Unit,
) {
    val isEnabled: Boolean @Synchronized get() = read().optBoolean("enabled", true)

    /** Whether the switch is off, as far as the storage was read. */
    val isKnownOff: Boolean get() = cache.isWarm && !isEnabled

    val lastPermission: PushPermission?
        get() {
            if (!cache.isWarm) return null
            val value = synchronized(this) { read().optString("permission") }
            return PushPermission.values().firstOrNull { it.value == value }
        }

    fun enabled(enabled: Boolean) = write("enabled", enabled)

    fun permission(permission: PushPermission) = write("permission", permission.value)

    private fun write(name: String, value: Any) {
        synchronized(this) {
            val state = read()
            if (state.opt(name) == value) return
            cache.set(PUSH_CHOICE, state.put(name, value))
        }
        onChange()
    }

    /** Puts both into the registration [request]. */
    @Synchronized
    fun addTo(request: JSONObject): JSONObject {
        val state = read()
        return request.put("enabled", state.optBoolean("enabled", true)).put("permission", state.opt("permission"))
    }

    private fun read(): JSONObject = cache.getObject(PUSH_CHOICE)?.value ?: JSONObject()
}
