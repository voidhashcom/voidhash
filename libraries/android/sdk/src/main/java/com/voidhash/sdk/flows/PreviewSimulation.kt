package com.voidhash.sdk.flows

import com.voidhash.sdk.FlowCapability
import com.voidhash.sdk.api.FlowPackageReference
import org.json.JSONArray
import org.json.JSONObject
import java.util.Locale

/** The data a tester can edit. No argument, output or identity from the app enters the form. */
internal class PreviewField(val name: String, val type: String, val initial: Any) {
    fun read(text: String): Any? = when (type) {
        "string" -> text
        "number" -> text.trim().toDoubleOrNull()?.takeIf(Double::isFinite)
        "boolean" -> text.trim().lowercase().toBooleanStrictOrNull()
        "list" -> JSONArray(text.split(',').map(String::trim).filter(String::isNotEmpty))
        else -> null
    }

    fun display(value: Any?): String = when (value) {
        is JSONArray -> (0 until value.length()).joinToString(", ") { value.getString(it) }
        null -> ""
        else -> value.toString()
    }
}

private fun JSONArray.fields(): List<PreviewField> = (0 until length()).map { index ->
    val field = getJSONObject(index)
    val type = field.getString("type")
    val initial = field.opt("default") ?: when (type) {
        "number" -> 0
        "boolean" -> false
        "list" -> JSONArray()
        else -> ""
    }
    PreviewField(field.getString("name"), type, initial)
}

internal class PreviewBuild(json: JSONObject) {
    val id = json.getString("id")
    val name = json.getString("name")
    val number = json.getInt("number")
    val reference = requireNotNull(FlowPackageReference.fromJson(json.getJSONObject("flowPackage")))
    val products = json.getJSONArray("products")
    val fields = json.getJSONArray("inputs").fields()
    val replies = json.getJSONArray("actions").let { actions ->
        (0 until actions.length()).associate { i ->
            val action = actions.getJSONObject(i)
            action.getString("name") to action.getJSONArray("reply").fields()
        }
    }
}

/** A flow has exactly these effects in preview. There is deliberately no production FlowHost. */
internal interface PreviewControls {
    fun post(message: String)
    fun choose(title: String, options: List<String>, answer: (Int) -> Unit)
    fun reply(name: String, fields: List<PreviewField>, answer: (JSONObject?) -> Unit)
    fun finished(result: String)
    fun notice(message: String)
}

internal class PreviewSimulation(
    private val build: PreviewBuild,
    private val input: JSONObject,
    private val controls: PreviewControls,
) {
    private val permissions = mutableMapOf("notifications" to "notDetermined", "tracking" to "notDetermined")
    private var subscribed = false

    fun configure(requestId: String? = null) {
        val payload = FlowRuntimeConfig(
            products = emptyList(),
            locale = Locale.getDefault().toLanguageTag(),
            platform = "android",
            defaultSelectedProductId = build.products.optJSONObject(0)?.optString("id"),
            capabilities = FlowCapability.entries.map { it.wireName },
            state = null,
            input = input,
            permissions = permissions,
        ).toJson().put("products", products())
        controls.post(FlowEnvelope.configureMessage(payload, requestId))
    }

    private fun products(): JSONArray {
        if (!subscribed) return build.products
        val products = JSONArray(build.products.toString())
        for (index in 0 until products.length()) products.getJSONObject(index).put("introEligible", false)
        return products
    }

    fun receive(event: FlowInboundEnvelope) {
        val id = event.requestId
        when (event.type) {
            "ready" -> configure(id)
            "close" -> controls.finished("Dismissed")
            "finish" -> controls.finished(event.payload.getString("result"))
            "purchase", "restore" -> store(event)
            "refresh" -> controls.post(FlowEnvelope.statusMessage(StoreStatus.UNAVAILABLE.wire, id))
            "requestPermission" -> {
                val name = event.payload.getString("permission")
                controls.choose("Simulate $name permission", listOf("Allow", "Deny", "Unavailable")) { choice ->
                    val result = listOf("granted", "denied", "unavailable")[choice]
                    permissions[name] = result
                    controls.post(FlowEnvelope.permissionsContext(mapOf(name to result)))
                    controls.post(FlowEnvelope.successResponse("requestPermission", id, JSONObject().put("result", result)))
                }
            }
            "appAction" -> {
                val name = event.payload.getString("name")
                if (id == null) return
                controls.reply(name, build.replies[name].orEmpty()) { values ->
                    controls.post(if (values == null) FlowEnvelope.appActionFailure(id, "Simulated failure")
                        else FlowEnvelope.appActionReply(id, values))
                }
            }
            "openExternal" -> controls.notice("Link simulated. No browser opened.")
            "setAttribute" -> controls.notice("Attribute simulated. No changes saved.")
            // Ignore analytics, state, logs and outputs, which can contain sensitive data.
        }
    }

    private fun store(event: FlowInboundEnvelope) {
        val purchase = event.type == "purchase"
        val id = event.requestId
        val product = if (purchase) event.payload.getString("productId") else null
        controls.post(FlowEnvelope.statusMessage(if (purchase) StoreStatus.BUYING.wire else StoreStatus.RESTORING.wire, id, product))
        controls.choose(
            if (purchase) "Simulate purchase" else "Simulate restore",
            if (purchase) listOf("Purchase succeeds", "User cancels", "Purchase fails")
            else listOf("Restore succeeds", "Nothing to restore", "Restore fails"),
        ) { choice ->
            if (choice != 0) {
                val cancelled = purchase && choice == 1
                val message = when {
                    cancelled -> "Purchase cancelled"
                    choice == 1 -> "No purchases to restore"
                    else -> "Simulated failure"
                }
                val status = when {
                    cancelled -> StoreStatus.CANCELLED
                    purchase -> StoreStatus.FAILURE
                    choice == 1 -> StoreStatus.EMPTY
                    else -> StoreStatus.UNREADABLE
                }
                val reason = if (status == StoreStatus.FAILURE) "SIMULATED_FAILURE" else null
                controls.post(FlowEnvelope.statusMessage(status.wire, id, reason = reason))
                controls.post(FlowEnvelope.errorResponse(event.type, "ACTION_FAILED", message, id))
            } else {
                val end = event.payload.optBoolean("endsFlow", !purchase || build.reference.shouldEndFlowOnPurchase)
                subscribed = true
                if (!end) controls.post(FlowEnvelope.envelope("products", null, JSONObject().put("products", products())))
                controls.post(FlowEnvelope.statusMessage(if (purchase) "purchased" else "restored", id, product))
                controls.post(FlowEnvelope.successResponse(event.type, id, product?.let { JSONObject().put("productId", it) }))
                if (end) controls.finished(if (purchase) "Purchase simulated" else "Restore simulated")
            }
        }
    }
}
