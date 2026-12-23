import CryptoKit
import Foundation
@_spi(VoidhashFlows) import VoidhashCore

#if os(iOS)
    import SwiftUI
#endif

struct LinkResponse: Decodable, Sendable {
    struct Link: Decodable, Sendable {
        let id: String
        let deepLinkPath: String?
        let data: [String: JSONValue]?
        let campaign: [String: JSONValue]?
        let adNetwork: String?
        let clickedAt: String?
    }
    let link: Link?
    let reengagement: ReengagementAnswer.Credit?
}

/// Only a validated code or claim token survives a failed resolve. Never persist an opened URL.
struct PendingLink: Codable, Hashable, Sendable {
    let host: String
    let code: String
    let claim: Bool
    let first: Bool
    let opened: Double
    var idle: Double?

    init?(
        url: URL, config: MeasurementConfig, first: Bool, opened: Double, idle: Double? = nil
    ) {
        let parts = url.path.split(separator: "/")
        guard url.scheme?.lowercased() == "https", let host = url.host?.lowercased(),
            config.linkHosts.contains(where: { $0.lowercased() == host }),
            url.port == nil || url.port == 443, url.user == nil, url.password == nil,
            parts.count == 2, parts[0] == "l" || parts[0] == "o",
            parts[1].utf8.count <= (parts[0] == "o" ? 128 : 512),
            parts[1].allSatisfy({ $0.isASCII && ($0.isLetter || $0.isNumber || "-_.".contains($0)) }
            ),
            parts[1] != ".", parts[1] != ".."
        else { return nil }
        self.host = host
        code = String(parts[1])
        claim = parts[0] == "o"
        self.first = first
        self.opened = opened
        self.idle = idle
    }
}

extension Measurement {
    func open(_ url: URL, measure: Bool) async -> DeepLink {
        let epoch = generation
        let now = clock.now()
        let digest = Data(SHA256.hash(data: Data(url.absoluteString.utf8)))
        let timestamp = clock.monotonicNow()
        recentLinks = recentLinks.filter { timestamp - $0.value < 2000 }
        let duplicate = recentLinks[digest] != nil
        if !duplicate { recentLinks[digest] = timestamp }
        if measure && allowed { await ready() }
        let eligible = measure && allowed && generation == epoch && state.installId != nil
        var params: [String: String] = [:]
        for item in URLComponents(url: url, resolvingAgainstBaseURL: false)?.queryItems ?? [] {
            guard item.name.lowercased() != "referrer", item.value?.contains("://") != true else {
                continue
            }
            if !eligible
                && (InstallMeasurement.touchKeys.contains(item.name) || item.name.hasPrefix("utm_")
                    || item.name.hasPrefix("ad_") || item.name.hasPrefix("vh_"))
            {
                continue
            }
            params[item.name] = item.value ?? ""
        }
        let rawPath = Self.routePath(url)
        let path = rawPath.hasPrefix("/o/") ? "/o" : rawPath
        let basic = DeepLink(
            url: url, path: path, params: params, isDeferred: false, linkId: nil, data: [:],
            campaign: nil, reengagement: nil)
        guard !duplicate else { return basic }
        var idle: Double?
        if eligible {
            idle = state.use?.idle(now)
            markUse(now)
            if let tag = AppleReengagement.tag(in: url) {
                await conversions.reengage(tag: tag, at: now)
            }
        }
        var first = false
        if eligible, state.sawFirstLink != true {
            state.sawFirstLink = true
            if let session = state.firstSession {
                first = sessions.activeIdNow(at: now) == session
            } else if let opened = state.openedAt, state.isNew == true {
                first = now - opened < AnalyticsSessionManager.inactivityTimeoutMilliseconds
            }
            first = first && !config.disabledSources.contains("custom_product_page")
            await save()
        }
        if eligible, allowed, generation == epoch,
            let pending = PendingLink(
                url: url, config: config, first: first, opened: now, idle: idle),
            !config.disabledSources.contains("deferred_link")
        {
            if state.pendingLinks == nil { state.pendingLinks = [] }
            state.pendingLinks?.append(pending)
            await save()
            if let resolved = await resume(pending, original: url, params: params) {
                return resolved
            }
            // A transient failure leaves the code queued. The resolved route will be emitted once.
            if state.pendingLinks?.contains(pending) == true || generation != epoch { return basic }
            first = false
        }
        let values =
            eligible && allowed && generation == epoch
            ? params.filter {
                InstallMeasurement.touchKeys.contains($0.key) && !$0.key.hasPrefix("touch_")
                    && !$0.value.isEmpty && !$0.value.contains("://") && $0.value.count <= 1000
            } : [:]
        let reengagement = reengagement(by: values, opened: now, idle: idle)
        if reengagement != nil { keep(AdOpen(values: values, opened: now, idle: idle)) }
        let link = await recordLink(
            url: url, path: path, params: params, values: values,
            first: first && path == rawPath, opened: now, deferred: false, resolved: nil,
            reengagement: reengagement)
        if reengagement != nil { adOpenReport = Task { await self.reportAdOpens() } }
        return link
    }

    private static func routePath(_ url: URL) -> String {
        guard
            let path = URLComponents(url: url, resolvingAgainstBaseURL: false)?.percentEncodedPath,
            !path.hasPrefix("//"), !path.contains("://")
        else { return "" }
        return path
    }

    @discardableResult
    func resume(_ pending: PendingLink, original: URL? = nil, params: [String: String] = [:]) async
        -> DeepLink?
    {
        guard allowed, let id = state.installId, !config.disabledSources.contains("deferred_link"),
            config.linkHosts.contains(where: { $0.lowercased() == pending.host }),
            gate.allowsOutbound()
        else { return nil }
        guard resolving.insert(pending).inserted else { return nil }
        defer { resolving.remove(pending) }
        let short = "https://\(pending.host)/l/\(pending.code)"
        var body = age(opened: pending.opened, idle: pending.idle)
        body["installId"] = .string(id)
        body[pending.claim ? "token" : "url"] = .string(pending.claim ? pending.code : short)
        // A claimed link may be an invitation, which counts once for a device.
        if pending.claim, let device = referralDeviceId() { body["deviceId"] = .string(device) }
        let requestId = UUID()
        let request = Task { [api, headers, body] in
            var fields = await headers.build()
            fields[SdkHeaders.adAttributionConsentHeader] = "granted"
            try Task.checkCancellation()
            let data = try await api.deviceRequest(
                pending.claim ? "links/claim" : "links/resolve",
                headers: fields, body: body)
            return try JSONDecoder().decode(LinkResponse.self, from: data)
        }
        linkRequests[requestId] = request
        defer { linkRequests[requestId] = nil }
        guard let answer = try? await request.value, allowed, state.installId == id else {
            return nil
        }
        state.pendingLinks?.removeAll { $0 == pending }
        guard let link = answer.link else {
            await save()
            return nil
        }
        let path = URLComponents(string: link.deepLinkPath ?? "")?.percentEncodedPath ?? ""
        var values = (link.campaign ?? [:]).compactMapValues(\.text).filter {
            InstallMeasurement.touchKeys.contains($0.key)
        }
        if let network = link.adNetwork { values["ad_network"] = network }
        guard let url = original ?? URL(string: "https://\(pending.host)" + path) else {
            return nil
        }
        return await recordLink(
            url: url, path: path, params: params, values: values,
            first: pending.first, opened: pending.opened, deferred: pending.claim, resolved: link,
            reengagement: answer.reengagement?.value)
    }

    private func recordLink(
        url: URL, path: String, params: [String: String], values: [String: String],
        first: Bool, opened: Double, deferred: Bool, resolved: LinkResponse.Link?,
        reengagement: DeepLink.Reengagement?
    ) async -> DeepLink {
        var campaign: DeepLink.Campaign?
        if active {
            if !values.isEmpty {
                campaign = .init(
                    adNetwork: values["ad_network"], campaignId: values["ad_campaign_id"],
                    adsetId: values["ad_adset_id"], adId: values["ad_id"])
            }
            var evidence = values.mapValues(JSONValue.string)
            evidence["status"] = .string("answered")
            evidence["kind"] = .string("click")
            evidence["touched_at"] = .string(
                resolved?.clickedAt
                    ?? AnalyticsClient.iso8601(first ? state.openedAt ?? opened : opened))
            evidence["deep_link_path"] = .string(path)
            if let resolved, deferred { evidence["link_id"] = .string(resolved.id) }
            let source = deferred ? "deferred_link" : "custom_product_page"
            let installSource =
                (deferred || first) && !config.disabledSources.contains(source)
                && state.sources?[source] == nil
            if installSource {
                if state.sources == nil { state.sources = [:] }
                state.sources?[source] = evidence
                if state.status != .pending {
                    await credit()
                    await report()
                }
            }
            // A UTM-only open still describes the person even when it cannot earn install credit.
            if !values.isEmpty, !installSource || values["ad_network"] == nil {
                let touch = await makeTouch(evidence, source: "deep_link")
                if allowed { enqueue(touch) }
            }
            await save()
            deliver()
        }
        let result = DeepLink(
            url: url, path: path, params: params, isDeferred: deferred, linkId: resolved?.id,
            data: resolved?.data ?? [:], campaign: allowed ? campaign : nil,
            reengagement: allowed ? reengagement : nil)
        // The app already owns the original URL. Replay only the route and parsed fields.
        var route = URLComponents()
        route.scheme = url.scheme
        route.host = url.host
        route.percentEncodedPath = path
        links.yield(
            DeepLink(
                url: route.url ?? URL(fileURLWithPath: "/"), path: path, params: params,
                isDeferred: deferred, linkId: result.linkId, data: result.data,
                campaign: result.campaign, reengagement: result.reengagement))
        if headers.analyticsConsent.value == .granted {
            var properties: [String: JSONValue] = [
                "$url_path": .string(path), "$is_deferred": .bool(deferred),
            ]
            properties["$url_host"] = url.host.map(JSONValue.string)
            if allowed {
                properties["$link_id"] = resolved.map { .string($0.id) }
                for (key, value) in values
                where key.hasPrefix("utm_") || key == "ad_network" || key == "ad_campaign_id" {
                    properties["$" + key] = .string(value)
                }
            }
            await analytics.capture("$deep_link_opened", properties: properties)
            await analytics.persist()
        }
        return result
    }
}

#if os(iOS)
    extension View {
        /// Forwards incoming URLs without replacing your own SwiftUI URL handler.
        @MainActor public func voidhashDeepLinks(_ client: VoidhashClient) -> some View {
            onOpenURL { url in
                guard client.options.automaticDeepLinks else { return }
                Task { await client.handleDeepLink(url) }
            }
        }
    }
#endif
