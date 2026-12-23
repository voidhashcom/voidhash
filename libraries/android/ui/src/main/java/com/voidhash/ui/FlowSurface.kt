package com.voidhash.ui

import android.content.Context
import java.io.Closeable
import java.io.File

/**
 * What runs a flow and can outlive the [FlowView] showing it: Android destroys a view with its
 * activity when the device is turned, and the flow goes on in the next one. It holds no view and
 * no activity. Whoever has it last closes it. Main thread only.
 */
internal class FlowSurface(context: Context, componentRegistry: ComponentRegistry?) : Closeable {
    val clock = FlowClock()

    /** Measures and draws text, for the core's layout and for the text views alike. */
    val textSystem = TextSystem(FontRegistry(File(context.cacheDir, FONTS), ::defaultFonts))

    /** What the core measures text and registers fonts through. */
    val textHost = ViewsTextHost(textSystem)

    /** What the closed runtime measures port text with: the fonts canvases draw with. */
    val measurements = CanvasMeasurements(textSystem)

    /** The flow's report that it was viewed, held until its first picture is on screen. */
    var pendingView: String? = null

    /** The core's surface; 0 when the core does not run on this device, and once closed. */
    var handle = 0L
        private set

    init {
        if (ViewsNative.isAvailable) {
            // The surface keeps a reference of its own to the registry.
            handle = componentRegistry?.withHandle { ViewsNative.nativeCreateSurface(textHost, it) }
                ?: ViewsNative.nativeCreateSurface(textHost, 0L)
        }
    }

    /**
     * When the flow's last frame ran, on its [clock]; `null` before its first. One flow, also
     * through several views.
     */
    var lastFrame: Double? = null

    /**
     * Takes what a flow no view shows any more still reports before it is closed: its last
     * `state`. Set when a view let go of it for the next one.
     */
    var onLastState: ((String) -> Unit)? = null

    /**
     * Tells the flow that it left the foreground, which makes it report at once the answers that
     * changed since its last report; by itself it does so only some tenths of a second after a
     * change. The frame that hands the report out runs at the time of the last one, so nothing
     * falls due in it: no wait ends and no call to the app runs out of time. A drag in progress
     * ends unheard: what code makes of a cancelled one is no answer of the person's.
     */
    fun askForState() {
        ViewsNative.nativePostMessage(handle, """{"version":1,"type":"context","payload":{"foreground":false,"leaving":true,"now":${System.currentTimeMillis()}}}""")
    }

    /** The default font, which the core carries compressed and unpacks here. */
    private fun defaultFonts(): List<FontRegistry.DefaultFont> {
        if (!ViewsNative.isAvailable) return emptyList()
        return (0 until ViewsNative.nativeDefaultFontCount()).mapNotNull { index ->
            ViewsNative.nativeDefaultFont(index)?.let { FontRegistry.DefaultFont(ViewsNative.nativeDefaultFontWeight(index), it) }
        }
    }

    /** Ends the flow and frees its core; the second and later calls do nothing. */
    override fun close() {
        pendingView = null
        val report = onLastState
        val time = lastFrame
        if (handle != 0L && report != null && time != null) {
            askForState()
            val flags = ViewsNative.nativeFrame(handle, time)
            // The core hands out messages only once the frame's drawing is taken.
            if (flags and ViewsFrameFlags.HAS_OPERATIONS != 0) ViewsNative.nativeTakeOperations(handle)
            readFrameMessages(flags ushr ViewsFrameFlags.MESSAGE_SHIFT) { ViewsNative.nativeTakeMessage(handle) }
                ?.filter { messageType(it) == "state" }?.forEach(report)
        }
        onLastState = null
        if (handle != 0L) ViewsNative.nativeDestroy(handle)
        handle = 0L
    }

    private companion object {
        const val FONTS = "voidhash-fonts"
    }
}
