import Foundation
import VoidhashCore

/// What a crash report says of the crash beside when it happened, read only while
/// ``VoidhashOptions/crashReports`` is on.
struct CrashDetails: Sendable, Equatable {
    /// The exception's name, such as `NSInvalidArgumentException` or `EXC_BAD_ACCESS`.
    let type: String
    let message: String
    /// The calls of the thread that crashed, innermost first.
    let frames: [JSONValue]
    let appBuild: String?
    /// The process that crashed; `nil` before iOS 17, which does not say.
    let processId: Int32?

    /// The properties the crash adds to `$app_crashed`.
    func properties(occurredAt: Double) -> [String: JSONValue] {
        return [
            "$error_type": .string(type),
            "$error_message": .string(message),
            "$error_level": .string("fatal"),
            "$error_mechanism": .string("crash_report"),
            "$error_stack": .array(frames),
            "$error_occurred_at": .string(AnalyticsClient.iso8601(occurredAt)),
        ]
    }

    /// Names a crash as the system's own reports do.
    static func describe(
        exceptionType: Int?, signal: Int?, terminationReason: String?
    ) -> (type: String, message: String) {
        let signalName = signal.map { signals[$0] ?? "signal \($0)" }
        let type = exceptionType.flatMap { machExceptions[$0] } ?? signalName ?? "Crash"
        let message = [signalName == type ? nil : signalName, terminationReason]
            .compactMap { $0 }.filter { !$0.isEmpty }.joined(separator: ". ")
        return (type, ErrorRedaction.redact(message))
    }

    private static let machExceptions = [
        1: "EXC_BAD_ACCESS", 2: "EXC_BAD_INSTRUCTION", 3: "EXC_ARITHMETIC", 4: "EXC_EMULATION",
        5: "EXC_SOFTWARE", 6: "EXC_BREAKPOINT", 10: "EXC_CRASH", 11: "EXC_RESOURCE",
        12: "EXC_GUARD",
    ]
    private static let signals = [
        4: "SIGILL", 5: "SIGTRAP", 6: "SIGABRT", 8: "SIGFPE", 9: "SIGKILL", 10: "SIGBUS",
        11: "SIGSEGV", 13: "SIGPIPE", 15: "SIGTERM",
    ]
}

/// Reads the call stack MetricKit gives a crash.
///
/// Its frames have no names: each says which image it is in, the UUID that identifies the image's
/// build, and the offset in it, which is what finding the source line later needs.
enum CrashStack {
    private static let maxFrames = 100

    private struct Tree: Decodable {
        struct Stack: Decodable {
            let threadAttributed: Bool?
            let callStackRootFrames: [Frame]?
        }
        let callStacks: [Stack]?
    }

    private final class Frame: Decodable {
        let binaryName: String?
        let binaryUUID: String?
        let offsetIntoBinaryTextSegment: Double?
        let subFrames: [Frame]?
    }

    /// The calls of the thread that crashed, innermost first; empty when the report has none.
    ///
    /// - Parameter executable: The name of the app's own binary.
    static func frames(json: Data, executable: String?) -> [JSONValue] {
        guard let stacks = (try? JSONDecoder().decode(Tree.self, from: json))?.callStacks,
            let crashed = stacks.first(where: { $0.threadAttributed == true }) ?? stacks.first
        else {
            return []
        }
        // A crash has one chain: each frame's only sub-frame is its caller.
        var frames: [JSONValue] = []
        var next = crashed.callStackRootFrames?.first
        while let frame = next, frames.count < maxFrames {
            if let image = frame.binaryName {
                var fields: [String: JSONValue] = [
                    "image": .string(image), "inApp": .bool(image == executable),
                ]
                if let uuid = frame.binaryUUID {
                    fields["imageId"] = .string(uuid)
                }
                if let offset = frame.offsetIntoBinaryTextSegment, offset.isFinite {
                    fields["offset"] = .number(offset)
                }
                frames.append(.object(fields))
            }
            next = frame.subFrames?.first
        }
        return frames
    }
}
