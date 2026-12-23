package com.voidhash.sdk.billing

import android.app.Activity
import android.app.AlertDialog
import android.app.Application
import android.graphics.Typeface
import android.os.Bundle
import android.view.Gravity
import android.widget.LinearLayout
import android.widget.TextView
import com.voidhash.core.billing.BillingAcknowledgeResult
import com.voidhash.core.billing.BillingBuyItemParams
import com.voidhash.core.billing.BillingProductDetail
import com.voidhash.core.billing.BillingProductQuery
import com.voidhash.core.billing.BillingProductType
import com.voidhash.core.billing.BillingPurchase
import com.voidhash.core.billing.BillingUnfetchedProduct
import com.voidhash.sdk.VoidhashException
import com.voidhash.sdk.beforeStoreSheet
import com.voidhash.sdk.schema.RuntimeDevelopmentConfiguration
import com.voidhash.sdk.schema.RuntimeSchema
import kotlinx.coroutines.CancellationException
import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.delay
import kotlinx.coroutines.suspendCancellableCoroutine
import kotlinx.coroutines.withContext
import java.math.BigDecimal
import java.util.UUID
import kotlin.coroutines.resume

/** Artificial latency so loading states behave like the real store flow. */
private const val DEV_PURCHASE_LATENCY_MS = 600L

/**
 * The mock store behind development mode.
 *
 * Synthesizes products from the schema's computed `providers.development`
 * entries and confirms purchases with an in-app sheet instead of Play Billing,
 * so an integration can be validated end-to-end without store credentials.
 * Only reachable from debug builds — release builds always use the real store.
 *
 * Like the real store's port, a purchase fails with a [VoidhashException] only: whatever
 * presenting the sheet throws is reported as `BILLING_ERROR`.
 *
 * The sheet goes with what it is shown over, as on iOS: a flow on screen leaving it (the app
 * dismissing it, say), or the activity being destroyed, takes the sheet along, and the purchase
 * ends as cancelled by the user. Nothing is bought that the app was told did not happen. The real
 * store's sheet stays until the user answers it; what is bought there reaches the app through its
 * transaction updates.
 */
class DevelopmentBillingEngine(
    private val activityProvider: () -> Activity?,
    private val onWarning: (String) -> Unit = {},
) : BillingEnginePort {
    private val catalog = LinkedHashMap<String, RuntimeDevelopmentConfiguration>()

    /**
     * Runs an action on the main thread once the flow on screen has left it, returning what stops
     * waiting; `null` when no flow is on screen. The SDK sets it to its flows'.
     */
    internal var whenFlowLeaves: (action: () -> Unit) -> (() -> Unit)? = { null }

    /** Replaces the purchasable catalog from a freshly resolved schema. */
    fun updateCatalog(schema: RuntimeSchema) {
        synchronized(catalog) {
            catalog.clear()
            for ((_, definition) in schema.products) {
                val configuration = definition.providers.development ?: continue
                catalog[configuration.productId] = configuration
            }
        }
    }

    override suspend fun initConnection(onPurchase: ((BillingPurchase) -> Unit)?): Boolean = true

    override suspend fun endConnection(): Boolean = true

    override suspend fun queryProducts(type: BillingProductType, productIds: List<String>): BillingProductQuery {
        val configured = productIds.mapNotNull { productId -> synchronized(catalog) { catalog[productId] } }
        return BillingProductQuery(
            products = configured.map { configuration ->
                BillingProductDetail(
                    id = configuration.productId,
                    type = type,
                    title = configuration.productId,
                    name = configuration.productId,
                    description = "Development purchase",
                )
            },
            unfetched = productIds
                .filter { productId -> configured.none { it.productId == productId } }
                .map { BillingUnfetchedProduct(it, BillingUnfetchedProduct.PRODUCT_NOT_FOUND) },
        )
    }

    override suspend fun buyItemByType(params: BillingBuyItemParams): Array<BillingPurchase> {
        val activity = activityProvider()
            ?: throw VoidhashException("PURCHASE_FAILED", "No activity to present the test purchase sheet")
                .apply { nothingBought = true }

        val productId = params.productId
        val confirmed = beforeStoreSheet {
            val configuration = synchronized(catalog) { catalog[productId] }
                ?: throw VoidhashException("PRODUCT_NOT_FOUND", "Product not configured for development: $productId")

            // Views and dialogs are built on the main thread; a flow buys from a worker.
            try {
                withContext(Dispatchers.Main.immediate) { presentConfirmationSheet(activity, productId, configuration) }
            } catch (error: CancellationException) {
                throw error
            } catch (error: VoidhashException) {
                throw error
            } catch (error: Throwable) {
                throw VoidhashException(
                    "BILLING_ERROR",
                    "The test purchase sheet could not be shown (${error.message ?: error.javaClass.simpleName})",
                    error,
                )
            }
        }
        if (!confirmed) {
            throw VoidhashException("USER_CANCELLED", "Development purchase cancelled")
        }

        // Keeps loading states honest, mirroring the React Native mock store.
        delay(DEV_PURCHASE_LATENCY_MS)
        val transactionId = UUID.randomUUID().toString()
        return arrayOf(
            BillingPurchase(
                id = productId,
                ids = arrayOf(productId),
                orderId = transactionId,
                purchaseTime = System.currentTimeMillis().toDouble(),
                originalJson = "{}",
                purchaseToken = "dev:$transactionId",
                signature = "",
                isAutoRenewing = false,
                isAcknowledged = true,
                purchaseState = 1.0,
                packageName = activity.packageName ?: "",
                developerPayload = "",
                obfuscatedAccountId = null,
                obfuscatedProfileId = null,
            ),
        )
    }

    override suspend fun acknowledgePurchase(token: String): BillingAcknowledgeResult =
        BillingAcknowledgeResult(0.0, null, "OK", "")

    override suspend fun consumeProduct(token: String): BillingAcknowledgeResult =
        BillingAcknowledgeResult(0.0, null, "OK", "")

    override suspend fun getAvailableItemsByType(type: BillingProductType, includeSuspended: Boolean): Array<BillingPurchase> =
        emptyArray()

    /**
     * Presents the confirmation sheet above whatever is on screen (including
     * a presented flow) and suspends until the user picks an action, or the flow or activity it
     * covers goes away, which cancels it. Call on the main thread.
     */
    private suspend fun presentConfirmationSheet(
        activity: Activity,
        productId: String,
        configuration: RuntimeDevelopmentConfiguration,
    ): Boolean = suspendCancellableCoroutine { continuation ->
        val price = computedPrice(BigDecimal.valueOf(configuration.price), configuration.currencyCode).formatted
        val priceLabel = when {
            configuration.period == "lifetime" -> price
            configuration.periodCount > 1 -> "$price / ${configuration.periodCount} ${configuration.period}s"
            else -> "$price / ${configuration.period}"
        }

        val content = LinearLayout(activity).apply {
            orientation = LinearLayout.VERTICAL
            val padding = (16 * resources.displayMetrics.density).toInt()
            setPadding(padding, padding, padding, padding)
            gravity = Gravity.CENTER_HORIZONTAL

            val nameLabel = TextView(activity).apply {
                text = productId
                textSize = 18f
                typeface = Typeface.DEFAULT_BOLD
            }
            val priceView = TextView(activity).apply {
                text = priceLabel
                textSize = 16f
            }
            val noteView = TextView(activity).apply {
                text = "Nothing will be charged."
                textSize = 13f
            }
            addView(nameLabel)
            addView(priceView)
            addView(noteView)
        }

        var settled = false
        val dialog = AlertDialog.Builder(activity)
            .setTitle("Test purchase")
            .setView(content)
            .setPositiveButton("Purchase") { _, _ ->
                settled = true
                continuation.resume(true)
            }
            .setNegativeButton("Cancel") { _, _ ->
                settled = true
                continuation.resume(false)
            }
            .setOnCancelListener {
                if (!settled) {
                    settled = true
                    continuation.resume(false)
                }
            }
            .create()

        continuation.invokeOnCancellation {
            dialog.dismiss()
        }
        // Gone with what it covers, unanswered: the purchase is cancelled (`cancel()` reaches the
        // cancel listener).
        val stopFollowingFlow = whenFlowLeaves { dialog.cancel() }
        val lifecycle = object : Application.ActivityLifecycleCallbacks {
            override fun onActivityDestroyed(destroyed: Activity) {
                if (destroyed === activity) dialog.cancel()
            }

            override fun onActivityCreated(activity: Activity, savedInstanceState: Bundle?) {}

            override fun onActivityStarted(activity: Activity) {}

            override fun onActivityResumed(activity: Activity) {}

            override fun onActivityPaused(activity: Activity) {}

            override fun onActivityStopped(activity: Activity) {}

            override fun onActivitySaveInstanceState(activity: Activity, outState: Bundle) {}
        }
        activity.application?.registerActivityLifecycleCallbacks(lifecycle)
        dialog.setOnDismissListener {
            stopFollowingFlow?.invoke()
            activity.application?.unregisterActivityLifecycleCallbacks(lifecycle)
        }
        try {
            dialog.show()
        } catch (error: RuntimeException) {
            stopFollowingFlow?.invoke()
            activity.application?.unregisterActivityLifecycleCallbacks(lifecycle)
            throw error
        }
    }
}
