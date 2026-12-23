package com.voidhash.ui

import android.graphics.Bitmap
import android.os.Handler
import android.os.Looper
import com.voidhash.sdk.flows.FlowPackageImages
import com.voidhash.sdk.flows.FlowImageReply
import com.voidhash.sdk.flows.FlowUrlPolicy
import java.io.ByteArrayOutputStream
import java.io.IOException
import java.net.HttpURLConnection
import java.util.concurrent.CyclicBarrier
import java.util.concurrent.ExecutorService
import java.util.concurrent.Executors

/** An image larger than this is refused rather than held in memory. */
private const val MAX_IMAGE_BYTES = 10 * 1024 * 1024

private const val CONNECT_TIMEOUT_MS = 10_000
private const val READ_TIMEOUT_MS = 15_000

/**
 * Downloads the images a paywall asks for, off the main thread, for a view no SDK host loads
 * images for. A paywall the SDK presents gets its images through the host instead, which keeps
 * them on the device.
 */
internal object FlowImageLoader {
    private const val THREADS = 2

    private val executor: ExecutorService by lazy {
        Executors.newFixedThreadPool(THREADS) { task ->
            Thread(task, "voidhash-paywall-images").apply { isDaemon = true }
        }
    }
    private val mainHandler by lazy { Handler(Looper.getMainLooper()) }

    class Request(val url: String, val pin: String?, val side: Int) {
        @Volatile var connection: HttpURLConnection? = null
        @Volatile var cancelled = false
        var working = false
        var reply: FlowImageReply? = null

        fun cancel() {
            cancelled = true
            reply?.cancel()
            connection?.disconnect()
        }

        fun checkActive() {
            if (cancelled) throw java.util.concurrent.CancellationException()
        }
    }

    /** Fetch and decode on the same limited pool. Host bytes go through the same checks. */
    fun decode(request: Request, supplied: ByteArray?, onResult: (Result<Bitmap?>) -> Unit) {
        request.working = true
        executor.execute {
            val result = runCatching {
                request.checkActive()
                val url = request.url
                val bytes = supplied ?: if (url.startsWith("data:")) {
                    FlowUrlPolicy.dataImage(url) ?: throw IOException("invalid inline image")
                } else {
                    download(request)
                }
                request.checkActive()
                FlowPackageImages.verifyImage(url, bytes, request.pin)
                request.checkActive()
                FlowView.decode(bytes, request.side)
            }
            mainHandler.post { onResult(result) }
        }
    }

    /**
     * For tests: returns once everything handed to the image threads before it has run, its
     * report to the main thread posted.
     */
    internal fun drainForTests() {
        val barrier = CyclicBarrier(THREADS + 1)
        repeat(THREADS) { executor.execute { barrier.await() } }
        barrier.await()
    }

    private fun download(request: Request): ByteArray {
        val connection = openFlowDownload(request.url, "image", CONNECT_TIMEOUT_MS, READ_TIMEOUT_MS, request.pin != null) {
            request.connection = it
            request.checkActive()
        }
        try {
            request.checkActive()
            val status = connection.responseCode
            if (status !in 200..299) throw IOException("HTTP $status")
            if (connection.contentLength > MAX_IMAGE_BYTES) throw IOException("image too large")
            return connection.inputStream.use { input ->
                val output = ByteArrayOutputStream()
                val buffer = ByteArray(16 * 1024)
                while (true) {
                    request.checkActive()
                    val read = input.read(buffer)
                    if (read < 0) break
                    if (read > MAX_IMAGE_BYTES - output.size()) throw IOException("image too large")
                    output.write(buffer, 0, read)
                }
                output.toByteArray()
            }
        } finally {
            request.connection = null
            connection.disconnect()
        }
    }
}

/** Reserves worst-case 16-bit pixel rows before starting a decode and reconciles the actual allocation. */
internal class FlowImageBudget {
    private val pending = HashMap<String, Int>()
    private val resident = HashMap<String, Int>()
    var bytes = 0
        private set

    fun begin(url: String, displaySide: Int): Int? {
        if (pending.size >= 2 || url in pending || url in resident || displaySide <= 0) return null
        val capacity = kotlin.math.sqrt(((LIMIT - bytes) / 8).toDouble()).toInt() / 32 * 32
        val side = minOf(displaySide, capacity)
        if (side == 0 || (pending.isNotEmpty() && side < displaySide)) return null
        val reserved = (side + 31) / 32 * 256 * side
        pending[url] = reserved
        bytes += reserved
        return side
    }

    fun finish(url: String, decodedBytes: Int): Boolean {
        val reserved = pending.remove(url) ?: return false
        bytes -= reserved
        if (decodedBytes !in 1..reserved) return false
        resident[url] = decodedBytes
        bytes += decodedBytes
        return true
    }

    fun evict(url: String) {
        bytes -= resident.remove(url) ?: 0
    }

    companion object {
        const val LIMIT = 24 * 1024 * 1024
    }
}
