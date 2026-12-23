package com.voidhash.sdk.flows

import android.app.Activity
import android.app.AlertDialog
import android.content.DialogInterface
import android.graphics.Color
import android.graphics.Typeface
import android.graphics.drawable.GradientDrawable
import android.os.Build
import android.text.InputType
import android.view.Gravity
import android.view.ViewGroup.LayoutParams.WRAP_CONTENT
import android.view.WindowInsets
import android.widget.EditText
import android.widget.FrameLayout
import android.widget.LinearLayout
import android.widget.ScrollView
import android.widget.TextView
import android.widget.Toast
import com.voidhash.sdk.VoidhashHostApi
import kotlinx.coroutines.CancellationException
import kotlinx.coroutines.CoroutineScope
import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.Job
import kotlinx.coroutines.SupervisorJob
import kotlinx.coroutines.cancel
import kotlinx.coroutines.plus
import kotlinx.coroutines.launch
import org.json.JSONArray
import org.json.JSONObject
import java.io.File
import java.util.UUID

/** The native renderer mounts controls above a preview, including on a hard paywall. */
@VoidhashHostApi
interface FlowPreviewHost : FlowRendererHost {
    fun attachControls(container: FrameLayout, holdClock: (Boolean) -> Unit)
}

/** One foreground device preview. Only this object and the current renderer have access to its UI. */
internal class PreviewWindow(
    private val activity: Activity,
    private val scope: CoroutineScope,
    private val images: FlowImageStore,
    private val close: () -> Unit,
) {
    private var dialog: AlertDialog? = null
    private var running: Run? = null
    private var withdrawn = false
    private val density = activity.resources.displayMetrics.density
    /** The temporary attempt journals of preview runs; one preview runs at a time. */
    private val journals = File(activity.cacheDir, "voidhash-preview-journal").also { it.deleteRecursively() }
    private fun dp(value: Int) = (value * density).toInt()

    private fun panel(title: String, message: String): AlertDialog.Builder {
        dismiss()
        return AlertDialog.Builder(activity)
            .setTitle(title).setMessage(message)
            .setNegativeButton("Exit preview") { _, _ -> close() }
            .setOnCancelListener { close() }
    }

    fun waiting(code: String? = null) {
        val panel = panel("Preview on device", if (code == null) "Connecting to Studio…"
            else "In Studio, choose Preview on device and enter this code within two minutes. Keep this screen open.")
        if (code != null) {
            panel.setView(TextView(activity).apply {
                text = code.chunked(3).joinToString(" ")
                contentDescription = code.toList().joinToString(" ")
                typeface = Typeface.MONOSPACE
                textSize = 34f
                gravity = Gravity.CENTER
                setPadding(0, dp(18), 0, dp(14))
            })
        }
        dialog = panel.show()
    }

    fun loading(build: PreviewBuild) {
        withdrawn = false
        dialog = panel("Loading preview", "${build.name} · Build ${build.number}").show()
    }

    fun withdrawn() {
        if (withdrawn) return
        withdrawn = true
        dialog = panel("Build withdrawn", "Send another build from Studio to continue.").show()
    }

    fun unavailable() {
        dialog = panel("Couldn’t open this build", "Check your network and SDK version, then send another build from Studio.").show()
    }

    fun refused() {
        dialog = panel(
            "Couldn’t check this build",
            "This build couldn’t be confirmed as sent to this device. Send it again from Studio.",
        ).show()
    }

    fun ended(title: String, message: String, again: () -> Unit) {
        dialog = panel(title, message).setPositiveButton("Get new code") { _, _ -> again() }.show()
    }

    fun dismiss() {
        dialog?.dismiss()
        dialog = null
        val old = running
        running = null
        old?.imageLoads?.cancel()
        old?.session?.dismiss()
        old?.discardJournal()
    }

    fun show(build: PreviewBuild, bytes: ByteArray, renderer: FlowRenderer) {
        val inputs = JSONObject()
        build.fields.forEach { inputs.put(it.name, it.initial) }
        Run(build, bytes, renderer, inputs).start()
    }

    @OptIn(VoidhashHostApi::class)
    private inner class Run(
        val build: PreviewBuild,
        val bytes: ByteArray,
        val renderer: FlowRenderer,
        val inputs: JSONObject,
    ) : FlowPreviewHost, FlowPresentationGrant, PreviewControls {
        val imageLoads = scope + SupervisorJob(scope.coroutineContext[Job])
        var session: FlowRendererSession? = null
        private val simulation = PreviewSimulation(build, inputs, this)
        private val manifest = FlowPackageImages.of(bytes)
        private var hold: ((Boolean) -> Unit)? = null
        private var readied = false

        /**
         * A signed-format draft runs with an attempt journal of its own: a scope no delivered
         * flow has (a fresh subject generation, the build as the release) in a temporary
         * directory removed when the run ends. Its checkouts stay simulated.
         */
        override val journalDirectory = File(journals, UUID.randomUUID().toString())

        override val journalScope: String? =
            if (build.reference.abiVersion < FlowEngineCapabilities.DELIVERED_PACKAGE_ABI) null
            else JSONArray(listOf("preview", "preview", "preview", UUID.randomUUID().toString(), build.id)).toString()

        override val endpoints: List<String> = APPROVED_KINDS + build.replies.keys.sorted()

        override fun pressed(requestId: String) {}

        fun discardJournal() {
            journalDirectory.deleteRecursively()
        }

        fun start() {
            dismiss()
            running = this
            try {
                session = renderer.present(activity, bytes, build.reference, this)
                when {
                    running !== this -> {
                        session?.dismiss()
                        discardJournal()
                    }
                    // Never leave a tester on a hard paywall without a way out.
                    hold == null -> unavailable()
                    else -> simulation.configure()
                }
            } catch (_: Exception) {
                unavailable()
            }
        }

        private fun restart() = Run(build, bytes, renderer, inputs).start()

        override fun attachControls(container: FrameLayout, holdClock: (Boolean) -> Unit) {
            hold = holdClock
            val button = TextView(activity).apply {
                text = "Preview · #${build.number}"
                contentDescription = "Preview controls, build ${build.number}"
                textSize = 13f
                typeface = Typeface.DEFAULT_BOLD
                gravity = Gravity.CENTER
                setTextColor(Color.WHITE)
                setPadding(dp(16), 0, dp(16), 0)
                elevation = dp(4).toFloat()
                background = GradientDrawable().apply {
                    cornerRadius = dp(24).toFloat()
                    setColor(Color.rgb(30, 30, 33))
                    setStroke(dp(1), Color.rgb(115, 115, 121))
                }
            }
            val layout = FrameLayout.LayoutParams(WRAP_CONTENT, dp(44), Gravity.TOP or Gravity.END)
            layout.setMargins(dp(12), dp(52), dp(12), 0)
            button.setOnApplyWindowInsetsListener { view, insets ->
                val (left, top, right) = if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.R) {
                    val safe = insets.getInsets(WindowInsets.Type.systemBars() or WindowInsets.Type.displayCutout())
                    Triple(safe.left, safe.top, safe.right)
                } else {
                    @Suppress("DEPRECATION")
                    Triple(insets.systemWindowInsetLeft, insets.systemWindowInsetTop, insets.systemWindowInsetRight)
                }
                val side = maxOf(left, right) + dp(12)
                if (layout.topMargin != top + dp(8) || layout.leftMargin != side) {
                    layout.setMargins(side, top + dp(8), side, 0)
                    view.layoutParams = layout
                }
                insets
            }
            button.setOnClickListener {
                val choices = buildList<Pair<String, () -> Unit>> {
                    add("Restart" to ::restart)
                    if (build.fields.isNotEmpty()) add("Edit inputs" to {
                        edit("Edit inputs", build.fields, inputs, "Apply", "Cancel") { values ->
                            if (values != null) {
                                build.fields.forEach { inputs.put(it.name, values.get(it.name)) }
                                post(FlowEnvelope.inputMessage(inputs))
                            }
                        }
                    })
                    add("Move preview button" to {
                        layout.gravity = if (layout.gravity == (Gravity.TOP or Gravity.END)) Gravity.TOP or Gravity.START
                            else Gravity.TOP or Gravity.END
                        button.layoutParams = layout
                    })
                    add("Exit preview" to close)
                }
                prompt(AlertDialog.Builder(activity)
                    .setTitle("${build.name} · Build ${build.number}")
                    .setItems(choices.map { it.first }.toTypedArray()) { _, index ->
                        if (running === this) choices[index].second()
                    })
            }
            container.addView(button, layout)
        }

        override fun post(message: String) {
            if (running === this) session?.postMessage(message)
        }

        override fun onMessage(message: String) {
            if (running !== this) return
            val event = try {
                FlowEnvelope.parse(message)
            } catch (_: FlowEnvelopeParseException) {
                return
            }
            // The first configuration is sent as soon as the renderer returns its session.
            if (event.type == "ready" && !readied) {
                readied = true
                return
            }
            simulation.receive(event)
        }

        override fun onFailure(message: String) {
            if (running === this) unavailable()
        }

        override fun onWarning(message: String) {}

        override fun onDismiss() {
            if (running === this) finished("Dismissed")
        }

        override fun loadImage(url: String, onResult: (Result<ByteArray>) -> Unit): Boolean {
            val job = imageLoads.launch(Dispatchers.Main.immediate) {
                val result = try {
                    if (url !in manifest.urls) throw FlowImageMismatchException()
                    Result.success(images.load(url, manifest.sha256[url]))
                } catch (cancelled: CancellationException) {
                    throw cancelled
                } catch (error: Exception) {
                    Result.failure(error)
                }
                if (running === this@Run) onResult(result)
            }
            (onResult as? FlowImageReply)?.job = job
            return true
        }

        override fun notice(message: String) {
            Toast.makeText(activity, message, Toast.LENGTH_SHORT).show()
        }

        override fun finished(result: String) {
            dialog = panel("Preview finished", "$result. You can also send a new build from Studio.")
                .setPositiveButton("Restart") { _, _ -> restart() }.show()
        }

        private fun prompt(builder: AlertDialog.Builder): AlertDialog {
            hold?.invoke(true)
            val prompt = builder.show()
            dialog = prompt
            prompt.setOnDismissListener {
                if (dialog === prompt && running === this) {
                    dialog = null
                    hold?.invoke(false)
                }
            }
            return prompt
        }

        override fun choose(title: String, options: List<String>, answer: (Int) -> Unit) {
            val builder = AlertDialog.Builder(activity).setTitle(title)
                .setItems(options.toTypedArray()) { _, index -> if (running === this) answer(index) }
            prompt(builder.setCancelable(false))
        }

        override fun reply(name: String, fields: List<PreviewField>, answer: (JSONObject?) -> Unit) {
            edit("Simulate $name", fields, JSONObject(), "Reply", "Fail", answer)
        }

        private fun edit(
            title: String, fields: List<PreviewField>, values: JSONObject,
            apply: String, cancel: String, answer: (JSONObject?) -> Unit,
        ) {
            val form = LinearLayout(activity).apply {
                orientation = LinearLayout.VERTICAL
                setPadding(dp(24), dp(12), dp(24), 0)
            }
            val editors = fields.map { field ->
                form.addView(TextView(activity).apply { text = field.name })
                EditText(activity).apply {
                    contentDescription = field.name
                    hint = when (field.type) {
                        "list" -> "Comma-separated values"
                        "boolean" -> "true or false"
                        else -> field.type
                    }
                    if (field.type == "number") {
                        inputType = InputType.TYPE_CLASS_NUMBER or InputType.TYPE_NUMBER_FLAG_SIGNED or InputType.TYPE_NUMBER_FLAG_DECIMAL
                    }
                    setText(field.display(values.opt(field.name) ?: field.initial))
                    form.addView(this)
                }
            }
            val builder = AlertDialog.Builder(activity).setTitle(title)
                .setNegativeButton(cancel) { _, _ -> if (running === this) answer(null) }
                .setOnCancelListener { if (running === this) answer(null) }
                .setPositiveButton(apply, null)
            if (fields.isNotEmpty()) builder.setView(ScrollView(activity).apply { addView(form) })
            val editor = prompt(builder)
            editor.getButton(DialogInterface.BUTTON_POSITIVE).setOnClickListener {
                val data = JSONObject()
                fields.forEachIndexed { index, field ->
                    val input = editors[index]
                    val value = field.read(input.text.toString())
                    if (value == null) {
                        input.error = "Enter a valid ${field.type}"
                        return@setOnClickListener
                    }
                    data.put(field.name, value)
                }
                editor.dismiss()
                if (running === this) answer(data)
            }
        }
    }
}
