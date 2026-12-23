@file:OptIn(ExperimentalNativeComponents::class)

package com.voidhash.ui

import android.content.Context
import android.content.res.Configuration
import android.os.Handler
import android.os.Looper
import android.view.ContextThemeWrapper
import android.view.View
import com.google.android.material.color.DynamicColors
import com.google.android.material.materialswitch.MaterialSwitch

/**
 * The platform controls every renderer shows for the flows that name them (`vh/<control>`), apart
 * from the app's own components: the core refuses an app component in their namespace.
 *
 * The switch is Material 3's, which the SDK does not bring along: it is offered when the app ships
 * Material Components 1.7 or later (`com.google.android.material:material`). Elsewhere the device
 * does not report it, and the flow shows the component's own layers.
 */
internal object SystemControls {
    val factories: Map<String, NativeComponentFactory> =
        listOfNotNull(SystemSwitchFactory.takeIf { materialSwitchShipped() }).associateBy { it.id }

    private fun materialSwitchShipped(): Boolean =
        try {
            MaterialSwitch::class.java
            true
        } catch (_: LinkageError) {
            false
        }
}

internal object SystemSwitchFactory : NativeComponentFactory {
    override val id = "vh/switch"
    override val version = "1"

    override fun create(context: Context, component: NativeComponentContext): NativeComponent =
        SystemSwitch(context, component)
}

/**
 * The flow's system switch (`vh/switch`, version 1) shown as Material 3's own switch.
 *
 * The flow owns the value: `on` comes in with the props, and a flip by the end user goes out as
 * the `changed` event with the value it asks for. The flow answers with its value in its next
 * frame; when it keeps the old one (it refused the change, or the switch is bound to something it
 * cannot change) the switch goes back to it. `label` is what TalkBack reads. The app's theme need
 * not be a Material one: the switch has a Material 3 theme of its own, with the device's dynamic
 * colours where it has them (Android 12 and later), dark or light for what the switch stands on
 * ([NativeComponentContext.environment]). It follows the device's layout direction, font scale and
 * animation settings as Material's switch does.
 */
internal class SystemSwitch(private val context: Context, private val component: NativeComponentContext) : NativeComponent {
    /** Whether the switch wears Material's dark colours. */
    private var dark = component.environment.isDark
    private val control = materialSwitch(context, dark)

    /** The value the flow last gave. */
    private var given = false

    /** Whether the switch is being set to the flow's value, which is no flip of the end user's. */
    private var applying = false
    private val handler = Handler(Looper.getMainLooper())
    private val showGiven = Runnable {
        if (control.isChecked != given) apply(given)
    }

    override val view: View get() = control

    init {
        control.setOnCheckedChangeListener { _, checked ->
            if (!applying) flipped(checked)
        }
        component.onEnvironmentChanged = { if (it.isDark != dark) recolour(it.isDark) }
    }

    override fun update(props: Map<String, Any?>) {
        handler.removeCallbacks(showGiven)
        given = props["on"] as? Boolean ?: false
        control.contentDescription = (props["label"] as? String)?.takeIf { it.isNotEmpty() }
        control.isEnabled = !component.disabled
        if (control.isChecked != given) apply(given)
    }

    override fun dispose() {
        handler.removeCallbacks(showGiven)
    }

    /**
     * Gives the switch shown the colours of the other scheme: a new one would lose its thumb's
     * movement and TalkBack's focus.
     */
    private fun recolour(dark: Boolean) {
        this.dark = dark
        val other = materialSwitch(context, dark)
        control.thumbTintList = other.thumbTintList
        control.thumbIconTintList = other.thumbIconTintList
        control.trackTintList = other.trackTintList
        control.trackDecorationTintList = other.trackDecorationTintList
        control.background = other.background
    }

    private fun apply(on: Boolean) {
        applying = true
        control.isChecked = on
        applying = false
    }

    /** The end user flipped the switch (a tap, a drag or TalkBack's activation). */
    private fun flipped(on: Boolean) {
        component.emit("changed", mapOf("on" to on))
        handler.removeCallbacks(showGiven)
        handler.postDelayed(showGiven, ANSWER_WAIT_MS)
    }

    private companion object {
        /** How long the switch waits for the flow's answer: a frame is enough; this covers a busy main thread. */
        const val ANSWER_WAIT_MS = 300L

        val NativeComponentEnvironment.isDark get() = colorScheme == NativeComponentEnvironment.ColorScheme.DARK

        /** Material 3's switch in the [dark] or light theme, whichever the device is in. */
        fun materialSwitch(context: Context, dark: Boolean): MaterialSwitch {
            val themed = ContextThemeWrapper(context, com.google.android.material.R.style.Theme_Material3_DayNight_NoActionBar)
            themed.applyOverrideConfiguration(
                Configuration().apply {
                    // Unset, so that the end user's text size stays.
                    fontScale = 0f
                    uiMode = if (dark) Configuration.UI_MODE_NIGHT_YES else Configuration.UI_MODE_NIGHT_NO
                },
            )
            return MaterialSwitch(DynamicColors.wrapContextIfAvailable(themed))
        }
    }
}
