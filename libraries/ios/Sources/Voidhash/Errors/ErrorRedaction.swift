import Foundation

/// Removes the credentials, addresses and identifiers from the text of an error that can be told
/// by their shape. The other SDKs and the server apply the same rules; `error-redaction.json` in
/// `libraries/test-fixtures` holds the cases they all pass.
enum ErrorRedaction {
    /// Longest text read; what is behind it is cut.
    static let maxLength = 4000

    private static let patterns: [(pattern: String, ignoresCase: Bool, replacement: String)] = [
        (#"([a-z][a-z0-9+.-]*://)[^\s/?#@"'<>]+@"#, true, "$1[secret]@"),
        (#"([a-z][a-z0-9+.-]*://[^\s?#"'<>()]+)[?#][^\s"'<>()]*"#, true, "$1"),
        (#"\beyJ[\w-]+\.[\w-]+(?:\.[\w-]*)?"#, false, "[secret]"),
        (#"\b(bearer|basic)\s+[\w.~+/=-]{6,}"#, true, "$1 [secret]"),
        (
            #"\b(password|passwd|pwd|secret|token|api[_-]?key|access[_-]?key|cookie|session[_-]?id)["']?\s*[:=]\s*(?:"[^"]*"|'[^']*'|[^\s"',;&)]+)"#,
            true, "$1=[secret]"
        ),
        (#"\b(?:sk|pk|rk|ghp|gho|whsec|xox[abpr]|vh_sk|vh_pk)[_-][\w-]{8,}"#, false, "[secret]"),
        (#"[\w.%+-]+@[a-z0-9-]+(?:\.[a-z0-9-]+)+"#, true, "[email]"),
        (#"((?:/|\\)(?:Users|home)(?:/|\\))[^/\\\s:]+"#, false, "$1[user]"),
        (#"\+\d[\d ()-]{7,}\d"#, false, "[phone]"),
        (#"\b(?:\d{1,3}\.){3}\d{1,3}\b"#, false, "[ip]"),
        (#"\b\d(?:[ -]?\d){12,18}\b"#, false, "[number]"),
        (#"\b(?=[\w-]*\d)[\w-]{28,}"#, false, "[id]"),
    ]

    private static let rules: [(expression: NSRegularExpression, replacement: String)] =
        patterns.compactMap { rule in
            let expression = try? NSRegularExpression(
                pattern: rule.pattern, options: rule.ignoresCase ? [.caseInsensitive] : [])
            return expression.map { ($0, rule.replacement) }
        }

    static func redact(_ text: String) -> String {
        return rules.reduce(String(text.prefix(maxLength))) { current, rule in
            rule.expression.stringByReplacingMatches(
                in: current, range: NSRange(current.startIndex..., in: current),
                withTemplate: rule.replacement)
        }
    }
}
