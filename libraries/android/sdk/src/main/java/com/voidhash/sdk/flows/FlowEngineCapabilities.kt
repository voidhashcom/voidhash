package com.voidhash.sdk.flows

import com.voidhash.sdk.cache.fnv1aHex

/**
 * What the paywall engine an app links can run.
 *
 * The SDK sends it when it resolves a paywall, so the backend serves only flows the engine can
 * show; a flow that needs more is answered as a location with nothing showing. An app without
 * the engine sends nothing and is served only flows the first engine release could show.
 *
 * @property packageAbiVersion The newest flow package format version the engine reads.
 * @property guestAbiVersion The newest code component ABI version the engine runs; it runs every
 *   older one.
 * @property nativeComponents The native components the engine provides, as `id@version`.
 * @property runtimeBridgeVersion The newest runtime bridge the engine hosts when it runs the flow
 *   runtime as a downloaded module, else `null`. Such an engine reads no package format itself,
 *   so the backend serves it any release a runtime module is offered for.
 * @property family The flow family the engine runs, such as `flow:1`; `null` for an engine that
 *   reports none.
 * @property packageFlags The package flags the engine reads; `null` for an engine that reports none.
 * @property drawList The drawing list version the engine paints: 3 with weighted text, 2 for basic
 *   drawing, 0 without drawing; `null` for an engine that reports none.
 * @property features The optional runtime features the engine provides, in the order it reports them.
 */
data class FlowEngineCapabilities(
    val packageAbiVersion: Int,
    val guestAbiVersion: Int,
    val nativeComponents: List<String>,
    val runtimeBridgeVersion: Int? = null,
    val family: String? = null,
    val packageFlags: Int? = null,
    val drawList: Int? = null,
    val features: List<String> = emptyList(),
) {
    /** The `resolve-paywall` headers that report the engine. */
    fun headers(): Map<String, String> = buildMap {
        put(PACKAGE_ABI_HEADER, packageAbiVersion.toString())
        put(GUEST_ABI_HEADER, guestAbiVersion.toString())
        put(NATIVE_COMPONENTS_HEADER, nativeComponents.joinToString(","))
        runtimeBridgeVersion?.let { put(RUNTIME_BRIDGE_HEADER, it.toString()) }
        family?.let { put(FAMILY_HEADER, it) }
        packageFlags?.let { put(PACKAGE_FLAGS_HEADER, it.toString()) }
        drawList?.let { put(DRAW_LIST_HEADER, it.toString()) }
        if (features.isNotEmpty()) put(FEATURES_HEADER, features.joinToString(","))
    }

    /**
     * Whether the engine reports exactly what a signed flow is delivered for: the linked flow
     * runtime (no downloaded module), family `flow:1`, package format 19 with flags 1, code
     * components of ABI 5 or none, a known drawing list, and a well-formed feature list that
     * includes `closed-logic` and only features whose prerequisites it also reports.
     *
     * An engine that reports anything else is never shown a signed flow, and is never shown an
     * unsigned flow of format 19 either.
     */
    val runsSignedFlows: Boolean
        get() {
            val drawList = drawList
            if (runtimeBridgeVersion != null || family != DELIVERED_FAMILY ||
                packageAbiVersion != DELIVERED_PACKAGE_ABI || packageFlags != DELIVERED_PACKAGE_FLAGS ||
                (guestAbiVersion != 0 && guestAbiVersion != 5) || drawList == null || drawList !in DRAW_LISTS ||
                features.toSet().size != features.size || !features.all(KNOWN_FEATURES::contains) ||
                "closed-logic" !in features || nativeComponents.toSet().size != nativeComponents.size ||
                nativeComponents.size > 256 ||
                !nativeComponents.all { it.isNotEmpty() && ',' !in it && '@' in it }
            ) return false
            if (("as-ports-1" in features || "as-buffer-1" in features) && guestAbiVersion != 5) return false
            if ("as-draw-1" in features && (guestAbiVersion != 5 || drawList < 2)) return false
            if ("as-draw-2" in features && ("as-draw-1" !in features || drawList != 3)) return false
            return true
        }

    /**
     * Identifies these capabilities in the key of a cached `resolve-paywall` answer.
     *
     * The backend answers by what the engine can run, so an answer cached for one engine must
     * not serve another: after an app update brings a newer engine, a "nothing showing" cached
     * for the old one would otherwise hide a paywall the new one can show. Native components are
     * sorted, so their order does not matter.
     */
    val cacheKey: String
        get() {
            val natives = nativeComponents.sorted().joinToString(",")
            // An engine running modules is served by other rules, so its answers are its own; the
            // key of an engine running the linked runtime is unchanged.
            val runtime = runtimeBridgeVersion?.let { "|r$it" } ?: ""
            // An engine that reports the delivered family is answered with signed flows bound to
            // the exact report, so every reported field and the feature order are part of its
            // key. The key of an engine that reports no family is unchanged.
            val delivery = family?.let {
                "|f$it|p${packageFlags ?: ""}|d${drawList ?: ""}|" + features.joinToString(",")
            } ?: ""
            return "e" + fnv1aHex("$packageAbiVersion|$guestAbiVersion|$natives$runtime$delivery")
        }

    companion object {
        const val PACKAGE_ABI_HEADER = "x-ui-package-abi"
        const val GUEST_ABI_HEADER = "x-ui-guest-abi"
        const val NATIVE_COMPONENTS_HEADER = "x-ui-native-components"
        const val RUNTIME_BRIDGE_HEADER = "x-ui-runtime-bridge"
        const val FAMILY_HEADER = "x-ui-family"
        const val PACKAGE_FLAGS_HEADER = "x-ui-package-flags"
        const val DRAW_LIST_HEADER = "x-ui-draw-list"
        const val FEATURES_HEADER = "x-ui-features"

        /** The only flow family, package format and package flags a signed flow is delivered in. */
        internal const val DELIVERED_FAMILY = "flow:1"
        internal const val DELIVERED_PACKAGE_ABI = 19
        internal const val DELIVERED_PACKAGE_FLAGS = 1
        private val DRAW_LISTS = setOf(0, 2, 3)

        /** Every feature an engine may declare, in the order the header lists them. */
        private val KNOWN_FEATURES = setOf(
            "as-buffer-1", "as-draw-1", "as-draw-2", "as-ports-1", "closed-accessibility-1",
            "closed-accessibility-2", "closed-logic", "feedback-1", "keyed-paging-1", "store-results",
        )
    }
}
