package com.voidhash.sdk.push

import android.graphics.Bitmap
import android.graphics.BitmapFactory
import com.voidhash.sdk.network.buildSdkHttpClient
import com.voidhash.sdk.network.lazySdkHttpClient
import kotlinx.coroutines.suspendCancellableCoroutine
import okhttp3.Call
import okhttp3.Callback
import okhttp3.HttpUrl.Companion.toHttpUrlOrNull
import okhttp3.Request
import okhttp3.Response
import java.io.IOException
import java.util.concurrent.TimeUnit
import kotlin.coroutines.resume
import kotlin.coroutines.resumeWithException

private const val MAX_BYTES = 10_000_000L

/** Larger ones are read smaller: no notification shows more, and memory is the app's. */
private const val MAX_SIDE = 1_440

/** For a notification's image: a redirect may not leave `https`, and it takes 6 s at most. */
internal val pushImageHttp: Call.Factory = lazySdkHttpClient {
    buildSdkHttpClient().newBuilder().followSslRedirects(false).callTimeout(6, TimeUnit.SECONDS).build()
}

/**
 * The image at [url], or `null`. The address is the sender's, and what answers may be slow, huge or
 * no image at all: none of it may cost more than the image.
 */
internal suspend fun loadPushImage(url: String, http: Call.Factory = pushImageHttp): Bitmap? {
    val address = url.toHttpUrlOrNull()?.takeIf { it.isHttps } ?: return null
    val bytes = try {
        http.newCall(Request.Builder().url(address).build()).await { response ->
            val body = response.body?.takeIf { response.isSuccessful && it.contentLength() <= MAX_BYTES }
            body?.source()?.let { source -> if (source.request(MAX_BYTES + 1)) null else source.readByteArray() }
        }
    } catch (_: IOException) {
        null
    } ?: return null
    val size = BitmapFactory.Options().apply { inJustDecodeBounds = true }
    BitmapFactory.decodeByteArray(bytes, 0, bytes.size, size)
    if (size.outWidth <= 0 || size.outHeight <= 0) return null
    val options = BitmapFactory.Options()
    options.inSampleSize = 1
    while (maxOf(size.outWidth, size.outHeight) / options.inSampleSize > MAX_SIDE) options.inSampleSize *= 2
    return try {
        BitmapFactory.decodeByteArray(bytes, 0, bytes.size, options)
    } catch (_: OutOfMemoryError) {
        null
    }
}

/** Answers what [read] makes of the response; cancelled, the request ends at once. */
internal suspend fun <T> Call.await(read: (Response) -> T): T = suspendCancellableCoroutine { waiting ->
    waiting.invokeOnCancellation { cancel() }
    enqueue(object : Callback {
        override fun onFailure(call: Call, e: IOException) = waiting.resumeWithException(e)

        override fun onResponse(call: Call, response: Response) {
            val answer = runCatching { response.use(read) }
            answer.onSuccess(waiting::resume).onFailure(waiting::resumeWithException)
        }
    })
}
