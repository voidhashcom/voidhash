package com.voidhash.sdk.errors

internal const val ERROR_EVENT = "\$error"

/** The distinct id of an error of nobody known, which makes no person. */
internal const val UNKNOWN_PERSON = "vh_anon_unknown"

private const val MAX_FRAMES = 100
private const val MAX_CAUSE_FRAMES = 20
private const val MAX_CAUSES = 3
private const val MAX_MESSAGE = 1_000

private fun messageOf(error: Throwable): String = redactErrorText(error.message.orEmpty()).take(MAX_MESSAGE)

private fun framesOf(error: Throwable, limit: Int): List<Map<String, Any?>> =
    error.stackTrace.take(limit).map { call ->
        buildMap {
            put("module", call.className)
            put("function", call.methodName)
            call.fileName?.let { put("file", it) }
            // Negative for a native method and where the line is not known.
            if (call.lineNumber > 0) put("line", call.lineNumber)
        }
    }

/** The errors that caused [error], the nearest first; one that names itself ends the chain. */
private fun causesOf(error: Throwable): List<Throwable> =
    generateSequence(error.cause) { it.cause }.take(MAX_CAUSES).takeWhile { it !== error }.toList()

/** What makes two errors the same to [ErrorLimiter]: the type and where it was thrown. */
internal fun errorLimitKey(error: Throwable): String =
    "${error.javaClass.name}\n${error.stackTrace.firstOrNull() ?: ""}"

/** The properties of the `$error` event for [error], over the app's [own]. */
internal fun errorProperties(
    error: Throwable,
    own: Map<String, Any?>,
    level: VoidhashErrorLevel,
    fingerprint: String?,
    omitted: Int,
): Map<String, Any?> = own + buildMap {
    put("\$error_type", error.javaClass.name)
    put("\$error_message", messageOf(error))
    put("\$error_level", level.name.lowercase())
    put("\$error_mechanism", "reported")
    put("\$error_stack", framesOf(error, MAX_FRAMES))
    val causes = causesOf(error)
    if (causes.isNotEmpty()) {
        put(
            "\$error_causes",
            causes.map {
                mapOf("type" to it.javaClass.name, "message" to messageOf(it), "stack" to framesOf(it, MAX_CAUSE_FRAMES))
            },
        )
    }
    if (!fingerprint.isNullOrBlank()) put("\$error_fingerprint", fingerprint)
    if (omitted > 0) put("\$error_omitted", omitted)
}
