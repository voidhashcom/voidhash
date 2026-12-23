import Foundation
import VoidhashCore

/// How bad an error is: a `warning` did not stop what the app was doing, `fatal` ended it.
public enum VoidhashErrorLevel: String, Sendable, Equatable {
    case warning
    case error
    case fatal
}

/// What Voidhash is told of an error: its type, its message without what could identify someone,
/// where it was reported, and the errors that caused it.
struct ErrorReport {
    static let event = "$error"
    /// The distinct id of an error of nobody known, which makes no person.
    static let unknownPerson = "vh_anon_unknown"
    private static let maxCauses = 3
    private static let maxMessage = 1000

    let type: String
    let message: String
    private let causes: [(type: String, message: String)]
    /// Where the app reported it. Swift errors hold no stack.
    private let frame: JSONValue
    /// What makes two errors the same to ``ErrorLimiter``.
    let limitKey: String

    init(_ error: any Error, fileID: String, function: String, line: UInt) {
        type = Self.type(of: error)
        message = Self.message(of: error)
        var causes: [(type: String, message: String)] = []
        var cause = Self.cause(of: error)
        while let current = cause, causes.count < Self.maxCauses {
            causes.append((Self.type(of: current), Self.message(of: current)))
            cause = Self.cause(of: current)
        }
        self.causes = causes
        frame = .object([
            "function": .string(function),
            "module": .string(String(fileID.prefix { $0 != "/" })),
            "file": .string(fileID),
            "line": .number(Double(line)),
            "inApp": .bool(true),
        ])
        limitKey = "\(type)\n\(fileID):\(line)"
    }

    /// The properties of the `$error` event, over the app's own.
    func properties(
        _ own: [String: JSONValue], level: VoidhashErrorLevel, fingerprint: String?, omitted: Int
    ) -> [String: JSONValue] {
        var properties = own
        properties["$error_type"] = .string(type)
        properties["$error_message"] = .string(message)
        properties["$error_level"] = .string(level.rawValue)
        properties["$error_mechanism"] = .string("reported")
        properties["$error_stack"] = .array([frame])
        if let fingerprint, !fingerprint.isEmpty {
            properties["$error_fingerprint"] = .string(fingerprint)
        }
        if omitted > 0 {
            properties["$error_omitted"] = .number(Double(omitted))
        }
        if !causes.isEmpty {
            properties["$error_causes"] = .array(
                causes.map { cause in
                    .object(["type": .string(cause.type), "message": .string(cause.message)])
                })
        }
        return properties
    }

    /// `CheckoutError.cardDeclined` for the case of an enumeration, `NSURLErrorDomain -1009` for a
    /// Cocoa error, and the name of the type for any other.
    private static func type(of error: any Error) -> String {
        if let cocoa = cocoaError(error) {
            return "\(cocoa.domain) \(cocoa.code)"
        }
        let name = String(describing: Swift.type(of: error))
        return enumCase(of: error).map { "\(name).\($0)" } ?? name
    }

    /// Only what the error says of itself. The values a case or a struct carries are the app's
    /// data, so they are never read.
    private static func message(of error: any Error) -> String {
        let text: String
        if let described = (error as? any LocalizedError)?.errorDescription {
            text = described
        } else if let cocoa = cocoaError(error) {
            text = cocoa.localizedDescription
        } else if describesItself(error) {
            text = String(describing: error)
        } else {
            text = ""
        }
        return String(ErrorRedaction.redact(text).prefix(maxMessage))
    }

    private static func cause(of error: any Error) -> (any Error)? {
        return (error as NSError).userInfo[NSUnderlyingErrorKey] as? any Error
    }

    /// `error` when it is a Cocoa error rather than a Swift type every one of which bridges to one.
    private static func cocoaError(_ error: any Error) -> NSError? {
        return Swift.type(of: error) is NSError.Type || error is CocoaError || error is URLError
            ? error as NSError : nil
    }

    private static func enumCase(of error: any Error) -> String? {
        let mirror = Mirror(reflecting: error)
        guard mirror.displayStyle == .enum else {
            return nil
        }
        // A case with values is named by its only child, one without by its description, unless
        // the type describes itself otherwise.
        if let name = mirror.children.first?.label {
            return name
        }
        return describesItself(error) ? nil : String(describing: error)
    }

    /// Whether the error's own type says what to print. Asked of the type: an error itself always
    /// passes, bridged to a Cocoa error, and would then print the values it carries.
    private static func describesItself(_ error: any Error) -> Bool {
        return Swift.type(of: error) is any CustomStringConvertible.Type
    }
}
