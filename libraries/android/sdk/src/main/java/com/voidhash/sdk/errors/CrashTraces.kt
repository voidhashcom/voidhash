package com.voidhash.sdk.errors

import java.io.InputStream

/** Most of a trace that is read: its first thread, which an ANR's is about, is near the start. */
internal const val MAX_TRACE_BYTES = 2 * 1024 * 1024

private const val MAX_FRAMES = 100

/** What Android recorded of a crash beside when it happened, read only when the app asks for it. */
internal data class CrashDetails(
    val type: String,
    val message: String,
    /** The calls of the thread that crashed, innermost first; empty where Android keeps none. */
    val frames: List<Map<String, Any?>>,
)

/** The first [MAX_TRACE_BYTES] of this stream, which is closed. */
internal fun InputStream.readTrace(): ByteArray = use { input ->
    val buffer = ByteArray(16 * 1024)
    val read = java.io.ByteArrayOutputStream()
    while (read.size() < MAX_TRACE_BYTES) {
        val count = input.read(buffer, 0, minOf(buffer.size, MAX_TRACE_BYTES - read.size()))
        if (count < 0) break
        read.write(buffer, 0, count)
    }
    read.toByteArray()
}

private val JAVA_CALL = Regex("""^\s+at (.+)\.([^.(]+)\((?:([^:)]*)(?::(\d+))?)?\)\s*$""")
private val NATIVE_CALL = Regex("""^\s+native: #\d+ pc ([0-9a-fA-F]+)\s+(\S+)(.*)$""")
private val NATIVE_FUNCTION = Regex("""\((.+?)\+\d+\)""")
private val BUILD_ID = Regex("""\(BuildId: ([0-9a-fA-F]+)\)""")

/** The calls of the main thread in the text of an ANR's trace, innermost first. */
internal fun mainThreadFrames(trace: String): List<Map<String, Any?>> =
    trace.lineSequence()
        .dropWhile { !it.startsWith("\"main\" ") }
        .drop(1)
        .takeWhile { it.isNotBlank() }
        .mapNotNull { line -> javaFrame(line) ?: nativeFrame(line) }
        .take(MAX_FRAMES)
        .toList()

private fun javaFrame(line: String): Map<String, Any?>? {
    val (module, function, file, number) = JAVA_CALL.matchEntire(line)?.destructured ?: return null
    return buildMap {
        put("module", module)
        put("function", function)
        if (file.isNotEmpty() && file != "Native method") put("file", file)
        number.toIntOrNull()?.let { put("line", it) }
    }
}

private fun nativeFrame(line: String): Map<String, Any?>? {
    val (offset, path, rest) = NATIVE_CALL.matchEntire(line)?.destructured ?: return null
    return imageFrame(
        path = path,
        buildId = BUILD_ID.find(rest)?.groupValues?.get(1),
        offset = offset.toLongOrNull(16),
        function = NATIVE_FUNCTION.find(rest)?.groupValues?.get(1),
    )
}

/** A call in a native library, which its build id and offset find the source line of later. */
private fun imageFrame(path: String, buildId: String?, offset: Long?, function: String?): Map<String, Any?> = buildMap {
    put("image", path.substringAfterLast('/').ifEmpty { "unknown" })
    if (!buildId.isNullOrEmpty()) put("imageId", buildId)
    offset?.let { put("offset", it) }
    if (!function.isNullOrEmpty()) put("function", function)
    put("inApp", path.contains("/data/app/"))
}

/**
 * A native crash, from the `Tombstone` Android 12 and later write (`debuggerd/proto/tombstone.proto`).
 * Only the signal, the abort message and the crashed thread's calls are read: a tombstone also
 * holds registers, memory and open files, which are not looked at. `null` for one it cannot read.
 */
internal fun readTombstone(bytes: ByteArray): CrashDetails? = try {
    var crashedThread = 0L
    var signal = ""
    var abortMessage = ""
    val threads = mutableMapOf<Long, ByteArray>()
    ProtoReader(bytes).forEachField { field, value ->
        when (field) {
            6 -> crashedThread = value.number
            10 -> ProtoReader(value.bytes).forEachField { inner, part -> if (inner == 2) signal = part.text }
            14 -> abortMessage = value.text
            // An entry of a map: the thread's id and the thread.
            16 -> {
                var id = 0L
                var thread = ByteArray(0)
                ProtoReader(value.bytes).forEachField { inner, part ->
                    if (inner == 1) id = part.number else if (inner == 2) thread = part.bytes
                }
                threads[id] = thread
            }
        }
    }
    val frames = mutableListOf<Map<String, Any?>>()
    ProtoReader(threads[crashedThread] ?: ByteArray(0)).forEachField { field, value ->
        if (field == 4 && frames.size < MAX_FRAMES) frames += tombstoneFrame(value.bytes)
    }
    if (signal.isEmpty() && frames.isEmpty()) null
    else CrashDetails(signal.ifEmpty { "Native crash" }, redactErrorText(abortMessage), frames)
} catch (_: MalformedProtoException) {
    null
}

private fun tombstoneFrame(bytes: ByteArray): Map<String, Any?> {
    var offset = 0L
    var function = ""
    var path = ""
    var buildId = ""
    ProtoReader(bytes).forEachField { field, value ->
        when (field) {
            1 -> offset = value.number
            4 -> function = value.text
            6 -> path = value.text
            8 -> buildId = value.text
        }
    }
    return imageFrame(path, buildId, offset, function)
}

private class MalformedProtoException : Exception()

/** The fields of a protocol buffer in the order they come, without a schema. */
private class ProtoReader(private val bytes: ByteArray) {
    class Value(val number: Long, val bytes: ByteArray) {
        val text: String get() = bytes.toString(Charsets.UTF_8)
    }

    private var position = 0

    fun forEachField(read: (field: Int, value: Value) -> Unit) {
        while (position < bytes.size) {
            val tag = varint()
            val value = when ((tag and 7).toInt()) {
                0 -> Value(varint(), NO_BYTES)
                1 -> Value(0, take(8))
                2 -> Value(0, take(varint()))
                5 -> Value(0, take(4))
                else -> throw MalformedProtoException()
            }
            read((tag ushr 3).toInt(), value)
        }
    }

    private fun varint(): Long {
        var result = 0L
        for (shift in 0 until 64 step 7) {
            if (position >= bytes.size) throw MalformedProtoException()
            val byte = bytes[position++].toInt()
            result = result or ((byte and 0x7f).toLong() shl shift)
            if (byte and 0x80 == 0) return result
        }
        throw MalformedProtoException()
    }

    private fun take(length: Long): ByteArray {
        if (length < 0 || length > bytes.size - position) throw MalformedProtoException()
        return bytes.copyOfRange(position, position + length.toInt()).also { position += length.toInt() }
    }

    private companion object {
        val NO_BYTES = ByteArray(0)
    }
}
