package com.voidhash.sdk

import com.voidhash.sdk.api.FeatureFlag
import com.voidhash.sdk.cache.fnv1aHex
import org.json.JSONArray
import org.json.JSONObject

/**
 * A variant of a feature flag, for [FeatureFlagOptions.variantDefaults] and
 * [VoidhashClient.overrideFeatureFlag].
 *
 * @property key the variant's key, as in Studio.
 * @property payload the variant's value as [FeatureFlag.payload] holds an evaluated one: text, a
 *   number, a boolean, a [JSONObject], a [JSONArray] or `null`.
 */
data class FeatureFlagVariant(
    val key: String,
    val payload: Any? = null,
)

/** The flag [key] as it reads while it is on with this variant and nothing evaluated it. */
internal fun FeatureFlagVariant.toFlag(flagKey: String): FeatureFlag =
    FeatureFlag(flagKey, enabled = true, variantKey = key, payload = payload)

/** What a flag reads as while it has no evaluated value; `null` without a default. */
internal fun FeatureFlagOptions.defaultFlag(key: String): FeatureFlag? =
    variantDefaults[key]?.toFlag(key) ?: defaults[key]?.let { FeatureFlag(key, it, null) }

/**
 * What [VoidhashClient.setFlagContext] gave for the person [owner], in memory only.
 *
 * [id] names the [traits] without holding them, so an evaluation made with them can be cached and
 * found again; it is empty for no context.
 */
internal class FlagContext private constructor(
    val traits: Map<String, Any?>,
    val id: String,
    private val owner: String?,
) {
    /**
     * The context once [distinctId] is the current person: it stays theirs, and follows a visitor
     * to the user they sign in as. For anyone else there is none.
     */
    fun followedTo(distinctId: String?): FlagContext = when {
        id.isEmpty() || distinctId == owner -> this
        owner != null && isAnonymousDistinctId(owner) &&
            distinctId != null && !isAnonymousDistinctId(distinctId) -> FlagContext(traits, id, distinctId)
        else -> NONE
    }

    companion object {
        val NONE = FlagContext(emptyMap(), "", null)

        /** [traits], or throws `INVALID_ARGUMENT` when Voidhash would refuse them, as a person's attributes. */
        fun checked(traits: Map<String, Any?>): Map<String, Any?> {
            if (traits.isNotEmpty()) {
                PersonOperations(set = traits).mistake()?.let { throw VoidhashException("INVALID_ARGUMENT", it) }
            }
            return traits.toMap()
        }

        /** The context of [traits], which [checked] returned, given for [owner]. */
        fun forPerson(traits: Map<String, Any?>, owner: String): FlagContext {
            if (traits.isEmpty()) return NONE
            val text = JSONArray(
                traits.toSortedMap().map { (name, value) -> JSONArray(listOf(name, value ?: JSONObject.NULL)) },
            ).toString()
            return FlagContext(traits, fnv1aHex(text) + fnv1aHex("context:$text"), owner)
        }
    }
}

/** Overrides are for the people who build and test an app: a release build has a production key. */
internal fun allowsFlagOverrides(isDebugBuild: Boolean, publishableKey: String): Boolean =
    isDebugBuild || publishableKey.startsWith("vh_pk_test_")

/** The flags the app overrides on this device, in memory only. */
internal class FlagOverrides {
    @Volatile
    private var flags: Map<String, FeatureFlag> = emptyMap()

    operator fun contains(key: String): Boolean = key in flags

    /** Makes [key] read as [flag], or as evaluated with `null`. */
    @Synchronized
    fun set(key: String, flag: FeatureFlag?) {
        flags = if (flag == null) flags - key else flags + (key to flag)
    }

    @Synchronized
    fun addAll(other: FlagOverrides) {
        flags = other.flags + flags
    }

    /** [evaluated], the evaluation of [keys] (every flag when empty), with the overrides in it. */
    fun applyTo(evaluated: List<FeatureFlag>, keys: Collection<String> = emptyList()): List<FeatureFlag> {
        val overrides = flags
        if (overrides.isEmpty()) return evaluated
        return evaluated.filterNot { it.key in overrides } +
            overrides.values.filter { keys.isEmpty() || it.key in keys }
    }
}
