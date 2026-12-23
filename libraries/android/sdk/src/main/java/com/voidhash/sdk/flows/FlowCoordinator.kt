package com.voidhash.sdk.flows

import android.app.Activity
import android.app.Application
import android.os.Bundle
import androidx.annotation.RestrictTo
import com.voidhash.sdk.FlowActionHandler
import com.voidhash.sdk.FlowCapability
import com.voidhash.sdk.FlowException
import com.voidhash.sdk.FlowFailure
import com.voidhash.sdk.FlowPermissionResult
import com.voidhash.sdk.FlowPermissionStatus
import com.voidhash.sdk.FlowResult
import com.voidhash.sdk.PersonRefresh
import com.voidhash.sdk.RestoreOutcome
import com.voidhash.sdk.VoidhashException
import com.voidhash.sdk.api.FlowPackageReference
import com.voidhash.sdk.api.PaywallAnswer
import com.voidhash.sdk.api.PurchaseFlowContext
import com.voidhash.sdk.api.ResolvedFlow
import com.voidhash.sdk.billing.VoidhashProduct
import com.voidhash.sdk.billing.VoidhashPurchaseResult
import com.voidhash.sdk.VoidhashPurchaseException
import java.io.Closeable
import java.io.File
import java.util.UUID
import com.voidhash.sdk.network.FLOW_PRESENTATION_DEADLINE_MS
import kotlinx.coroutines.CancellationException
import kotlinx.coroutines.CompletableDeferred
import kotlinx.coroutines.CoroutineDispatcher
import kotlinx.coroutines.CoroutineScope
import kotlinx.coroutines.CoroutineStart
import kotlinx.coroutines.Deferred
import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.Job
import kotlinx.coroutines.NonCancellable
import kotlinx.coroutines.SupervisorJob
import kotlinx.coroutines.async
import kotlinx.coroutines.cancel
import kotlinx.coroutines.coroutineScope
import kotlinx.coroutines.delay
import kotlinx.coroutines.flow.MutableStateFlow
import kotlinx.coroutines.flow.first
import kotlinx.coroutines.currentCoroutineContext
import kotlinx.coroutines.ensureActive
import kotlinx.coroutines.launch
import kotlinx.coroutines.selects.select
import kotlinx.coroutines.withContext
import kotlinx.coroutines.withTimeoutOrNull
import org.json.JSONArray
import org.json.JSONObject
import java.util.Collections
import java.util.concurrent.ConcurrentHashMap
import java.util.concurrent.CopyOnWriteArrayList
import java.util.concurrent.atomic.AtomicBoolean
import java.util.concurrent.atomic.AtomicReference
import kotlin.coroutines.EmptyCoroutineContext

/**
 * What a presented flow reaches outside itself, which
 * [VoidhashClient][com.voidhash.sdk.VoidhashClient] implements. Methods may be called on any thread.
 */
internal interface FlowHost {
    /** Whether the app has called `initialize()`; until then [products] knows of none. */
    val initialized: Boolean

    /**
     * The store products a flow can offer. Waits while it is not known yet which products the
     * project has, and throws when that could not be fetched; [FlowCoordinator.productsKnown] is
     * called once it is.
     */
    suspend fun products(): List<VoidhashProduct>

    /** Whoever buys and restores now, or `null` while nobody can. */
    fun owner(): String?
    suspend fun checkout(product: VoidhashProduct, offerId: String?, flowContext: PurchaseFlowContext?): VoidhashPurchaseResult

    /**
     * Restores the user's purchases and returns what the restore did: how many purchases Voidhash
     * accepted from it, and the person reads after it. Throws when the restore fails or does not
     * run, as for a disabled client.
     */
    suspend fun restorePurchases(): RestoreOutcome

    /**
     * Captures an analytics event: one the flow tracked, or one the coordinator reports about a
     * presentation (`$paywall_viewed`, `$paywall_load_failed`, `$paywall_load_cancelled`,
     * `$paywall_completed` and `$paywall_dismissed`).
     */
    fun capture(name: String, properties: Map<String, Any?>)

    /** Records the flow screen the user arrived at. */
    fun screen(name: String, properties: Map<String, Any?>)

    /** Sets one attribute of the current person; [value] is a string, number, boolean or `null`. */
    suspend fun setAttribute(name: String, value: Any?)

    /**
     * The status of [permission] (`notifications`, `tracking`) above [activity], without asking:
     * the app's handler of it, else the SDK's.
     */
    suspend fun permissionStatus(activity: Activity, permission: String): FlowPermissionStatus

    /** Asks the user for [permission] above [activity]: the app's handler of it, else the SDK's. */
    suspend fun requestPermission(activity: Activity, permission: String): FlowPermissionResult

    /**
     * Opens [url] outside the app; [written] when the address is one the signed flow holds, rather
     * than one it worked out while it ran.
     */
    fun openUrl(url: String, written: Boolean)

    /** Whose answers are saved now: the distinct id in effect. */
    fun person(): String

    /** The answers [person] gave the flow [key] names, or `null` when none are saved. */
    fun loadState(person: String, key: String): JSONObject?

    /** Saves the answers [person] gave the flow [key] names; nothing once someone else is in effect. */
    fun saveState(person: String, key: String, variables: JSONObject)

    /** Forgets the answers [person] gave the flow [key] names. */
    fun clearState(person: String, key: String)
}

/**
 * How long a flow waits for the activity that replaces one destroyed for a configuration change.
 * Android creates and starts it right after the destroy; a flow that still waits by then has no
 * activity to come back to.
 */
private const val RECREATION_WAIT_MS = 5_000L

/**
 * Longest a purchase or restore in a flow that goes on waits for the store's products read again
 * before the flow hears the result; products that take longer reach the flow after it.
 */
internal const val PRODUCT_REFRESH_WAIT_MS = 2_000L

/**
 * Longest a flow that is ready to be drawn waits for the store's first answer about its products;
 * one that takes longer reaches the flow on screen.
 */
internal const val PRODUCT_LOOKUP_WAIT_MS = 1_000L

private val storeCheckout = AtomicBoolean()

/** The state of a presentation's loading state once it ended. */
private val LOADING_ENDED = Any()

/** A resolver may authorize an alternative for one request. Disabled by default. */
internal class AuthorizedFlowAlternative(
    val preferredBytes: ByteArray,
    val admit: (ByteArray) -> Boolean,
    val answer: PaywallAnswer,
    val display: FlowDisplay,
)

/**
 * What one admitted showing may do. [allowed] says whether its package has not been withdrawn
 * since: a newer answer, the end of this one's time and a change of identity decide what the next
 * presentation shows, never what an open flow may do.
 *
 * [journalScope] is the choice journal scope of a signed assignment, which a checkout started from
 * the flow records; `null` for an unsigned one, which a flow of the closed family is never shown with.
 * [previous] is the flow this device showed here before, for while this one's package cannot be
 * downloaded; `null` when there is none it may still show.
 */
internal class FlowDisplay(
    val allowed: () -> Boolean = { true },
    val confirm: () -> Unit = {},
    val quarantine: () -> Unit = {},
    val journalScope: String? = null,
    val previous: suspend () -> FlowOffer? = { null },
)

/** An answer and what a presentation may do with it. */
internal class FlowOffer(val answer: PaywallAnswer, val display: FlowDisplay)

/**
 * For the SDK's own flow renderer only: what the SDK gives the renderer of a presentation besides
 * [FlowRendererHost], which the host it passes implements.
 */
@RestrictTo(RestrictTo.Scope.LIBRARY_GROUP)
interface FlowPresentationGrant {
    /**
     * The attempt journal scope of the flow's verified delivery, a JSON array of five non-blank
     * strings; `null` for a flow delivered without one.
     */
    val journalScope: String?

    /**
     * What the flow may send to, approved before it loads: every link, event and attribute it
     * declares (the kind tokens), then the app actions passed with it by name.
     */
    val endpoints: List<String>

    /**
     * Where the flow's attempt journal lives: `null` for the app's private journal directory, a
     * temporary directory for a Studio preview.
     */
    val journalDirectory: File?
        get() = null

    /**
     * The flow's `purchase` or `restore` with [requestId] followed a fresh press of the end
     * user's on the flow. Called before the renderer hands over the message.
     */
    fun pressed(requestId: String)

    /**
     * Whether the configured flow, which the end user has yet to see, is on the display while
     * something else has the focus, such as the notification shade. It is no longer once its window
     * is hidden, as when the end user leaves the app.
     */
    fun displayedBehind(displayed: Boolean) {}

    /**
     * Offers [runtime], what runs the flow, as its view goes away. Whether the flow is shown again
     * above the activity Android creates in place of the destroyed one: the SDK then keeps
     * [runtime] until [takeRetained], and closes it if the flow ends first.
     */
    fun retain(runtime: Closeable): Boolean = false

    /** What the view before this one left to go on with; `null` when the flow starts. */
    fun takeRetained(): Closeable? = null
}

/**
 * Presents flows through a [FlowRenderer] and handles every message they send.
 *
 * One flow is on screen at a time: presenting another closes the current one. A `purchase` or
 * `restore` calls [FlowHost] exactly once while no other one is running (a second one is
 * answered `ACTION_BUSY`), reports its progress to the flow as `status` messages and a
 * `response`, and ends the flow on success; a failed or cancelled purchase leaves the flow on
 * screen so the user can try again, and so does a restore that found no active entitlement,
 * answered as `empty` after the last authoritative read. What the store's purchase returns settles
 * it, whatever is read afterwards. Prices are looked up while the package loads.
 * Actions needing a [FlowCapability] the app did not grant are
 * refused with a warning. The answers a flow reports are saved per person and flow and
 * restored when it is presented again, until the flow finishes or a purchase from it succeeds.
 *
 * An `appAction` runs the handler the app passed for it and is answered with its reply. A call
 * without a handler, and a handler that throws, are answered as failed, so the flow never waits
 * on the app; handlers still running when the flow ends are cancelled.
 *
 * A renderer that creates the flow's runtime anew while the flow is on screen reports `ready`
 * again: the flow then starts on its first screen with the answers given by then.
 *
 * Each presentation reports to analytics through [FlowHost.capture] ([FlowPresentationReport]):
 * its first event (viewed, or failed or cancelled before the view) and, once viewed, how it
 * ended. A preload reports nothing. The flow's own `track` and `$screen` events carry the ids of
 * the flow; a flow tracking one of the SDK's own event names is not passed on.
 *
 * An activity recreated for a configuration change — a rotation, a switch to dark mode, another
 * font size or locale, a resized window — takes the renderer's window with it. That is not the
 * user leaving: the same presentation is shown again above the recreated activity, and the
 * runtime, which the coordinator holds meanwhile ([FlowPresentationGrant.retain]), goes on where
 * it was. A purchase in flight still ends it. A renderer that lets go of the runtime starts anew,
 * as above. An activity destroyed for any other reason closes the flow, and so does a recreated
 * activity that never starts: one that is destroyed first, or does not come within
 * [RECREATION_WAIT_MS]. Shown again, it is still the same presentation: viewed and ended once, its load time measured from the first call.
 *
 * @param loadPackage the verified bytes of a flow package, never one of the withdrawn packages it
 *   is passed, or why they cannot be had.
 * @param scope runs message handling; the coordinator never blocks the main thread.
 * @param mainDispatcher the main thread, where every renderer call runs.
 * @param onWarning receives anomalies the coordinator recovers from.
 */
internal class FlowCoordinator(
    private val host: FlowHost,
    private val liveFeedback: Boolean = false,
    private val renderer: FlowRenderer,
    private val loadPackage: suspend (
        location: String,
        reference: FlowPackageReference,
        withdrawn: List<String>,
    ) -> FlowPackageLoad,
    private val capabilities: Set<FlowCapability>,
    private val locale: String?,
    private val scope: CoroutineScope,
    private val mainDispatcher: CoroutineDispatcher = Dispatchers.Main.immediate,
    private val onWarning: (String) -> Unit = {},
    /**
     * Told of an app action a flow called that the app passed no handler for. The SDK logs it in
     * a debug build of the app, whether or not it logs warnings.
     */
    private val onMissingActionHandler: (String) -> Unit = onWarning,
    /**
     * Told, on the main thread, of the activity a flow is shown above once the one it was
     * presented from was recreated: what the host launches for the flow, such as the store's
     * purchase sheet, has to start from there.
     */
    private val onActivityChanged: (Activity) -> Unit = {},
    /** Held while a flow's purchase is with the store: one at a time in the process. */
    private val checkout: AtomicBoolean = storeCheckout,
    /**
     * Loads an image a flow shows, by its URL and the SHA-256 its build pinned it to (`null` for
     * one it did not), throwing when it cannot be had or is not the pinned image: the SDK's own
     * reads the images it keeps on the device before the network. `null` leaves images to the
     * renderer.
     */
    private val loadImage: (suspend (url: String, sha256: String?) -> ByteArray)? = null,
    /**
     * Forgets an image [loadImage] handed out that the renderer could not use, so it is not
     * handed out again from where it is kept.
     */
    private val discardImage: suspend (url: String) -> Unit = {},
    /** Monotonic milliseconds, which a presentation's load time is measured in. */
    private val elapsedMs: () -> Long = { System.nanoTime() / 1_000_000 },
) {
    private val active = AtomicReference<PresentedFlow?>(null)

    /** The flows that ended and are still being taken off the screen, when they report their last answers. */
    private val parting: MutableSet<PresentedFlow> = Collections.newSetFromMap(ConcurrentHashMap())

    /**
     * The images reported refused, as `<package sha256>\n<url>`: each is reported once per
     * package while the process lives, however often a flow asks for it again.
     */
    private val refusedImages: MutableSet<String> = Collections.newSetFromMap(ConcurrentHashMap())

    /** Whether a flow is on screen or being presented. */
    val isPresenting: Boolean get() = active.get() != null

    /**
     * Downloads the flow package of [paywall] ahead of its presentation, when it can be drawn. A
     * preload is not a presentation: it reports nothing.
     */
    suspend fun preload(location: String, paywall: ResolvedFlow) = preload(location, PaywallAnswer(paywall))

    /**
     * [preload] of an answer, which never loads a package it lists as withdrawn, nor without a
     * verified signed assignment ([signed]) one that only a signed assignment may show.
     */
    internal suspend fun preload(location: String, answer: PaywallAnswer, signed: Boolean = false) {
        val reference = answer.paywall.flowPackage ?: return
        if (!signed && !FlowDeliveryTrust.unsignedAllowed(reference, renderer.engineCapabilities)) return
        if (renderer.supports(reference)) loadPackage(location, reference, answer.withdrawnPackages)
    }

    /**
     * A presentation that is not on screen yet: its paywall is still being resolved, or its
     * package downloaded. It ends without showing anything when [dismiss] cancels it, or when
     * [FLOW_PRESENTATION_DEADLINE_MS] pass before the flow is displayed: by then the
     * user has moved on, and a paywall appearing over whatever they are doing would be worse than
     * none. Either way what it was waiting for carries on, and is cached for the next presentation.
     *
     * Begun from an activity, it follows it until the flow is shown: one recreated for a
     * configuration change meanwhile is replaced by its successor, which the flow is shown above,
     * and one destroyed for good, or not recreated within [RECREATION_WAIT_MS], dismisses it.
     */
    internal inner class PendingPresentation(private val location: String, startActivity: Activity?) {
        private val ended = CompletableDeferred<Unit>()

        /**
         * How it ended before it reached the screen, whether that was its deadline, and whether the
         * end user ended it by leaving the renderer's loading state.
         */
        private inner class Unshown(val result: Result<FlowResult>, val timedOut: Boolean, val byEndUser: Boolean)

        private val outcome = AtomicReference<Unshown?>(null)

        /** The renderer's loading state: `null` before it began, then its session, then [LOADING_ENDED]. */
        private val loading = AtomicReference<Any?>(null)

        /** What the presentation reports to analytics, its load time measured from now. */
        val report = FlowPresentationReport(location, elapsedMs) { name, properties ->
            guard("capture a flow event") { host.capture(name, properties) }
        }

        /** Measures the deadline on the coordinator's scope, from the moment the presentation began. */
        private val deadline = scope.launch {
            delay(FLOW_PRESENTATION_DEADLINE_MS)
            val message = "The flow for \"$location\" was not ready to show within " +
                "${FLOW_PRESENTATION_DEADLINE_MS / 1000} s; what was fetched for it is kept for the next presentation"
            // Serialize the deadline with show(), including its switch from pending to active.
            withContext(mainDispatcher) {
                val flow = active.get()
                if (flow != null && flow.report === report) {
                    // It is open under another window for as long as that stays; seen, it has no deadline.
                    flow.behind.first { !it }
                    if (!flow.drawn.isCompleted && !flow.ended.get()) {
                        report.failed(FlowLoadFailure.TIMEOUT)
                        flow.end(failed(FlowFailure.UNAVAILABLE, message), FlowEnding.ERROR)
                    }
                } else if (end(failed(FlowFailure.UNAVAILABLE, message), timedOut = true)) {
                    onWarning(message)
                }
            }
        }

        /** When it began, in [elapsedMs]' milliseconds: a loading state begun later counts from here. */
        private val startedAtMs = elapsedMs()

        init {
            if (startActivity != null) onMain { beginLoading(startActivity) }
        }

        /**
         * Main thread. Begins the renderer's loading state above [above], in place of the one
         * begun before, unless the presentation ended or a flow is on screen: the loading state is
         * never shown over one.
         */
        private fun beginLoading(above: Activity) {
            val previous = loading.get()
            if (previous === LOADING_ENDED || active.get() != null) return
            val session = try {
                renderer.beginLoading(above, (elapsedMs() - startedAtMs).coerceAtLeast(0)) { leftByEndUser() }
            } catch (error: Exception) {
                onWarning("The flow renderer could not show its loading state: ${error.message}")
                null
            }
            if (!loading.compareAndSet(previous, session)) {
                session?.end()
                return
            }
            (previous as? FlowLoadingSession)?.end()
        }

        /** Takes the renderer's loading state down, or keeps it from showing; later calls do nothing. */
        fun endLoading() {
            val session = loading.getAndSet(LOADING_ENDED) as? FlowLoadingSession ?: return
            onMain { session.end() }
        }

        /**
         * Waits until the loading state has been up long enough to be read, so a flow arriving
         * right after it appeared does not flash it; returns `false` when the presentation ended
         * meanwhile.
         */
        suspend fun awaitLoadingShownLongEnough(): Boolean {
            val remaining = withContext(mainDispatcher) {
                (loading.get() as? FlowLoadingSession)?.remainingMs() ?: 0L
            }
            if (remaining <= 0) return true
            return unlessEnded { delay(remaining) } != null
        }

        /** How the presentation ended before it reached the screen; `null` while it may still be shown. */
        val ending: Result<FlowResult>? get() = outcome.get()?.result

        /**
         * Reports how the presentation ended before it reached the screen, as the ending that won
         * says: out of time, or cancelled by the app or by the end user leaving the renderer's
         * loading state. Nothing before its answer is known.
         */
        fun reportUnshown() {
            val unshown = outcome.get() ?: return
            when {
                unshown.timedOut -> report.failed(FlowLoadFailure.TIMEOUT)
                unshown.byEndUser -> report.cancelledByEndUser()
                else -> report.cancelledByApp()
            }
        }

        /** [reportUnshown], then returns how it ended, or throws it. */
        fun endedUnshown(): FlowResult {
            reportUnshown()
            return ending?.getOrThrow() ?: FlowResult.dismissedUnshown()
        }

        fun dismiss() {
            end(Result.success(FlowResult.dismissedUnshown()), timedOut = false)
        }

        /** The end user left the loading state: the presentation ends as [dismiss] ends it, reported as theirs. */
        private fun leftByEndUser() {
            val result = Result.success(FlowResult.dismissedUnshown())
            val flow = active.get()
            if (flow != null && flow.report === report) {
                if (!flow.drawn.isCompleted && !flow.ended.get()) {
                    report.cancelledByEndUser()
                    flow.end(result, FlowEnding.SYSTEM)
                }
            } else {
                end(result, timedOut = false, byEndUser = true)
            }
        }

        private fun end(result: Result<FlowResult>, timedOut: Boolean, byEndUser: Boolean = false): Boolean {
            if (!outcome.compareAndSet(null, Unshown(result, timedOut, byEndUser))) return false
            // Reported as it ends, not when its caller resumes: a client that is shutting down
            // dismisses first and stops collecting right after.
            reportUnshown()
            ended.complete(Unit)
            return true
        }

        /** The value [unlessEnded] waited for. */
        inner class Ran<T>(val value: T)

        /**
         * Waits for [work], or returns `null` as soon as the presentation ends; [ending] then says
         * how. The wait for [work] is cancelled; what it started on another scope, a refresh or a
         * download, carries on, so its result is cached for the next presentation.
         */
        suspend fun <T> unlessEnded(work: suspend () -> T): Ran<T>? = coroutineScope {
            val running = async { work() }
            select {
                running.onAwait { Ran(it) }
                ended.onAwait {
                    running.cancel()
                    null
                }
            }
        }

        /** The activity to show the flow above: the one it was begun from, or its recreation. */
        @Volatile
        var activity: Activity? = startActivity
            private set

        /** `false` while [activity] is being recreated; read and written on the main thread. */
        private val activityReady = MutableStateFlow(true)

        /** Whether [activity] can take the flow now. Main thread. */
        val hasActivity: Boolean get() = activityReady.value

        /** Main thread only, like the callbacks below. */
        private var successor: Activity? = null
        private var recreationDeadline: Job? = null
        private val application = startActivity?.application

        private val follower = object : Application.ActivityLifecycleCallbacks {
            override fun onActivityDestroyed(destroyed: Activity) {
                when {
                    destroyed === successor -> dismiss()
                    destroyed !== activity -> Unit
                    destroyed.isChangingConfigurations -> {
                        activityReady.value = false
                        recreationDeadline = scope.launch {
                            delay(RECREATION_WAIT_MS)
                            onMain { if (!activityReady.value) dismiss() }
                        }
                    }
                    // Gone for good before the flow was shown: there is nothing to show it above.
                    activityReady.value -> dismiss()
                }
            }

            override fun onActivityCreated(created: Activity, savedInstanceState: Bundle?) {
                val current = activity ?: return
                if (!activityReady.value && successor == null && created !== current && created.javaClass == current.javaClass) {
                    successor = created
                }
            }

            override fun onActivityStarted(started: Activity) {
                if (started !== successor) return
                successor = null
                recreationDeadline?.cancel()
                activity = started
                activityReady.value = true
                guard("report the recreated activity") { onActivityChanged(started) }
                // The loading state went with the activity it was shown above; the presentation
                // has waited long enough for it to show above the new one at once.
                beginLoading(started)
            }

            override fun onActivityResumed(activity: Activity) {}

            override fun onActivityPaused(activity: Activity) {}

            override fun onActivityStopped(activity: Activity) {}

            override fun onActivitySaveInstanceState(activity: Activity, outState: Bundle) {}
        }

        init {
            application?.registerActivityLifecycleCallbacks(follower)
        }

        /** Waits until [activity] can take the flow, and returns it; `null` without one. */
        suspend fun awaitActivity(): Activity? {
            activityReady.first { it }
            return activity
        }

        /**
         * Stops waiting for [dismiss] and following the activity: the flow was
         * handed to the renderer, or the presentation was given up. A flow handed to the renderer
         * ([handedOver]) ends the loading state itself once it is on screen above it; otherwise it
         * ends here.
         */
        fun close(handedOver: CompletableDeferred<Unit>? = null) {
            if (handedOver == null) deadline.cancel() else handedOver.invokeOnCompletion { deadline.cancel() }
            pending.remove(this)
            application?.unregisterActivityLifecycleCallbacks(follower)
            onMain { recreationDeadline?.cancel() }
            if (handedOver == null) endLoading()
        }
    }

    /** The presentations that are not on screen yet. */
    private val pending: MutableSet<PendingPresentation> = Collections.newSetFromMap(ConcurrentHashMap())

    /**
     * Starts the presentation of the flow for [location], whose paywall is still to be resolved:
     * from here on [dismiss] cancels it and its deadline runs. Hand it to [present], or
     * [PendingPresentation.close] it.
     */
    internal fun beginPresentation(location: String, activity: Activity? = null): PendingPresentation =
        PendingPresentation(location, activity).also { pending.add(it) }

    /**
     * Presents the flow of [paywall] above [activity] and returns how it ended. [input] are the
     * inputs the app passes it and [actions] the handlers of the app actions it may call, both by
     * name. [dismiss] closes the flow, also while the package is still being downloaded: the call
     * then returns the outcome [FlowResult.DISMISSED] and the download finishes on its own.
     * Cancelling the caller closes the flow too.
     *
     * A flow that cannot be shown, or fails while it is on screen, throws a [FlowException]. One
     * that is not handed to the renderer within [FLOW_PRESENTATION_DEADLINE_MS] of this call is
     * not shown and throws [FlowFailure.UNAVAILABLE]; the download finishes on its own here too.
     * A flow the store answers it sells none of the products of throws
     * [FlowFailure.PRODUCTS_UNAVAILABLE]; while the store is slow or cannot be reached, the flow is
     * shown and hears the prices when they come. Once on screen, a flow has no deadline.
     */
    suspend fun present(
        activity: Activity,
        location: String,
        paywall: ResolvedFlow,
        input: Map<String, Any> = emptyMap(),
        actions: Map<String, FlowActionHandler> = emptyMap(),
    ): FlowResult = present(activity, location, PaywallAnswer(paywall), beginPresentation(location, activity), input, actions)

    /** [present] of an answer, whose ids and exposure token its analytics carry. */
    internal suspend fun present(
        activity: Activity,
        location: String,
        answer: PaywallAnswer,
        input: Map<String, Any> = emptyMap(),
        actions: Map<String, FlowActionHandler> = emptyMap(),
    ): FlowResult = present(activity, location, answer, beginPresentation(location, activity), input, actions)

    /**
     * [present] for a presentation begun with [beginPresentation], which this call closes. With
     * [bundled], the verified bytes of the package the app bundles for the answer, it shows those
     * instead of loading the answer's package.
     */
    internal suspend fun present(
        activity: Activity,
        location: String,
        answer: PaywallAnswer,
        presentation: PendingPresentation,
        input: Map<String, Any> = emptyMap(),
        actions: Map<String, FlowActionHandler> = emptyMap(),
        bundled: ByteArray? = null,
        display: FlowDisplay = FlowDisplay(),
        authorizedAlternative: AuthorizedFlowAlternative? = null,
    ): FlowResult {
        // Started once the flow is known to sell something. On the coordinator's scope, so a store
        // that takes long still answers the flow on screen.
        val lookup = scope.async(start = CoroutineStart.LAZY) {
            try {
                Result.success(host.products())
            } catch (error: CancellationException) {
                throw error
            } catch (error: Exception) {
                Result.failure(error)
            }
        }
        return try {
            // Select before creating the report, preparing a renderer or asking for prices.
            // Never consult a previous showing, retry a failed frame or reuse its display grant.
            val alternative = authorizedAlternative?.takeIf { choice ->
                val primary = answer.paywall.flowPackage
                if (presentation.ending != null || bundled != null || !display.allowed() || primary?.abiVersion != 19 ||
                    primary.sha256 in answer.withdrawnPackages ||
                    primary.sha256 != FlowPackageStore.sha256Hex(choice.preferredBytes)
                ) throw FlowException(FlowFailure.UNAVAILABLE, "The flow is no longer available")
                !choice.admit(choice.preferredBytes) || !renderer.supports(primary)
            }
            if (alternative == null) {
                presentPending(activity, location, answer, presentation, input, actions, bundled, display, lookup)
            } else {
                val fallback = alternative.answer.paywall.flowPackage
                if (!display.allowed() || fallback == null || fallback.sha256 == answer.paywall.flowPackage?.sha256 ||
                    fallback.sha256 in answer.withdrawnPackages
                ) throw FlowException(FlowFailure.UNAVAILABLE, "The flow is no longer available")
                presentPending(activity, location, alternative.answer, presentation, input, actions, null, alternative.display, lookup)
            }
        } catch (error: CancellationException) {
            // The caller went away before the flow was viewed; once viewed, the flow reported its ending.
            presentation.report.cancelledByApp()
            throw error
        } finally {
            lookup.cancel()
            presentation.close()
        }
    }

    private suspend fun presentPending(
        activity: Activity,
        location: String,
        answer: PaywallAnswer,
        presentation: PendingPresentation,
        input: Map<String, Any>,
        actions: Map<String, FlowActionHandler>,
        bundled: ByteArray?,
        display: FlowDisplay,
        lookup: Deferred<Result<List<VoidhashProduct>>>,
    ): FlowResult {
        val paywall = answer.paywall
        val report = presentation.report
        if (bundled != null) report.packageSource = "bundled"
        val reference = paywall.flowPackage ?: run {
            presentation.ending?.let { return it.getOrThrow() }
            onWarning("The flow for \"$location\" has no flow package")
            throw FlowException(FlowFailure.NOT_ASSIGNED, "The flow for \"$location\" has no flow package")
        }
        // An answer naming a flow package: from here on the presentation reports how it went.
        report.show(answer)
        if (presentation.ending != null) return presentation.endedUnshown()
        fun requireAuthorization() {
            if (!display.allowed() || reference.sha256 in answer.withdrawnPackages) {
                report.failed(FlowLoadFailure.OTHER)
                throw FlowException(FlowFailure.UNAVAILABLE, "The flow is no longer available")
            }
        }
        requireAuthorization()
        // A flow of the closed family is shown only under a signed assignment, which an unsigned
        // or bundled answer does not carry.
        if (display.journalScope == null && !FlowDeliveryTrust.unsignedAllowed(reference, renderer.engineCapabilities)) {
            report.failed(FlowLoadFailure.OTHER)
            throw FlowException(FlowFailure.UNAVAILABLE, "The flow for \"$location\" is shown only when Voidhash assigns it")
        }
        if (!renderer.supports(reference)) {
            report.failed(FlowLoadFailure.PACKAGE_UNSUPPORTED)
            // The Voidhash renderer reports no capabilities exactly where its native library
            // doesn't ship for the device's CPU, and then draws no package at all.
            val why = if (renderer.engineCapabilities == null) {
                "the flow renderer has no native library for this device's CPU"
            } else {
                "it uses package format ${reference.abiVersion}, which this SDK build cannot read; " +
                    "report it with abiVersion ${reference.abiVersion}"
            }
            throw FlowException(
                FlowFailure.UNSUPPORTED_PACKAGE,
                "The flow for \"$location\" cannot be drawn: $why",
                abiVersion = reference.abiVersion,
            )
        }
        // The products the flow sells are looked up while its package loads; a flow that sells none
        // does not wait on the store.
        val productIds = reference.productIds
        // Read before the products are: `initialize()` may run while this flow loads.
        val initialized = host.initialized
        if (productIds.isNotEmpty()) lookup.start()
        // On the coordinator's scope, so a dismissal or the deadline ends the wait and not the download.
        val download = scope.async {
            if (bundled != null) FlowPackageLoad.Loaded(bundled, fromCache = true) else loadPackage(location, reference, answer.withdrawnPackages)
        }
        val bytes = run {
            val loaded = presentation.unlessEnded {
                try {
                    download.await()
                } catch (error: CancellationException) {
                    // The coordinator's scope went away under a caller that is still there.
                    currentCoroutineContext().ensureActive()
                    null
                }
            } ?: return presentation.endedUnshown()
            val bytes = when (val load = loaded.value) {
                is FlowPackageLoad.Loaded -> load.bytes.also {
                    if (bundled == null) report.packageSource = if (load.fromCache) "cache" else "network"
                }
                is FlowPackageLoad.Failed -> {
                    if (load.failure == FlowPackageFailure.DOWNLOAD && display.allowed()) {
                        val previous = presentation.unlessEnded { shownBefore(location, display) }
                            ?: return presentation.endedUnshown()
                        previous.value?.let {
                            onWarning("Showing the build \"$location\" showed before: the new one could not be downloaded")
                            return presentPending(
                                activity, location, it.answer, presentation, input, actions, bundled = null, it.display, lookup,
                            )
                        }
                    }
                    report.failed(
                        when (load.failure) {
                            FlowPackageFailure.DOWNLOAD -> FlowLoadFailure.PACKAGE_DOWNLOAD_FAILED
                            FlowPackageFailure.INTEGRITY -> FlowLoadFailure.PACKAGE_INTEGRITY_FAILED
                            FlowPackageFailure.WITHDRAWN -> FlowLoadFailure.OTHER
                        },
                    )
                    throw FlowException(FlowFailure.UNAVAILABLE, "The flow for \"$location\" could not be downloaded")
                }
                // The client was shut down or replaced under the download: the app gave it up.
                null -> {
                    report.cancelledByApp()
                    throw FlowException(FlowFailure.UNAVAILABLE, "The flow for \"$location\" could not be downloaded")
                }
            }
            requireAuthorization()
            bytes
        }
        requireAuthorization()
        // In module mode, the runtime module the release needs; bounded by the renderer.
        val prepared = presentation.unlessEnded {
            try {
                renderer.prepare(presentation.activity ?: activity, reference)
                null
            } catch (error: CancellationException) {
                throw error
            } catch (error: Exception) {
                error
            }
        } ?: return presentation.endedUnshown()
        requireAuthorization()
        prepared.value?.let { error ->
            onWarning("The flow runtime for \"$location\" is not available: ${error.message}")
            report.failed(FlowLoadFailure.RUNTIME_DOWNLOAD_FAILED)
            throw FlowException(FlowFailure.UNAVAILABLE, "The flow runtime for \"$location\" is not available")
        }

        val found = if (productIds.isEmpty()) {
            null
        } else {
            presentation.unlessEnded {
                withTimeoutOrNull(PRODUCT_LOOKUP_WAIT_MS) { lookup.join() }
                // The coordinator's scope went away under a caller that is still there.
                if (lookup.isCancelled) {
                    report.cancelledByApp()
                    throw FlowException(FlowFailure.UNAVAILABLE, "The products of the flow for \"$location\" could not be read")
                }
                if (lookup.isCompleted) lookup.await() else null
            }.let { it ?: return presentation.endedUnshown() }.value
        }
        val products = found?.getOrNull().orEmpty().let { sold -> productIds.mapNotNull { findFlowProduct(sold, it) } }
        if (found?.isSuccess == true && products.isEmpty()) {
            val names = productIds.joinToString { "\"$it\"" }
            val message = if (initialized) {
                "The flow for \"$location\" was not shown: the store has none of its products: $names"
            } else {
                "The flow for \"$location\" was not shown: initialize() was not called before it, so the SDK does not " +
                    "know its products yet: $names. Call initialize() once when the app starts."
            }
            onWarning(message)
            report.failed(FlowLoadFailure.PRODUCTS_UNAVAILABLE)
            throw FlowException(FlowFailure.PRODUCTS_UNAVAILABLE, message)
        }

        // The release shown, whatever answer arrives while it is on screen.
        val flowContext = paywall.showingId?.let { showingId ->
            PurchaseFlowContext(showingId, location, paywall.flowId, answer.releaseId)
                .also { if (bundled != null) it.source = "bundled" }
        }
        val flowInput = flowValues(input, "input of the flow for \"$location\"")
        // Above the activity the presentation follows: after a recreation meanwhile, its successor.
        // A loading state that just appeared stays long enough to be read rather than flash.
        if (!presentation.awaitLoadingShownLongEnough()) return presentation.endedUnshown()
        // Read before anything is shown, so the flow is configured before it draws.
        val permissions = presentation.unlessEnded { permissionStatuses(presentation.activity ?: activity) }
            ?: return presentation.endedUnshown()
        var flow: PresentedFlow? = null
        while (flow == null) {
            val above = presentation.unlessEnded { presentation.awaitActivity() ?: activity }
                ?: return presentation.endedUnshown()
            flow = withContext(mainDispatcher) {
                // Recreated again on the way to the main thread: wait for the next one.
                if (!presentation.hasActivity) return@withContext null
                requireAuthorization()
                PresentedFlow(
                    above.value, location, flowContext, reference,
                    display = display,
                    stateKey = paywall.flowId ?: location,
                    bytes = bytes,
                    input = flowInput,
                    actions = actions,
                    report = report,
                    products = products,
                    productLookup = lookup.takeIf { productIds.isNotEmpty() && found == null },
                ).also { presented -> if (show(presented, bytes, presentation)) presented.configureFirst(permissions.value) }
            }
        }
        try {
            return flow.result.await()
        } catch (error: CancellationException) {
            flow.dismiss(FlowEnding.APP)
            throw error
        }
    }

    /** The flow [display] names as shown here before, when its package can be had and drawn. */
    private suspend fun shownBefore(location: String, display: FlowDisplay): FlowOffer? {
        val offer = display.previous() ?: return null
        val reference = offer.answer.paywall.flowPackage ?: return null
        if (!offer.display.allowed() || !renderer.supports(reference)) return null
        return offer.takeIf { loadPackage(location, reference, it.answer.withdrawnPackages) is FlowPackageLoad.Loaded }
    }

    /** Whether the renderer draws the release whose package [reference] describes. */
    internal fun supports(reference: FlowPackageReference): Boolean = renderer.supports(reference)

    /**
     * Closes the flow on screen, if any, and cancels every presentation that is not on screen
     * yet; each one's [present] returns the outcome [FlowResult.DISMISSED].
     */
    fun dismiss() {
        // Before the flow on screen is read: a presentation that goes on screen meanwhile has
        // either seen its dismissal or is the active flow by then.
        pending.toList().forEach { it.dismiss() }
        active.get()?.dismiss(FlowEnding.APP)
    }

    /**
     * Called once the device learned which packages are withdrawn: a flow on screen whose own is
     * among them ends as [FlowFailure.UNAVAILABLE]. Its saved answers stay.
     */
    fun packagesWithdrawn() {
        active.get()?.let(::endIfWithdrawn)
    }

    /**
     * Called once the device learned which products the project has: a flow on screen without
     * prices, because they could not be asked for before, reads them now.
     */
    fun productsKnown() {
        val flow = active.get() ?: return
        flow.handlers.launch {
            // One that is not configured yet reads them when it is.
            if (flow.productRefresh != null && flow.storeStatus != StoreStatus.READY) refreshProducts(flow)
        }
    }

    /** A purchase or restore under way settles first, and ends the flow in its place if it does. */
    private fun endIfWithdrawn(flow: PresentedFlow) {
        if (flow.acting.get() || flow.display.allowed()) return
        flow.end(failed(FlowFailure.UNAVAILABLE, "The flow is no longer available"), FlowEnding.ERROR)
    }

    /**
     * Runs [action] on the main thread once the flow on screen, or being put on it, has left it,
     * however it ends; returns what stops waiting for that, or `null` when there is no such flow.
     * What the SDK shows over a flow goes with it, as the test purchase sheet does.
     */
    fun whenFlowLeaves(action: () -> Unit): (() -> Unit)? = active.get()?.whenEnded(action)

    /**
     * The identity changed from [previous] to [person]; [same] when they are one person, who
     * signed in. Nothing [previous] answered is saved for anyone else.
     */
    fun personChanged(previous: String, person: String, same: Boolean) {
        parting.forEach { it.personChanged(previous, person, same) }
        val flow = active.get() ?: return
        flow.personChanged(previous, person, same)
        // The prices as they are for whoever buys now.
        if (flow.reference.productIds.isEmpty()) return
        if (flow.configured.get()) {
            flow.productRefresh?.cancel()
            flow.productRefresh = flow.handlers.launch { loadProducts(flow) }
        } else {
            flow.productLookup = null
            flow.storeStatus = StoreStatus.LOADING
        }
    }

    /**
     * Changes inputs of the flow on screen: [values] by name, each a string, number, boolean or
     * list of strings.
     * Inputs it does not name keep their values. Does nothing when no flow is on screen.
     */
    fun updateInput(values: Map<String, Any>) {
        val flow = active.get() ?: return
        val changed = flowValues(values, "input of the flow for \"${flow.location}\"")
        if (changed.isEmpty()) return
        // Kept, so a runtime the renderer creates anew is configured with them.
        synchronized(flow) {
            flow.input = flow.input + changed
            flow.post(FlowEnvelope.inputMessage(JSONObject(changed)))
        }
    }

    /** Main thread. Returns whether [flow] is on screen. */
    private fun show(flow: PresentedFlow, bytes: ByteArray, presentation: PendingPresentation): Boolean {
        active.getAndSet(flow)?.dismiss(FlowEnding.APP)
        // Dismissed, or past its deadline, after the package arrived and before anything was shown.
        presentation.ending?.let { ending ->
            presentation.reportUnshown()
            flow.end(ending, FlowEnding.APP)
            return false
        }
        // Keep the original deadline through the first configured display.
        presentation.close(handedOver = flow.drawn)
        // The loading states of other presentations are not shown over this flow.
        pending.forEach { it.endLoading() }
        val session = try {
            if (!flow.attachment.canDisplay()) {
                flow.end(failed(FlowFailure.UNAVAILABLE, "The flow is no longer available"), FlowEnding.ERROR)
                return false
            }
            renderer.present(flow.activity, bytes, flow.reference, flow.attachment)
        } catch (error: Exception) {
            presentation.endLoading()
            flow.end(
                failed(FlowFailure.PRESENTATION_FAILED, "The flow could not be presented: ${error.message}"),
                FlowEnding.ERROR,
            )
            return false
        }
        // The flow is above the loading state now, which goes once the flow has drawn, so neither
        // the activity nor an empty window shows through in between.
        flow.drawn.invokeOnCompletion { presentation.endLoading() }
        flow.handlers.launch {
            flow.behind.first { it }
            presentation.endLoading()
        }
        // Ended while the renderer was presenting: it failed, or `dismiss` was called from another
        // thread, whose own cleanup found no session yet. The window just shown must not stay.
        if (flow.ended.get()) {
            session.dismiss()
            return false
        }
        flow.session = session
        flow.showFallbackCloseIn(session)
        flow.followActivity()
        return true
    }

    /**
     * Configures the flow's runtime: its products and the state saved for it by now. The first
     * call is the presentation's own; each later one answers the `ready` of a runtime the renderer
     * created anew, after its surface or its activity went away, which starts from what the one
     * before it saved. Each runtime receives the latest products, including updates from
     * lookups that finish after the first screen appears.
     */
    private fun configure(
        flow: PresentedFlow, permissions: Map<String, String>, requestId: String?, later: Boolean = false,
    ) {
        val products = flow.products
        val state = flow.answers()

        // With `updateInput`, so a change of inputs is either part of this or posted after it.
        synchronized(flow) {
            val config = buildFlowRuntimeConfig(
                productIds = flow.reference.productIds,
                products = products,
                locale = locale,
                capabilities = capabilities.map { it.wireName },
                state = state,
                input = JSONObject(flow.input),
                permissions = permissions,
                onSkippedProduct = {},
            )
            flow.permissions = permissions
            flow.configureWith(FlowEnvelope.configureMessage(flow.snapshot(config.toJson()), requestId), replay = later)
            if (flow.productRefresh == null && flow.storeStatus != StoreStatus.READY) {
                flow.productRefresh = flow.handlers.launch { loadProducts(flow) }
            }
        }
    }

    /** Main thread, from the renderer. */
    private fun handle(flow: PresentedFlow, raw: String) {
        val envelope = try {
            FlowEnvelope.parse(raw)
        } catch (error: FlowEnvelopeParseException) {
            onWarning("Ignoring unrecognized flow bridge message: ${error.message}")
            return
        }
        val payload = envelope.payload

        when (envelope.type) {
            // The first runtime is configured once, as soon as both the flow and its session
            // exist. A later `ready` comes from a runtime the renderer created anew, which knows
            // nothing yet: it is configured with the answers given by now.
            "ready" -> if (flow.session != null) {
                val first = flow.readied.compareAndSet(false, true)
                scope.launch {
                    if (!first || flow.configured.compareAndSet(false, true)) {
                        configure(flow, permissionStatuses(flow.activity), envelope.requestId, later = !first)
                    }
                }
            }
            "refresh" -> flow.handlers.launch {
                val request = envelope.requestId ?: return@launch
                if (!flow.requests.add(request)) return@launch
                if (flow.acting.get()) return@launch flow.reply(StoreStatus.UNAVAILABLE, request)
                refreshProducts(flow)
                flow.reply(if (flow.storeStatus == StoreStatus.READY) StoreStatus.READY else StoreStatus.UNAVAILABLE, request)
            }
            "purchase", "restore" -> scope.launch { runAction(flow, envelope) }
            "close" -> {
                payload.optJSONObject("output")?.let { flow.output = it.toFlowValues() }
                flow.dismiss(FlowEnding.CLOSE)
            }
            // Back on the first screen of a flow that can't be closed. It is there on return.
            "background" -> guard("send the app to the background") { flow.activity.moveTaskToBack(true) }
            "openExternal" -> openExternal(flow, payload)
            "finish" -> {
                flow.forgetAnswers()
                payload.optJSONObject("output")?.let { flow.output = it.toFlowValues() }
                flow.end(Result.success(FlowResult(payload.getString("result"), flow.output)), FlowEnding.END_STEP)
            }
            "appAction" -> flow.handlers.launch { callApp(flow, envelope) }
            "requestPermission" -> flow.handlers.launch { requestPermission(flow, envelope) }
            "setAttribute" -> setAttribute(payload)
            "track" -> guard("capture a flow event") {
                val name = payload.getString("name")
                val properties = payload.optJSONObject("properties").toMap()
                when (name) {
                    // The runtime's view is the presentation's, reported once, by the SDK, with
                    // the screen it names; each runtime created anew tracks it again.
                    FLOW_VIEWED_EVENT -> {
                        if (!flow.drawn.isCompleted && !flow.attachment.canDisplay()) {
                            flow.end(failed(FlowFailure.UNAVAILABLE, "The flow is no longer available"), FlowEnding.ERROR)
                        } else if (flow.report.viewed(properties)) {
                            flow.drawn.complete(Unit)
                            if (flow.display.allowed()) flow.display.confirm()
                        }
                    }
                    // The presentation's events are the SDK's to report.
                    in SDK_FLOW_EVENTS -> Unit
                    else -> host.capture(name, properties + flow.report.context())
                }
            }
            "screen" -> {
                guard("record a flow screen") {
                    host.screen(
                        payload.getString("name"),
                        flow.report.context() + ("flow_screen_index" to (payload.get("index") as Number).toInt()),
                    )
                }
                (payload.opt("index") as? Number)?.let { flow.screenShown(it.toInt()) }
            }
            "state" -> flow.keep(payload)
            "log" -> onWarning(
                "Flow for \"${flow.location}\" logged (${payload.getString("level")}): ${payload.getString("message")}",
            )
        }
    }

    /**
     * Runs the app's handler for the action the flow called and answers the call. A call is
     * always answered while the flow is shown: without a handler, and when the handler throws, as
     * failed. A flow that ended meanwhile has cancelled the handler, and nothing is sent.
     */
    private suspend fun callApp(flow: PresentedFlow, envelope: FlowInboundEnvelope) {
        val name = envelope.payload.getString("name")
        val requestId = envelope.requestId ?: run {
            onWarning("Ignoring the app action \"$name\" the flow for \"${flow.location}\" called without a request id")
            return
        }
        if (!flow.requests.add(requestId)) return
        val handler = flow.actions[name]
        if (handler == null) {
            onMissingActionHandler(
                "The flow for \"${flow.location}\" called the app action \"$name\", which the app passed no " +
                    "handler for; pass one in `actions` of presentFlow",
            )
            flow.post(FlowEnvelope.appActionFailure(requestId, "No handler is registered for \"$name\"", "missing"))
            return
        }
        val timeout = envelope.payload.optLong("timeoutMs", 10_000L).coerceIn(1_000L, 30_000L)
        val work = flow.handlers.async {
            try {
                val reply = handler.handle(envelope.payload.optJSONObject("args").toFlowValues())
                try {
                    FlowEnvelope.appActionReply(requestId, JSONObject(flowValues(reply, "reply of app action")))
                } catch (_: IllegalArgumentException) {
                    FlowEnvelope.appActionFailure(requestId, "Invalid action reply", "malformed")
                }
            } catch (error: CancellationException) {
                currentCoroutineContext().ensureActive()
                FlowEnvelope.appActionFailure(requestId, "The action was cancelled", "cancelled")
            } catch (error: Exception) {
                currentCoroutineContext().ensureActive()
                FlowEnvelope.appActionFailure(requestId, "The app action failed")
            }
        }
        val answer = withTimeoutOrNull(timeout) { work.await() } ?: run {
            work.cancel()
            FlowEnvelope.appActionFailure(requestId, "The action timed out", "timedOut")
        }
        flow.post(answer)
    }

    /**
     * The entries of [values] a flow can take: strings, finite numbers, booleans and lists of
     * strings (a list as a [JSONArray]). Anything else is dropped with a warning that names
     * [what] it was part of.
     */
    private fun flowValues(values: Map<String, Any?>, what: String): Map<String, Any> {
        val kept = LinkedHashMap<String, Any>()
        for ((name, value) in values) {
            val usable: Any? = when (value) {
                is String, is Boolean -> value
                is Number -> value.takeIf { it.toDouble().isFinite() }
                is List<*> -> if (value.all { it is String }) JSONArray(value) else null
                else -> null
            }
            if (usable != null) {
                kept[name] = usable
            } else {
                onWarning(
                    "Dropped \"$name\" from the $what: only strings, numbers, booleans and lists " +
                        "of strings can be passed",
                )
            }
        }
        return kept
    }

    private fun granted(capability: FlowCapability): Boolean {
        if (capability in capabilities) return true
        onWarning(
            "Dropped a flow action: the app did not grant ${capability.wireName} " +
                "(VoidhashOptions.flowCapabilities)",
        )
        return false
    }

    /**
     * Opens the address of a flow's link. A signed flow's address was written into its package by
     * the server, or worked out by the flow, which the host then checks against the app's list. It
     * is opened only while the flow is in front of the end user. Nothing else is ever opened in its place.
     */
    private fun openExternal(flow: PresentedFlow, payload: JSONObject) {
        if (!granted(FlowCapability.LINKS)) return
        val url = payload.getString("url")
        if (flow.display.journalScope == null) {
            // An older flow opens HTTPS links alone, as before.
            if (FlowLinkPolicy.origin(url) == null) return onWarning("Dropped a flow link: older flows open HTTPS links alone")
            guard("open $url") { host.openUrl(url, written = false) }
            return
        }
        if (!FlowLinkPolicy.external(url)) {
            return onWarning("Dropped a flow link: its address is not an https, mailto or tel URL of at most 2048 bytes")
        }
        if (!flow.attachment.canDisplay() || !flow.attachment.isForeground()) {
            return onWarning("Dropped a flow link: the flow is not in front of the end user")
        }
        guard("open a flow link") { host.openUrl(url, written = url in flow.links) }
    }

    private fun setAttribute(payload: JSONObject) {
        if (!granted(FlowCapability.ATTRIBUTES)) return
        val name = payload.getString("name")
        val value = payload.get("value")
        if (value is JSONObject || value is JSONArray) {
            onWarning("Dropped the flow attribute \"$name\": only strings, numbers and booleans can be set")
            return
        }
        scope.launch {
            suspendGuard("set the person attribute \"$name\"") {
                host.setAttribute(name, value.takeUnless { it === JSONObject.NULL })
            }
        }
    }

    /** The permissions the app lets flows ask for and read, by name. */
    private val grantedPermissions: List<String> =
        capabilities.filter { it == FlowCapability.NOTIFICATIONS || it == FlowCapability.TRACKING }
            .map { it.wireName }
            .sorted()

    /** A permission's system prompt being shown, and how many requests wait for its answer. */
    private class PermissionPrompt(val answer: Deferred<FlowPermissionResult>) {
        var waiting = 0
    }

    /**
     * Main thread. The system prompt of each permission being asked for, by name: a second
     * request for it, from this flow's runtime created anew or from another flow, waits for the
     * same answer instead of asking again. A prompt no live presentation waits for any more (each
     * request's wait is cancelled with its flow) is forgotten, so one that never returns holds up
     * only the presentations that asked while it was up.
     */
    private val permissionPrompts = mutableMapOf<String, PermissionPrompt>()

    /**
     * The status of each permission the app lets flows ask for, as `configure` and `context`
     * report them. Only those are read: an app that grants none reads nothing.
     */
    private suspend fun permissionStatuses(activity: Activity): Map<String, String> =
        grantedPermissions.associateWith { permission ->
            (suspendGuard("read the $permission permission") { host.permissionStatus(activity, permission) }
                ?: FlowPermissionStatus.UNAVAILABLE).wireName
        }

    /**
     * Answers a flow's `requestPermission` with how the user answered, once. A permission the app
     * does not let flows ask for, or that no handler knows, is `unavailable`, asked nothing.
     */
    private suspend fun requestPermission(flow: PresentedFlow, envelope: FlowInboundEnvelope) {
        val permission = envelope.payload.getString("permission")
        val requestId = envelope.requestId ?: run {
            onWarning("Dropped a request for the $permission permission without a request id")
            return
        }
        val result = if (permission !in grantedPermissions) {
            onWarning(
                "Dropped a flow's request for the $permission permission: the app did not grant " +
                    "$permission (VoidhashOptions.flowCapabilities)",
            )
            FlowPermissionResult.UNAVAILABLE
        } else {
            val prompt = withContext(mainDispatcher) {
                permissionPrompts.getOrPut(permission) {
                    PermissionPrompt(
                        scope.async {
                            // A handler that throws reads as unavailable.
                            suspendGuard("request the $permission permission") {
                                host.requestPermission(flow.activity, permission)
                            } ?: FlowPermissionResult.UNAVAILABLE
                        },
                    )
                }.also { it.waiting++ }
            }
            try {
                prompt.answer.await()
            } finally {
                withContext(NonCancellable + mainDispatcher) {
                    prompt.waiting--
                    if (prompt.waiting == 0 && permissionPrompts[permission] === prompt) {
                        permissionPrompts.remove(permission)
                        prompt.answer.cancel()
                    }
                }
            }
        }
        flow.permissionAnswered(permission, result.wireName)
        flow.post(
            FlowEnvelope.successResponse(
                "requestPermission",
                requestId,
                JSONObject().put("result", result.wireName),
            ),
        )
    }

    private suspend fun runAction(flow: PresentedFlow, envelope: FlowInboundEnvelope) {
        val request = envelope.requestId ?: return
        if (!flow.requests.add(request)) return
        // A signed flow's checkout starts only from the end user's own press on it, which the
        // renderer reports before the message; a timer, gesture, reply or restored state is none.
        val pressed = flow.pressedRequests.remove(request)
        if (!flow.acting.compareAndSet(false, true)) {
            flow.reply(StoreStatus.REFUSED, request, "ACTION_BUSY")
            return
        }
        try {
            when {
                flow.display.journalScope != null && !pressed -> flow.reply(StoreStatus.REFUSED, request, "NOT_AUTHORIZED")
                envelope.type == "purchase" -> runPurchase(flow, envelope, request)
                else -> runRestore(flow, envelope, request)
            }
        } finally {
            flow.acting.set(false)
            // Withdrawn meanwhile: what the store answered was told first.
            endIfWithdrawn(flow)
        }
    }

    /** Whether [flow] may still start a purchase: it is on screen and its package was not withdrawn. */
    private fun maySell(flow: PresentedFlow): Boolean =
        active.get() === flow && !flow.ended.get() && flow.display.allowed()

    private suspend fun runPurchase(flow: PresentedFlow, envelope: FlowInboundEnvelope, request: String) {
        // Whoever is signed in at the press buys, at the terms the flow showed them.
        val buyer = host.owner()
        if (buyer == null || !flow.foreground || !flow.drawn.isCompleted || !maySell(flow) ||
            flow.revision != envelope.payload.opt("commerceRevision")
        ) {
            flow.reply(StoreStatus.REFUSED, request, "NOT_AUTHORIZED")
            return
        }
        val id = envelope.payload.getString("productId")
        val offer = envelope.payload.opt("offerId") as? String
        val shown = findFlowProduct(flow.products, id)
        if (shown == null || offer != null && (offer.isBlank() || shown.offers.none { it.id == offer })) {
            flow.reply(StoreStatus.UNAVAILABLE, request, "OFFER_UNAVAILABLE")
            return
        }
        flow.reply(StoreStatus.BUYING, request, product = id)
        val fresh = try {
            host.products()
        } catch (error: Exception) {
            currentCoroutineContext().ensureActive()
            onWarning("The purchase in the flow for \"${flow.location}\" failed: ${error.message}")
            flow.reply(StoreStatus.UNAVAILABLE, request)
            return
        }
        val product = findFlowProduct(fresh, id)
        if (product == null || !product.matchesQuote(shown) || host.owner() != buyer) {
            flow.reply(StoreStatus.CHANGED, request)
            synchronized(flow) {
                // One the store no longer has is not offered again at the price it had.
                flow.products = flow.reference.productIds.mapNotNull { sold ->
                    findFlowProduct(fresh, sold) ?: findFlowProduct(flow.products, sold)?.takeIf { it != shown }
                }
                publishProducts(flow)
            }
            return
        }
        if (!maySell(flow)) {
            flow.reply(StoreStatus.REFUSED, request, "NOT_AUTHORIZED")
            return
        }
        val (result, reason) = callStore(flow, product, offer)
        if (flow.ended.get()) return
        val ends = endsFlow(flow, envelope)
        if (result == StoreStatus.PURCHASED && !ends) refreshProducts(flow)
        flow.reply(result, request, reason, product.slug, locked = false)
        when (result) {
            StoreStatus.PURCHASED -> {
                flow.post(FlowEnvelope.successResponse("purchase", request, JSONObject().put("productId", product.slug)))
                if (!ends) return
                flow.forgetAnswers()
                flow.end(Result.success(FlowResult(FlowResult.PURCHASED, flow.output, product.slug)), FlowEnding.PURCHASE)
            }
            // The runtime sells nothing more until the next products; the message stays.
            StoreStatus.PENDING, StoreStatus.UNCERTAIN -> synchronized(flow) { publishProducts(flow) }
            else -> Unit
        }
    }

    /**
     * Buys [product] and returns how it came out, in the words the flow hears. What the store's
     * purchase returns settles it: nothing read afterwards, of the sync, the person's access or who
     * is signed in, turns a payment into anything else.
     */
    private suspend fun callStore(flow: PresentedFlow, product: VoidhashProduct, offer: String?): Pair<StoreStatus, String?> {
        if (!checkout.compareAndSet(false, true)) return StoreStatus.REFUSED to "ACTION_BUSY"
        try {
            return when (host.checkout(product, offer, flow.flowContext)) {
                is VoidhashPurchaseResult.Purchased -> StoreStatus.PURCHASED to null
                VoidhashPurchaseResult.Pending -> StoreStatus.PENDING to null
                VoidhashPurchaseResult.Cancelled -> StoreStatus.CANCELLED to null
                VoidhashPurchaseResult.Disabled -> StoreStatus.FAILURE to "CONFIGURATION_MISSING"
            }
        } catch (error: CancellationException) {
            throw error
        } catch (error: Exception) {
            val code = (error as? VoidhashException)?.code
            val named = (error as? VoidhashPurchaseException)?.reason?.wireName
            val result = when (code) {
                "USER_CANCELLED" -> StoreStatus.CANCELLED
                "PURCHASE_PENDING" -> StoreStatus.PENDING
                "READ_ONLY_PURCHASE_NOT_ALLOWED", "OFFER_UNAVAILABLE", "INVALID_PRODUCT_ID", "SKU_NOT_FOUND",
                "PURCHASE_IN_PROGRESS", "SUBSCRIPTION_ALREADY_ACTIVE", "ITEM_ALREADY_OWNED" -> StoreStatus.FAILURE
                // Failed only when nothing was bought for certain; else the person may have paid.
                else -> {
                    val nothingBought = named != null || (error as? VoidhashException)?.nothingBought == true
                    if (nothingBought) StoreStatus.FAILURE else StoreStatus.UNCERTAIN
                }
            }
            if (result == StoreStatus.FAILURE || result == StoreStatus.UNCERTAIN) {
                onWarning("The purchase in the flow for \"${flow.location}\" failed: ${error.message}")
            }
            return result to (named ?: code)
        } finally {
            checkout.set(false)
        }
    }

    /**
     * Restores whatever the store has for this person. It needs no more than the press: not the
     * store's prices, nor a package that is still served.
     */
    private suspend fun runRestore(flow: PresentedFlow, envelope: FlowInboundEnvelope, request: String) {
        flow.reply(StoreStatus.RESTORING, request)
        val restored = try {
            restoredAccess(flow, host.restorePurchases()) ?: return
        } catch (error: CancellationException) {
            throw error
        } catch (error: Exception) {
            val code = (error as? VoidhashException)?.code
            val cancelled = code == "USER_CANCELLED"
            if (!cancelled && !flow.ended.get()) {
                onWarning("The restore in the flow for \"${flow.location}\" failed: ${error.message}")
            }
            flow.reply(if (cancelled) StoreStatus.CANCELLED else StoreStatus.UNREADABLE, request, code)
            return
        }
        if (!restored) {
            flow.reply(StoreStatus.EMPTY, request)
            return
        }
        val ends = endsFlow(flow, envelope)
        if (!ends) refreshProducts(flow)
        flow.reply(StoreStatus.RESTORED, request, locked = false)
        flow.post(FlowEnvelope.successResponse("restore", request))
        if (!ends) return
        flow.forgetAnswers()
        flow.end(Result.success(FlowResult(FlowResult.RESTORED, flow.output)), FlowEnding.RESTORE)
    }

    /**
     * Whether the person holds an active entitlement grant after [restore]; `null` when the flow
     * ended before that was known, and is not answered.
     *
     * The first read is the one the restore made. A restore that sent Voidhash no purchase has
     * nothing more to wait for. One that sent purchases Voidhash accepted may see the grant a
     * moment later: the follow-up reads after a purchase are waited for, while the flow shows its
     * restoring state, until one shows a grant. The wait ends with the flow. Throws when the
     * person could not be read, by the restore or by the last follow-up: then nothing says there
     * was nothing to restore. A backend that answers it has no person says the user has no access,
     * as a person without a grant does.
     */
    private suspend fun restoredAccess(flow: PresentedFlow, restore: RestoreOutcome): Boolean? {
        val refreshes = restore.refreshes
        if (restore.submitted == 0 || refreshes == null || refreshes.later.isEmpty()) {
            return holdsGrant(refreshes?.now)
        }
        if (refreshes.now != null && holdsGrant(refreshes.now)) return true
        val wait = flow.handlers.async {
            for ((index, later) in refreshes.later.withIndex()) {
                val read = try {
                    later.await()
                } catch (error: CancellationException) {
                    // The client's scope went away under a flow that is still there.
                    currentCoroutineContext().ensureActive()
                    null
                }
                // A follow-up that failed leaves the next one to answer.
                if (index < refreshes.later.lastIndex && read?.person == null) continue
                if (holdsGrant(read)) return@async true
            }
            false
        }
        return try {
            wait.await()
        } catch (error: CancellationException) {
            // The flow ended while waiting.
            currentCoroutineContext().ensureActive()
            null
        }
    }

    /**
     * Whether [read], the backend's answer about the person, shows an active entitlement grant;
     * no person is no grant. Throws when there is no answer: a restore cannot be told to have
     * found nothing.
     */
    private fun holdsGrant(read: PersonRefresh?): Boolean {
        read ?: throw VoidhashException(
            "NETWORK_ERROR",
            "The restore went through, but Voidhash could not be asked whether it gave access",
        )
        return read.person?.entitlementGrants.orEmpty().any { it.isActive }
    }

    private suspend fun refreshProducts(flow: PresentedFlow) {
        flow.productRefresh?.cancel()
        val refresh = flow.handlers.launch { loadProducts(flow) }
        flow.productRefresh = refresh
        withTimeoutOrNull(PRODUCT_REFRESH_WAIT_MS) { refresh.join() }
    }

    /**
     * Sends the flow the store's products as they are now, first of all those looked up while its
     * package loaded. A store that fails, or answers with none of them, changes no price the flow
     * has, and a product the store leaves out keeps the one the flow had.
     */
    private suspend fun loadProducts(flow: PresentedFlow) {
        val products = try {
            val lookup = flow.productLookup
            flow.productLookup = null
            if (lookup == null) host.products() else lookup.await().getOrThrow()
        } catch (error: Exception) {
            currentCoroutineContext().ensureActive()
            if (flow.ended.get()) return
            onWarning(
                if (flow.products.isEmpty()) {
                    "The flow for \"${flow.location}\" has no prices: the store could not load them: ${error.message}"
                } else {
                    "The flow for \"${flow.location}\" keeps the products it had: they could not be read again: ${error.message}"
                },
            )
            if (flow.products.isEmpty()) synchronized(flow) { publishProducts(flow) }
            return
        }
        currentCoroutineContext().ensureActive()
        if (flow.ended.get()) return
        synchronized(flow) {
            flow.products = flow.reference.productIds.mapNotNull {
                findFlowProduct(products, it) ?: findFlowProduct(flow.products, it)
            }
            publishProducts(flow)
        }
    }

    private fun publishProducts(flow: PresentedFlow) {
        flow.revision = UUID.randomUUID().toString()
        flow.storeStatus = if (flow.products.isEmpty()) StoreStatus.UNAVAILABLE else StoreStatus.READY
        val config = buildFlowRuntimeConfig(flow.reference.productIds, flow.products, locale)
        val snapshot = flow.snapshot(JSONObject().put("products", config.toJson().getJSONArray("products")))
        flow.post(FlowEnvelope.envelope("products", null, snapshot))
    }

    /**
     * Whether a successful purchase or restore ends the flow: as the action says
     * (`endsFlow`, flow packages from ABI 11), or else as the flow does.
     */
    private fun endsFlow(flow: PresentedFlow, envelope: FlowInboundEnvelope): Boolean =
        (envelope.payload.opt("endsFlow") as? Boolean) ?: flow.reference.shouldEndFlowOnPurchase

    /** Runs host code, which must not break message handling by throwing. */
    private fun <T> guard(context: String, block: () -> T): T? =
        try {
            block()
        } catch (error: Exception) {
            onWarning("Failed to $context: ${error.message}")
            null
        }

    private suspend fun <T> suspendGuard(context: String, block: suspend () -> T): T? =
        try {
            block()
        } catch (error: CancellationException) {
            throw error
        } catch (error: Exception) {
            onWarning("Failed to $context: ${error.message}")
            null
        }

    private fun onMain(block: () -> Unit) {
        if (mainDispatcher.isDispatchNeeded(EmptyCoroutineContext)) {
            mainDispatcher.dispatch(EmptyCoroutineContext, Runnable(block))
        } else {
            block()
        }
    }

    /** One presentation, across the renderer sessions that show it. */
    private inner class PresentedFlow(
        /** The activity the flow is shown above: the one it was presented from, or its recreation. */
        @Volatile var activity: Activity,
        val location: String,
        /** The paywall a purchase from this flow names; `null` when the server sent no showing. */
        val flowContext: PurchaseFlowContext?,
        val reference: FlowPackageReference,
        val display: FlowDisplay,
        val stateKey: String,
        /** The flow package, for a session presented again. */
        private val bytes: ByteArray,
        /** The inputs the app passes the flow, as of its last change; read and replaced under the flow's lock. */
        @Volatile var input: Map<String, Any>,
        /** The app's handlers of the actions the flow may call, by name. */
        val actions: Map<String, FlowActionHandler>,
        /** What the presentation reports to analytics; it outlives a recreated activity. */
        val report: FlowPresentationReport,
        products: List<VoidhashProduct>,
        /** The store's answer about the products, while it had not come before the flow was shown. */
        @Volatile var productLookup: Deferred<Result<List<VoidhashProduct>>>?,
    ) : Application.ActivityLifecycleCallbacks {
        val result = CompletableDeferred<FlowResult>()

        /** The addresses written in the flow, which open without the app listing them. */
        val links: Set<String> by lazy { FlowPackageLinks.of(bytes) }

        /** The flow's outputs as it last reported them. */
        @Volatile
        var output: Map<String, Any> = emptyMap()

        /** Runs the app's action handlers; cancelled when the flow ends. */
        val handlers = CoroutineScope(scope.coroutineContext + SupervisorJob(scope.coroutineContext[Job]))
        val ended = AtomicBoolean(false)
        /** Completed by the first displayed, configured frame or by termination. */
        val drawn = CompletableDeferred<Unit>()
        /** Whether the flow, not seen yet, is on the display under a window that has the focus. */
        val behind = MutableStateFlow(false)
        val configured = AtomicBoolean(false)
        val requests = ConcurrentHashMap.newKeySet<String>()
        /** Checkout request ids the renderer reported as following a fresh press, not yet run. */
        val pressedRequests = ConcurrentHashMap.newKeySet<String>()
        /** Set while a purchase or restore of the flow runs. */
        val acting = AtomicBoolean()
        @Volatile var foreground = true
        @Volatile var revision = UUID.randomUUID().toString()
        @Volatile var storeStatus = if (reference.productIds.isEmpty() || products.isNotEmpty()) StoreStatus.READY else StoreStatus.LOADING

        fun snapshot(payload: JSONObject): JSONObject = payload
            .put("liveFeedback", liveFeedback)
            .put("commerceRevision", revision).put("storeStatus", storeStatus.wire).put("locked", false)
            .put("quotes", JSONArray(products.flatMap { it.flowQuotes(words) }))

        fun reply(
            status: StoreStatus, request: String?, reason: String? = null, product: String? = null, locked: Boolean? = null,
        ) {
            status(FlowEnvelope.statusMessage(status.wire, request, product, reason = reason, locked = locked))
        }

        /** What runs on the main thread once the presentation ended; see [whenEnded]. */
        private val endWatchers = CopyOnWriteArrayList<() -> Unit>()

        /** Runs [action] on the main thread once the presentation ended, at once if it has; returns what stops waiting. */
        fun whenEnded(action: () -> Unit): () -> Unit {
            endWatchers.add(action)
            // Ended meanwhile, its end may have run the watchers before this one was added.
            if (ended.get() && endWatchers.remove(action)) onMain(action)
            return { endWatchers.remove(action) }
        }

        /** Whether a runtime of this presentation reported `ready` before. */
        val readied = AtomicBoolean(false)

        /** The image URLs and pins of the package being presented. */
        val manifest by lazy { FlowPackageImages.of(bytes) }

        /** The words for how long a plan or an offer runs, in the language the flow shows. */
        private val words by lazy { FlowPeriodWords.of(locale, FlowPackageLanguages.of(bytes)) }

        /** The latest product snapshot, empty while the first lookup runs. */
        @Volatile
        var products: List<VoidhashProduct> = products

        /**
         * The permission statuses the flow was last told, by name: read for each `configure`,
         * set by each answer, and read again whenever its activity resumes.
         */
        @Volatile
        var permissions: Map<String, String> = emptyMap()

        /** Reads the products again after the last purchase or restore; see [refreshProducts]. */
        @Volatile
        var productRefresh: Job? = null

        /** Whose saved answers the flow reads and writes; `null` before it is configured, and once someone else took over. */
        @Volatile
        private var keeper: String? = null

        /** The answers as the runtime last reported them, or as they were saved before. Opaque: the runtime's own record. */
        @Volatile
        private var answers: JSONObject? = null

        /** What runs the flow, while the activity is recreated and no view shows it. Main thread. */
        private var retained: Closeable? = null

        /**
         * Main thread. From a recreation until the new runtime is configured: what is posted
         * meanwhile, such as the app's answer to a call, waits in [held] for the configuration.
         */
        private var awaitingConfiguration = false

        /** Main thread. What was posted while no configured session showed the flow. */
        private val held = ArrayList<String>()

        /** The answers a runtime starts with: this presentation's own, else those of an earlier one. */
        fun answers(): JSONObject? {
            answers?.let { return it }
            val person = host.person()
            keeper = person
            return guard("load the flow state") { host.loadState(person, stateKey) }.also { answers = it }
        }

        /**
         * Keeps what the runtime reported in a `state`: the outputs for an ending that reports
         * none itself (a purchase, a restore, a dismissal), the answers for the next presentation.
         */
        fun keep(state: JSONObject) {
            state.optJSONObject("output")?.let { output = it.toFlowValues() }
            val reported = state.optJSONObject("variables") ?: return
            answers = reported
            val person = keeper ?: return
            guard("save the flow state") { host.saveState(person, stateKey, reported) }
        }

        /** The flow is done: the next presentation starts afresh. */
        fun forgetAnswers() {
            val person = keeper ?: return
            keeper = null
            guard("clear the flow state") { host.clearState(person, stateKey) }
        }

        /**
         * The identity changed from [previous] to [person] under the open flow, which keeps its
         * answers. They are saved for [person] when it is the [same] person, who signed in; for
         * anyone else, or for nobody, they are saved no more.
         */
        fun personChanged(previous: String, person: String, same: Boolean) {
            if (keeper != previous) return
            keeper = person.takeIf { same }
            guard("move the flow state") {
                host.clearState(previous, stateKey)
                if (same) answers?.let { host.saveState(person, stateKey, it) }
            }
        }

        /** Touched on the main thread only, like everything below. */
        var session: FlowRendererSession? = null

        /**
         * Whether the screen the flow shows now is one of [FlowPackageReference.screensWithoutExit],
         * on which the renderer draws its own close button. A flow starts on its first screen,
         * which the runtime does not report, so it starts as that screen's; a runtime presented
         * again after a recreation is restored where the end user was, which it does not report
         * either, so it keeps the screen reported last.
         */
        private var showsFallbackClose = 0 in reference.screensWithoutExit

        /**
         * The flow shows its screen [index] now: the renderer's close button shows on a screen
         * without a way out and hides on any other. The renderer is told of every screen
         * reported, the same or not, since it answers a press of its button until the flow does.
         * A screen reported before the session exists is shown once it does ([showFallbackCloseIn]).
         */
        fun screenShown(index: Int) {
            showsFallbackClose = index in reference.screensWithoutExit
            session?.let { current -> showFallbackCloseIn(current) }
        }

        /** Tells [presented], a session just shown, whether the flow's current screen needs the close button. */
        fun showFallbackCloseIn(presented: FlowRendererSession) {
            val shows = showsFallbackClose
            guard("show the flow's close button") { presented.showFallbackClose(shows) }
        }

        /** The renderer's host of the session on screen. */
        var attachment = Attachment()
            private set

        /** The last status the flow was told, which a session presented again starts with. */
        private var lastStatus: String? = null

        /** Whether a configured session showing the flow received [lastStatus]. */
        private var lastStatusDelivered = false

        /** Whether [activity] is being recreated and the flow waits for its successor. */
        private var recreating = false

        /** The recreated activity, between its creation and its start. */
        private var successor: Activity? = null

        /** Ends the flow when no successor of [activity] starts in time. */
        private var recreationDeadline: Job? = null

        /** Where the activity callbacks are registered while the flow is on screen. */
        private var application: Application? = null

        /**
         * Delivers [message] to the flow, after every message posted before it. While the activity
         * is recreated it waits for the next session, such as the app's answer to a call.
         */
        fun post(message: String) = onMain {
            val current = session
            when {
                ended.get() -> Unit
                recreating || awaitingConfiguration -> held.add(message)
                current != null -> current.postMessage(message)
            }
        }

        /**
         * Delivers the `configure` [message] to the session showing the flow, never held, then,
         * for a runtime created anew ([replay]) or after a recreation, what it has not had yet.
         */
        fun configureWith(message: String, replay: Boolean) = onMain {
            val current = session ?: return@onMain
            current.postMessage(message)
            val recreated = awaitingConfiguration
            awaitingConfiguration = false
            if (replay || recreated) replayTo(current, anew = true)
        }

        /**
         * Main thread. The last status, when no session had it or a runtime created [anew] has to
         * learn that a purchase or restore still runs (a result it was told already would show
         * again), then what was posted while no session showed the flow.
         */
        private fun replayTo(current: FlowRendererSession, anew: Boolean) {
            lastStatus?.takeIf { !lastStatusDelivered || (anew && isProgress(it)) }?.let { status ->
                current.postMessage(status)
                lastStatusDelivered = true
            }
            held.forEach(current::postMessage)
            held.clear()
        }

        /** [post] for a `status`, which is kept for a session presented again. */
        fun status(message: String) = onMain {
            lastStatus = message
            val current = session.takeUnless { recreating || awaitingConfiguration }
            current?.postMessage(message)
            lastStatusDelivered = current != null
        }

        /**
         * Main thread, right after the flow was shown and before its window can draw: its first
         * frame then has the prices, or says that they load, and the answers saved before.
         */
        fun configureFirst(permissions: Map<String, String>) {
            if (configured.compareAndSet(false, true)) configure(this, permissions, requestId = null)
        }

        /** Main thread. Whether what runs the flow is being taken down, when it reports its last answers. */
        private var leaving = false

        /** Ends the presentation as dismissed, with the outputs the flow reported until it left; [ending] says how. */
        fun dismiss(ending: FlowEnding) = end(ending) { Result.success(FlowResult(FlowResult.DISMISSED, output)) }

        /**
         * Ends the presentation with [outcome] and removes it from the screen, reporting [ending];
         * later calls do nothing.
         */
        fun end(outcome: Result<FlowResult>, ending: FlowEnding) = end(ending) { outcome }

        /**
         * The caller hears [outcome], which is read once the flow left the screen: a flow that did
         * not end itself reports what changed since its last report as it leaves.
         */
        private fun end(ending: FlowEnding, outcome: () -> Result<FlowResult>) {
            if (!ended.compareAndSet(false, true)) return
            drawn.complete(Unit)
            report.ended(ending)
            // Before it stops being the active one, so a change of person never misses it.
            parting.add(this)
            active.compareAndSet(this, null)
            handlers.cancel()
            onMain {
                application?.unregisterActivityLifecycleCallbacks(this)
                application = null
                recreationDeadline?.cancel()
                recreationDeadline = null
                successor = null
                held.clear()
                val presented = session
                session = null
                leaving = true
                try {
                    presented?.dismiss()
                    retained?.close()
                } finally {
                    leaving = false
                    parting.remove(this)
                    retained = null
                    outcome().fold(result::complete, result::completeExceptionally)
                }
                // Each once, whoever got to it first: one added as it ended runs it itself.
                for (watcher in endWatchers) if (endWatchers.remove(watcher)) watcher()
            }
        }

        /** Main thread. Watches [activity], to show the flow again when it is recreated. */
        fun followActivity() {
            application = activity.application?.also { it.registerActivityLifecycleCallbacks(this) }
        }

        /**
         * Main thread. Takes the session off the destroyed [activity] without ending the flow:
         * whatever the session still reports, its dismissal included, is no longer the flow's.
         */
        private fun awaitRecreation() {
            if (recreating) return
            recreating = true
            awaitingConfiguration = true
            attachment.detached = true
            val presented = session
            session = null
            // A renderer dismisses a session whose activity went away by itself; one that has
            // not yet must not keep a window on the destroyed activity.
            presented?.dismiss()
            // Without a successor to show the flow above, its caller must not wait for good.
            recreationDeadline = scope.launch {
                delay(RECREATION_WAIT_MS)
                onMain { if (recreating) dismiss(FlowEnding.APP) }
            }
        }

        /** Main thread. Shows the flow again above [recreated]. */
        private fun presentAgain(recreated: Activity) {
            recreating = false
            recreationDeadline?.cancel()
            recreationDeadline = null
            if (ended.get()) return
            activity = recreated
            guard("report the recreated activity") { onActivityChanged(recreated) }
            val next = Attachment()
            attachment = next
            if (!next.canDisplay()) {
                end(failed(FlowFailure.UNAVAILABLE, "The flow is no longer available"), FlowEnding.ERROR)
                return
            }
            val hadRuntime = retained != null
            val presented = try {
                renderer.present(recreated, bytes, reference, next)
            } catch (error: Exception) {
                end(
                    failed(
                        FlowFailure.PRESENTATION_FAILED,
                        "The flow could not be presented again after its activity was recreated: ${error.message}",
                    ),
                    FlowEnding.ERROR,
                )
                return
            }
            // Left when this renderer did not take it.
            val goesOn = hadRuntime && retained == null
            retained?.close()
            retained = null
            // Ended while the renderer was presenting, as in `show`: its window must not stay.
            if (ended.get()) {
                presented.dismiss()
                return
            }
            session = presented
            if (goesOn) {
                awaitingConfiguration = false
                showFallbackCloseIn(presented)
                replayTo(presented, anew = false)
            } else {
                // A runtime created anew starts on the first screen, and is configured on its `ready`.
                screenShown(0)
            }
        }

        override fun onActivityDestroyed(destroyed: Activity) {
            if (ended.get()) return
            when {
                // Created to replace the flow's activity and gone before it started, as one that
                // finishes in `onCreate` is: there is nothing to show the flow above.
                destroyed === successor -> dismiss(FlowEnding.APP)
                destroyed !== activity -> Unit
                destroyed.isChangingConfigurations -> awaitRecreation()
                // Gone for good. Ended here rather than by the renderer's dismissal alone, which
                // a renderer that keeps no watch on its activity never reports.
                !recreating -> dismiss(FlowEnding.APP)
            }
        }

        // Android creates the successor of an activity it recreates right after destroying it.
        override fun onActivityCreated(created: Activity, savedInstanceState: Bundle?) {
            if (recreating && successor == null && created !== activity && created.javaClass == activity.javaClass) {
                successor = created
            }
        }

        // Shown once the activity is started, as Android shows an activity's own dialogs again.
        override fun onActivityStarted(started: Activity) {
            if (started !== successor) return
            successor = null
            presentAgain(started)
        }

        // Back from the system settings, where the user may have changed a permission, or from
        // the permission prompt: the flow hears the statuses that changed.
        override fun onActivityResumed(activity: Activity) {
            if (activity !== this.activity || ended.get()) return
            foreground = true
            if (permissions.isEmpty()) return
            handlers.launch {
                val now = permissionStatuses(activity)
                val changed = now.filter { (name, status) -> permissions[name] != status }
                if (changed.isEmpty()) return@launch
                permissions = permissions + changed
                post(FlowEnvelope.permissionsContext(changed))
            }
        }

        /** Records the answer to a request for [permission] as its status from now on. */
        fun permissionAnswered(permission: String, status: String) {
            permissions = permissions + (permission to status)
        }


        override fun onActivityPaused(activity: Activity) {
            if (activity === this.activity) foreground = false
        }

        override fun onActivityStopped(activity: Activity) {}

        override fun onActivitySaveInstanceState(activity: Activity, outState: Bundle) {}

        /** The renderer's host for one session of the flow. */
        inner class Attachment : FlowRendererHost, FlowPresentationGrant {
            /** Set once the session's activity is being recreated; main thread only. */
            var detached = false

            override fun canDisplay(): Boolean = !detached && !ended.get() && display.allowed()

            override fun isForeground(): Boolean = foreground && !detached && !ended.get()

            override val journalScope: String? get() = display.journalScope

            override val endpoints: List<String> get() = APPROVED_KINDS + actions.keys.sorted()

            override fun pressed(requestId: String) {
                if (!detached && !ended.get()) pressedRequests.add(requestId)
            }

            override fun displayedBehind(displayed: Boolean) {
                if (canDisplay()) behind.value = displayed
            }

            override fun retain(runtime: Closeable): Boolean {
                if (ended.get() || !activity.isChangingConfigurations) return false
                retained = runtime
                return true
            }

            override fun takeRetained(): Closeable? = retained.also { retained = null }

            override fun onMessage(message: String) {
                if (!ended.get()) {
                    if (!detached) handle(this@PresentedFlow, message)
                    return
                }
                if (!leaving) return
                // Only the last answers count now. They are saved unless the flow was done.
                val last = try {
                    FlowEnvelope.parse(message)
                } catch (_: FlowEnvelopeParseException) {
                    return
                }
                if (last.type == "state") keep(last.payload)
            }

            override fun onWarning(message: String) {
                this@FlowCoordinator.onWarning("Flow for \"$location\": $message")
            }

            override fun onFailure(message: String) {
                if (detached || ended.get()) return
                if (!drawn.isCompleted && display.allowed()) display.quarantine()
                this@FlowCoordinator.onWarning("Flow for \"$location\" failed: $message")
                end(failed(FlowFailure.PRESENTATION_FAILED, message), FlowEnding.ERROR)
            }

            override fun loadImage(url: String, onResult: (Result<ByteArray>) -> Unit): Boolean {
                val load = loadImage ?: return false
                val job = scope.launch {
                    val result = try {
                        if (url !in manifest.urls) throw FlowImageMismatchException()
                        Result.success(load(url, manifest.sha256[url]))
                    } catch (error: CancellationException) {
                        throw error
                    } catch (error: FlowImageMismatchException) {
                        if (refusedImages.add("${reference.sha256}\n$url")) report.imageIntegrityFailed(url)
                        Result.failure(error)
                    } catch (error: Exception) {
                        // An image that cannot be had is the renderer's warning, never the flow's failure.
                        Result.failure(error)
                    }
                    onMain { onResult(result) }
                }
                (onResult as? FlowImageReply)?.job = job
                return true
            }

            override fun onImageRejected(url: String) {
                scope.launch { suspendGuard("discard an image the renderer could not use") { discardImage(url) } }
            }

            override fun onDismiss() {
                if (detached) return
                // A renderer may report the dismissal before the coordinator hears of the
                // destroyed activity. Dismissed under an activity that is being recreated, the
                // session was not left by the user: the flow waits for the recreated activity.
                if (!ended.get() && activity.isChangingConfigurations) return awaitRecreation()
                session = null
                // Left by the end user, unless its activity is going away: then the app or the
                // system took the window.
                dismiss(if (activity.isFinishing || activity.isDestroyed) FlowEnding.APP else FlowEnding.SYSTEM)
            }
        }
    }
}

private fun failed(reason: FlowFailure, message: String): Result<FlowResult> =
    Result.failure(FlowException(reason, message))

/** A JSON object as Kotlin values: nested objects become maps, arrays lists, `null` null. */
private fun JSONObject?.toMap(): Map<String, Any?> {
    if (this == null) return emptyMap()
    return keys().asSequence().associateWith { key -> get(key).toKotlin() }
}

private fun Any?.toKotlin(): Any? = when (this) {
    JSONObject.NULL, null -> null
    is JSONObject -> toMap()
    is JSONArray -> (0 until length()).map { get(it).toKotlin() }
    else -> this
}

/**
 * What a flow sent by name, as the app reads it: strings, booleans, numbers as [Double] and
 * lists as [List] of [String]. A flow sends nothing else; anything else is left out.
 */
private fun JSONObject?.toFlowValues(): Map<String, Any> {
    if (this == null) return emptyMap()
    val values = LinkedHashMap<String, Any>()
    for (name in keys()) {
        when (val value = get(name)) {
            is String, is Boolean -> values[name] = value
            is Number -> values[name] = value.toDouble()
            is JSONArray -> {
                val strings = (0 until value.length()).map { value.get(it) }
                if (strings.all { it is String }) values[name] = strings.filterIsInstance<String>()
            }
        }
    }
    return values
}

/**
 * The kind tokens approving every link, event and attribute a flow declares; app actions are
 * approved by name after them.
 */
internal val APPROVED_KINDS = listOf("\$links", "\$events", "\$attributes")

/** Whether the `status` envelope [message] says a purchase or restore still runs. */
private fun isProgress(message: String): Boolean =
    runCatching { JSONObject(message).getJSONObject("payload").optString("status") }
        .getOrNull() in setOf("buying", "purchasing", "restoring")

