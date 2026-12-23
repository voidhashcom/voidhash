package com.voidhash.sdk.flows

import org.json.JSONObject

/**
 * How long this device may keep showing the preview it has. A new lease comes from polling again
 * without the last delivery's id, which answers with the same delivery signed anew.
 */
internal class PreviewLease(private val trust: FlowDeliveryTrust, private val now: () -> Long) {
    private var expiresAt: Long? = null

    val needsRenewal: Boolean get() = expiresAt?.let { now() >= it - RENEWAL_MS } == true
    val isExpired: Boolean get() = expiresAt?.let { now() >= it } == true

    /** Whether the build may be shown. A refused one leaves the lease already held as it was. */
    fun accept(delivery: JSONObject, request: FlowDeliveryTrust.PreviewRequest): Boolean {
        expiresAt = trust.verifyPreview(delivery, request, now()) ?: return false
        return true
    }

    fun drop() {
        expiresAt = null
    }

    private companion object {
        /** How long before the end a new lease is asked for: time for several polls to fail. */
        const val RENEWAL_MS = 120_000L
    }
}
