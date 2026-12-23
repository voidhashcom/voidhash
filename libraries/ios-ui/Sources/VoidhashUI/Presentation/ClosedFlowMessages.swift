import Foundation

/// The bridge envelopes a renderer of closed flows adjusts or reads on their way.
package enum ClosedFlowMessages {
    /// The accessibility capabilities this renderer serves a closed flow with.
    static let accessibility = ["closed-accessibility-1", "closed-accessibility-2"]

    /// `envelope` as a closed flow receives it from this renderer: a `configure` also names
    /// the accessibility the renderer serves, since what the host can do is the renderer's
    /// to say, never the package's, and carries the text size and reduced motion of the device's
    /// `settings`, so that the first frame is drawn with them; it and a foreground `context` carry the time it was
    /// sent when they carry none. Every other envelope passes unchanged.
    package static func hostMessage(_ envelope: String, settings: [String: Any] = [:]) -> String {
        guard
            var object = try? JSONSerialization.jsonObject(with: Data(envelope.utf8))
                as? [String: Any],
            let type = object["type"] as? String,
            var payload = object["payload"] as? [String: Any],
            type == "configure" || (type == "context" && payload["foreground"] as? Bool == true)
        else {
            return envelope
        }
        if type == "configure" {
            var capabilities = payload["capabilities"] as? [String] ?? []
            for name in accessibility where !capabilities.contains(name) {
                capabilities.append(name)
            }
            payload["capabilities"] = capabilities
            if payload["reducedMotion"] == nil { payload["reducedMotion"] = settings["reducedMotion"] }
            if payload["fontScale"] == nil {
                payload["fontScale"] = settings["fontScale"]
                payload["fontScaleCurve"] = settings["fontScaleCurve"]
            }
        }
        if payload["now"] == nil {
            payload["now"] = Int64(Date().timeIntervalSince1970 * 1000)
        }
        object["payload"] = payload
        guard let data = try? JSONSerialization.data(withJSONObject: object) else {
            return envelope
        }
        return String(decoding: data, as: UTF8.self)
    }

    /// Whether `message` reports the flow's answers, and nothing the host should do.
    static func isState(_ message: String) -> Bool {
        guard message.contains(#""state""#) else { return false }
        let envelope = try? JSONSerialization.jsonObject(with: Data(message.utf8))
        return (envelope as? [String: Any])?["type"] as? String == "state"
    }

    /// The kinds of reference a closed flow declares that the renderer approves as a whole: every
    /// link, event and attribute the flow names. App calls are approved by name; campaigns never
    /// by kind.
    static let approvedKinds = ["$links", "$events", "$attributes"]

    /// What a closed flow is approved to reach before it loads: the kinds in ``approvedKinds``,
    /// then the app calls the app registered, in their order.
    package static func endpointApprovals(appActions: [String]) -> [String] {
        return approvedKinds + appActions
    }

    /// Whether the host passes `envelope` on: a request to open an external address only while
    /// the flow is in front of the end user (`inFront`); every other envelope always.
    package static func delivers(_ envelope: String, inFront: Bool) -> Bool {
        guard !inFront, envelope.contains("\"openExternal\""),
            let object = try? JSONSerialization.jsonObject(with: Data(envelope.utf8))
                as? [String: Any]
        else {
            return true
        }
        return object["type"] as? String != "openExternal"
    }

    /// The `requestId` of a `purchase` or `restore` envelope; `nil` for any other.
    package static func checkoutRequest(_ message: String) -> String? {
        guard message.contains("\"purchase\"") || message.contains("\"restore\""),
            let object = try? JSONSerialization.jsonObject(with: Data(message.utf8))
                as? [String: Any],
            let type = object["type"] as? String, type == "purchase" || type == "restore",
            let request = object["requestId"] as? String, !request.isEmpty
        else {
            return nil
        }
        return request
    }
}
