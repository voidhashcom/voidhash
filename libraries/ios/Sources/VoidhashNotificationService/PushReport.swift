import Foundation

#if canImport(FoundationNetworking)
    import FoundationNetworking
#endif

/// Tells Voidhash that this device got a push, and earlier ones it couldn't tell about yet.
struct PushReport: Sendable {
    private struct Body: Encodable {
        struct Delivery: Encodable {
            let id: String
            let deliveredAt: String
        }
        let deliveries: [Delivery]
    }

    private static let seconds: TimeInterval = 10

    let group: PushGroup

    /// Stores that `id` arrived, so it isn't lost when the report fails or iOS stops the extension
    /// first: then the next push, or the app, reports it. Answers whether there is anything to
    /// report; without the end user's consent to analytics nothing is stored.
    func record(_ id: String, at time: Double) -> Bool {
        guard group.settings()?.reportsDeliveries == true else { return false }
        group.recordDelivered(id, at: time)
        return true
    }

    func send(first id: String, configuration: URLSessionConfiguration = .ephemeral) async {
        let deliveries = group.delivered(first: id)
        guard let settings = group.settings(), settings.reportsDeliveries, !deliveries.isEmpty,
            let url = URL(string: settings.baseUrl + "/api/v1/sdk/push-notifications/delivered")
        else { return }
        let formatter = ISO8601DateFormatter()
        formatter.formatOptions = [.withInternetDateTime, .withFractionalSeconds]
        let body = Body(
            deliveries: deliveries.map {
                Body.Delivery(
                    id: $0.id,
                    deliveredAt: formatter.string(
                        from: Date(timeIntervalSince1970: $0.deliveredAt / 1000)))
            })
        var request = URLRequest(url: url, timeoutInterval: Self.seconds)
        request.httpMethod = "POST"
        request.httpBody = try? JSONEncoder().encode(body)
        request.setValue("application/json", forHTTPHeaderField: "content-type")
        request.setValue(settings.publishableKey, forHTTPHeaderField: "x-publishable-key")
        // The extension doesn't know the person; the report is about the delivery.
        request.setValue(id, forHTTPHeaderField: "x-distinct-id")
        request.setValue("ios", forHTTPHeaderField: "x-platform")
        request.setValue("granted", forHTTPHeaderField: "x-analytics-consent")
        let session = URLSession(configuration: configuration)
        defer { session.finishTasksAndInvalidate() }
        guard let (_, response) = try? await session.data(for: request),
            let status = (response as? HTTPURLResponse)?.statusCode
        else { return }
        // Refused for good, asking again wouldn't change it.
        let isSettled =
            (200..<300).contains(status)
            || ((400..<500).contains(status) && ![408, 425, 429].contains(status))
        if isSettled { group.forgetDelivered(deliveries.map(\.id)) }
    }
}
