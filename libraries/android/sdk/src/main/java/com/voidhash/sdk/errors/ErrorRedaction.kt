package com.voidhash.sdk.errors

/** Longest text read; what is behind it is cut. */
private const val MAX_TEXT = 4_000

private val RULES: List<Pair<Regex, String>> by lazy {
    listOf(
        Regex("""([a-z][a-z0-9+.-]*://)[^\s/?#@"'<>]+@""", RegexOption.IGNORE_CASE) to "$1[secret]@",
        Regex("""([a-z][a-z0-9+.-]*://[^\s?#"'<>()]+)[?#][^\s"'<>()]*""", RegexOption.IGNORE_CASE) to "$1",
        Regex("""\beyJ[\w-]+\.[\w-]+(?:\.[\w-]*)?""") to "[secret]",
        Regex("""\b(bearer|basic)\s+[\w.~+/=-]{6,}""", RegexOption.IGNORE_CASE) to "$1 [secret]",
        Regex(
            """\b(password|passwd|pwd|secret|token|api[_-]?key|access[_-]?key|cookie|session[_-]?id)["']?""" +
                """\s*[:=]\s*(?:"[^"]*"|'[^']*'|[^\s"',;&)]+)""",
            RegexOption.IGNORE_CASE,
        ) to "$1=[secret]",
        Regex("""\b(?:sk|pk|rk|ghp|gho|whsec|xox[abpr]|vh_sk|vh_pk)[_-][\w-]{8,}""") to "[secret]",
        Regex("""[\w.%+-]+@[a-z0-9-]+(?:\.[a-z0-9-]+)+""", RegexOption.IGNORE_CASE) to "[email]",
        Regex("""((?:/|\\)(?:Users|home)(?:/|\\))[^/\\\s:]+""") to "$1[user]",
        Regex("""\+\d[\d ()-]{7,}\d""") to "[phone]",
        Regex("""\b(?:\d{1,3}\.){3}\d{1,3}\b""") to "[ip]",
        Regex("""\b\d(?:[ -]?\d){12,18}\b""") to "[number]",
        Regex("""\b(?=[\w-]*\d)[\w-]{28,}""") to "[id]",
    )
}

/**
 * [text] without the credentials, addresses and identifiers that can be told by their shape. The
 * other SDKs and the server apply the same rules; `error-redaction.json` in `test-fixtures` holds
 * the cases they all pass.
 */
internal fun redactErrorText(text: String): String =
    RULES.fold(text.take(MAX_TEXT)) { current, (pattern, replacement) -> pattern.replace(current, replacement) }
