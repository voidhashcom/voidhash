import Foundation

#if canImport(FoundationNetworking)
    import FoundationNetworking
#endif

/// URLSession backed client for the `/api/v1/sdk/*` endpoints.
///
/// Request and response shapes mirror `packages/generated-clients/src/core/generated.ts`. Header
/// dictionaries are built by ``SdkHeaders`` and passed in per call so the caller controls the
/// distinct id and nonce; they hold raw values and are made wire-safe here, at the transport
/// boundary, by ``SdkHeaders/encodedForTransport(_:)``.
public final class VoidhashApiClient: Sendable {
    /// Default production API origin.
    public static let defaultBaseUrl = URL(string: "https://api.voidhash.com")!

    private let baseUrl: URL
    private let session: URLSession
    private let identityTokens: IdentityTokens?

    /// - Parameters:
    ///   - baseUrl: API origin.
    ///   - session: Transport. Defaults to ``NetworkPolicy/defaultSession``, which carries the
    ///     SDK request and resource timeouts.
    ///   - identityTokens: The identity tokens of the app's `identityToken` callback, sent with
    ///     every request that acts for a person; `nil` for an app without one.
    public init(
        baseUrl: URL = VoidhashApiClient.defaultBaseUrl,
        session: URLSession = NetworkPolicy.defaultSession,
        identityTokens: IdentityTokens? = nil
    ) {
        self.baseUrl = baseUrl
        self.session = session
        self.identityTokens = identityTokens
    }

    /// `GET /api/v1/sdk/schema`
    public func getSchema(headers: [String: String]) async throws -> RuntimeSchema {
        let data = try await send(method: "GET", path: "/api/v1/sdk/schema", headers: headers, identity: .none)
        return try decode(RuntimeSchema.self, from: data)
    }

    /// `GET /api/v1/sdk/person` — `nil` when the backend answers that this identity has no
    /// person (a `404` tagged ``VoidhashApiError/personNotFoundTag``).
    ///
    /// Any other `404` — an edge page, a proxy, a route missing during a deploy — is thrown like
    /// any other failure, so a cached snapshot is never erased by something that is not the
    /// backend's answer.
    ///
    /// - Parameter isAuthenticationProbe: The request only finds out whether the publishable key is
    ///   accepted again, so the app is not asked for an identity token.
    public func getPerson(headers: [String: String], isAuthenticationProbe: Bool = false)
        async throws -> SdkPerson?
    {
        do {
            let data = try await send(
                method: "GET", path: "/api/v1/sdk/person", headers: headers,
                identity: isAuthenticationProbe ? .held : .caller)
            return try decode(SdkPerson.self, from: data)
        } catch let error as VoidhashApiError
            where error.statusCode == 404 && error.tag == VoidhashApiError.personNotFoundTag
        {
            return nil
        }
    }

    /// `POST /api/v1/sdk/identify`
    public func identify(headers: [String: String], body: SdkIdentifyBody) async throws -> SdkPerson
    {
        let data = try await send(
            method: "POST", path: "/api/v1/sdk/identify", headers: headers, body: body,
            // It acts for the user it links to, not for the anonymous id it links from.
            identity: .person(body.distinctId))
        return try decode(SdkPerson.self, from: data)
    }

    /// `POST /api/v1/sdk/person/traits`
    public func setPersonTraits(headers: [String: String], body: SdkPersonTraitsBody) async throws
        -> SdkPerson
    {
        // An agreement to ad data sharing is withdrawn whether or not there is a token.
        let isWithdrawal =
            body.email == nil && body.name == nil && body.traits?.isEmpty == false
            && (body.traits ?? [:]).allSatisfy {
                PersonWrite.adConsentTraits.contains($0.key) && $0.value == .bool(false)
            }
        let data = try await send(
            method: "POST", path: "/api/v1/sdk/person/traits", headers: headers, body: body,
            identity: isWithdrawal ? .optional : .caller)
        return try decode(SdkPerson.self, from: data)
    }

    /// `POST /api/v1/sdk/person/traits`, for one `updatePerson` call.
    public func updatePerson(headers: [String: String], body: SdkPersonOperationsBody) async throws
        -> SdkPerson
    {
        let data = try await send(
            method: "POST", path: "/api/v1/sdk/person/traits", headers: headers, body: body)
        return try decode(SdkPerson.self, from: data)
    }

    /// A targeting hint is only ever built while the end user agrees to attribution.
    private func attributed(_ headers: [String: String], _ hint: [String: JSONValue]?)
        -> [String: String]
    {
        guard hint != nil else { return headers }
        return headers.merging([SdkHeaders.adAttributionConsentHeader: "granted"]) { $1 }
    }

    /// `POST /api/v1/sdk/evaluate-flags`
    ///
    /// - Parameter reportsExposure: Whether the caller reports the flags the app reads, so an A/B
    ///   test that counts reads counts nobody for this request.
    /// - Parameter context: Attributes to evaluate with before the person's stored ones.
    public func evaluateFlags(
        headers: [String: String], flagKeys: [String]? = nil,
        attribution: [String: JSONValue]? = nil, reportsExposure: Bool = false,
        context: [String: JSONValue]? = nil
    ) async throws
        -> SdkFeatureFlagsResponse
    {
        var body = SdkEvaluateFlagsBody(flagKeys: flagKeys)
        body.attribution = attribution
        body.reportsExposure = reportsExposure ? true : nil
        body.context = context.map { SdkEvaluateFlagsBody.Context(traits: $0) }
        let data = try await send(
            method: "POST", path: "/api/v1/sdk/evaluate-flags",
            headers: attributed(headers, attribution), body: body)
        return try decode(SdkFeatureFlagsResponse.self, from: data)
    }

    /// `POST /api/v1/sdk/resolve-paywall` — a JSON `null` body means the location resolves to
    /// nothing. An empty body is thrown as an invalid response.
    ///
    /// - Parameter engine: The paywall engine the app links, so the backend serves only a flow it
    ///   can show; `nil` without one.
    /// - Parameter interfaceRevision: The revision of the location's interface the app was
    ///   built against, so the backend serves only a flow that app satisfies; 0 for none.
    /// - Parameter reportsExposure: Whether the SDK reports the answer's A/B test exposure itself;
    ///   without it the backend counts the person on resolving.
    @_spi(VoidhashFlows)
    public func resolveFlow(
        headers: [String: String], locationSlug: String, engine: FlowEngineCapabilities? = nil,
        interfaceRevision: Int = 0, reportsExposure: Bool, attribution: [String: JSONValue]? = nil
    ) async throws -> SdkResolvedFlow? {
        var body = SdkResolveFlowBody(
            locationSlug: locationSlug, interfaceRevision: interfaceRevision,
            reportsExposure: reportsExposure)
        body.attribution = attribution
        let data = try await send(
            method: "POST", path: "/api/v1/sdk/resolve-paywall",
            headers: attributed(headers, attribution)
                .merging(engine?.headers ?? [:]) { _, reported in reported },
            // Without a token Voidhash answers with what anyone would be shown.
            body: body, identity: .optional)
        if isNullBody(data.body) {
            return nil
        }
        return try decode(SdkResolvedFlow.self, from: data)
    }

    /// `POST /api/v1/sdk/sync-transaction`
    public func syncTransaction(headers: [String: String], body: SdkSyncTransactionBody)
        async throws -> SdkSyncTransactionResponse
    {
        let data = try await send(
            method: "POST", path: "/api/v1/sdk/sync-transaction", headers: headers, body: body)
        return try decode(SdkSyncTransactionResponse.self, from: data)
    }

    /// `POST /api/v1/sdk/promotional-offer-signature` — signs an App Store promotional offer for
    /// the calling person. Fails with the tag ``VoidhashApiError/promotionalOfferUnavailableTag``
    /// when the server will not sign it.
    public func signPromotionalOffer(
        headers: [String: String], body: SdkPromotionalOfferSignatureBody
    ) async throws -> SdkPromotionalOfferSignature {
        let data = try await send(
            method: "POST", path: "/api/v1/sdk/promotional-offer-signature", headers: headers,
            body: body)
        return try decode(SdkPromotionalOfferSignature.self, from: data)
    }

    /// `POST /api/v1/sdk/development/purchase` — records a simulated purchase. Only valid from a
    /// debug build with the project's test publishable key; the backend rejects it otherwise.
    public func developmentPurchase(headers: [String: String], body: SdkDevelopmentPurchaseBody)
        async throws -> Bool
    {
        let data = try await send(
            method: "POST", path: "/api/v1/sdk/development/purchase", headers: headers, body: body)
        let response = try decode(SdkSyncTransactionResponse.self, from: data)
        return response.accepted
    }

    /// Opens or checks the SDK's temporary preview session. Its credentials travel only in the body.
    @_spi(VoidhashFlows)
    public func flowPreview(headers: [String: String], body: [String: JSONValue]) async throws -> Data {
        let path = body["token"] == nil ? "/api/v1/sdk/flow-previews" : "/api/v1/sdk/flow-previews/poll"
        return try await send(
            method: "POST", path: path, headers: headers, body: body, identity: .none
        ).body
    }

    /// Asks for a short link of the person `headers` name.
    @_spi(VoidhashFlows)
    public func createLink(headers: [String: String], body: [String: JSONValue]) async throws
        -> Data
    {
        return try await send(
            method: "POST", path: "/api/v1/sdk/links/", headers: headers, body: body
        ).body
    }

    /// Redeems the link to a web purchase `url` for the person `headers` name.
    @_spi(VoidhashFlows)
    public func redeem(headers: [String: String], url: String) async throws -> Data {
        return try await send(
            method: "POST", path: "/api/v1/sdk/links/redeem", headers: headers, body: ["url": url]
        ).body
    }

    /// Device registration and measurement calls made by the native client.
    @_spi(VoidhashFlows)
    public func deviceRequest(
        _ path: String, headers: [String: String], body: [String: String]? = nil
    ) async throws -> Data {
        let identity: RequestIdentity
        switch path {
        case "measurement-config":
            identity = .none
        case "push-devices/unregister":
            identity = .optional
        default:
            identity = .caller
        }
        return try await send(
            method: body == nil ? "GET" : "POST", path: "/api/v1/sdk/" + path,
            headers: headers, body: body, identity: identity
        ).body
    }

    /// `PUT /api/v1/sdk/push-topics/{topicId}` — subscribes the calling person to a push topic, or
    /// unsubscribes them, as they chose at `chosenAt`, an ISO 8601 timestamp.
    @_spi(VoidhashFlows)
    public func setPushTopic(
        _ topicId: String, headers: [String: String], isSubscribed: Bool, chosenAt: String
    ) async throws {
        struct Body: Encodable {
            let isSubscribed: Bool
            let chosenAt: String
        }
        let allowed = CharacterSet.alphanumerics.union(CharacterSet(charactersIn: "-_"))
        let id = topicId.addingPercentEncoding(withAllowedCharacters: allowed) ?? topicId
        _ = try await send(
            method: "PUT", path: "/api/v1/sdk/push-topics/" + id, headers: headers,
            body: Body(isSubscribed: isSubscribed, chosenAt: chosenAt))
    }

    /// ``deviceRequest(_:headers:body:)`` with a body whose values are not all text.
    @_spi(VoidhashFlows)
    public func deviceRequest(
        _ path: String, headers: [String: String], body: [String: JSONValue]
    ) async throws -> Data {
        let identity: RequestIdentity
        switch path {
        // A delivery is the device's, whoever is signed in.
        case "push-notifications/delivered":
            identity = .none
        // The answer opens a screen, so the app is not asked for a token. Without one Voidhash
        // credits only the person the install was recorded for.
        case "links/resolve":
            identity = .held
        case "links/open":
            identity = .optional
        default:
            identity = .caller
        }
        return try await send(
            method: "POST", path: "/api/v1/sdk/" + path, headers: headers, body: body,
            identity: identity
        ).body
    }

    /// Whose identity token a request carries.
    private enum RequestIdentity {
        /// Nobody's: the answer is the same for everyone.
        case none
        /// The person in `x-distinct-id`.
        case caller
        /// Someone other than the one in `x-distinct-id`.
        case person(String)
        /// The person in `x-distinct-id`, though Voidhash answers the request without a token too.
        case optional
        /// The person in `x-distinct-id`, if a token is held already.
        case held
    }

    private func send(
        method: String,
        path: String,
        headers: [String: String],
        body: (any Encodable)? = nil,
        identity: RequestIdentity = .caller
    ) async throws -> (body: Data, statusCode: Int) {
        let origin =
            baseUrl.absoluteString.hasSuffix("/")
            ? String(baseUrl.absoluteString.dropLast()) : baseUrl.absoluteString
        guard let url = URL(string: origin + path) else {
            throw VoidhashApiError.invalidResponse("Invalid request url: \(origin)\(path)")
        }

        var request = URLRequest(url: url)
        request.httpMethod = method
        for (name, value) in SdkHeaders.encodedForTransport(headers) {
            request.setValue(value, forHTTPHeaderField: name)
        }

        if let body {
            request.setValue("application/json", forHTTPHeaderField: "content-type")
            do {
                request.httpBody = try JSONEncoder().encode(body)
            } catch {
                throw VoidhashApiError.requestEncodingFailed(
                    "Failed to encode request body: \(error.localizedDescription)")
            }
        }

        var person = headers[SdkHeaders.distinctIdHeader]
        var isOptional = false
        var asks = true
        switch identity {
        case .none:
            person = nil
        case .caller:
            break
        case .person(let other):
            person = other
        case .optional:
            isOptional = true
        case .held:
            asks = false
        }
        guard let identityTokens, let person else {
            return try await exchange(request, canSign: identityTokens != nil)
        }
        return try await identityTokens.send(for: person, isOptional: isOptional, asks: asks) {
            [request] token in
            var request = request
            if let token {
                request.setValue(token, forHTTPHeaderField: IdentityTokens.header)
            }
            return try await self.exchange(request, canSign: true)
        }
    }

    /// Sends `request` once. With `canSign`, a refusal over its identity token is not final.
    private func exchange(_ request: URLRequest, canSign: Bool) async throws
        -> (body: Data, statusCode: Int)
    {
        let data: Data
        let response: URLResponse
        do {
            (data, response) = try await session.data(for: request)
        } catch {
            // A cancelled task surfaces as `URLError.cancelled`; reporting it as a transport
            // failure would count it against the host's breaker and let callers treat a caller
            // that went away as an outage.
            if Task.isCancelled || (error as? URLError)?.code == .cancelled {
                throw CancellationError()
            }
            throw VoidhashApiError.network(
                error.localizedDescription,
                isDeviceOffline: NetworkPolicy.isDeviceOffline(error))
        }

        guard let httpResponse = response as? HTTPURLResponse else {
            throw VoidhashApiError.invalidResponse("Response was not an HTTP response")
        }

        guard (200..<300).contains(httpResponse.statusCode) else {
            let error = VoidhashApiError.http(
                statusCode: httpResponse.statusCode,
                body: data,
                retryAfterMilliseconds: NetworkPolicy.retryAfterMilliseconds(
                    header: httpResponse.value(forHTTPHeaderField: "retry-after"),
                    body: data,
                    now: Date().timeIntervalSince1970 * 1000)
            )
            throw canSign ? error.awaitingIdentityToken() : error
        }

        return (data, httpResponse.statusCode)
    }

    private func decode<Value: Decodable>(
        _ type: Value.Type, from response: (body: Data, statusCode: Int)
    ) throws -> Value {
        do {
            return try JSONDecoder().decode(type, from: response.body)
        } catch {
            // Only a JSON object can be the backend's own answer, which this SDK then failed to
            // read in full. A page, an empty body, an array or a scalar came from something in
            // front of it, and its status says nothing.
            let isObject = (try? JSONSerialization.jsonObject(with: response.body)) is [String: Any]
            throw VoidhashApiError.invalidResponse(
                "Failed to decode response: \(error)",
                statusCode: isObject ? response.statusCode : nil)
        }
    }

    // Only the JSON literal is the backend's "nothing assigned". An empty body comes from
    // something in front of it and fails to decode like any other answer that is not the
    // backend's, so it never erases a cached paywall.
    private func isNullBody(_ data: Data) -> Bool {
        return String(decoding: data, as: UTF8.self)
            .trimmingCharacters(in: .whitespacesAndNewlines) == "null"
    }
}

extension VoidhashApiClient: SchemaFetching {
    public func fetchSchema(headers: [String: String]) async throws -> RuntimeSchema {
        return try await getSchema(headers: headers)
    }
}
