import Foundation
import VoidhashCore

/// Only inputs and reply fields reach a preview form. In particular it never shows app action arguments.
struct FlowPreviewField: Decodable, Sendable {
    let name: String
    let type: String
    let `default`: FlowValue?

    func text(for value: FlowValue?) -> String {
        switch value ?? self.default {
        case .string(let value): return value
        case .number(let value): return String(value)
        case .bool(let value): return String(value)
        case .list(let values): return values.joined(separator: ", ")
        case nil: return type == "number" ? "0" : type == "boolean" ? "false" : ""
        }
    }

    func read(_ text: String) -> FlowValue? {
        let trimmed = text.trimmingCharacters(in: .whitespacesAndNewlines)
        switch type {
        case "string": return .string(text)
        case "number":
            guard let number = Double(trimmed), number.isFinite else { return nil }
            return .number(number)
        case "boolean": return Bool(trimmed.lowercased()).map(FlowValue.bool)
        case "list":
            return .list(
                text.components(separatedBy: ",").map {
                    $0.trimmingCharacters(in: .whitespacesAndNewlines)
                }.filter { !$0.isEmpty })
        default: return nil
        }
    }
}

struct FlowPreviewBuild: Decodable, Sendable {
    struct Action: Decodable, Sendable {
        let name: String
        let reply: [FlowPreviewField]
    }

    /// Signed permission to show this build on this device; absent from an older backend.
    struct Lease: Decodable, Sendable {
        let keyId, organizationId, projectId, environment, nonce, signature: String
        let issuedAt, expiresAt: Int64
    }

    let id: String
    let name: String
    let number: Int
    let flowPackage: SdkResolvedFlow.FlowPackage
    let inputs: [FlowPreviewField]
    let actions: [Action]
    let products: [FlowConfigurationProduct]
    let lease: Lease?
}

/// A separate bridge with no access to the client, the store, app handlers, analytics or saved state.
struct FlowPreviewSimulation {
    enum Effect {
        case post(String)
        case choose(String, [String], PaywallBridgeEnvelope)
        case reply(String, [FlowPreviewField], String)
        case finished(String)
        case notice(String)
    }

    let build: FlowPreviewBuild
    var input: [String: FlowValue]
    private var products: [FlowConfigurationProduct]
    private var permissions = ["notifications": "notDetermined", "tracking": "notDetermined"]

    init(build: FlowPreviewBuild, input: [String: FlowValue]? = nil) {
        self.build = build
        self.input = input ?? build.inputs.reduce(into: [:]) { $0[$1.name] = $1.default }
        products = build.products
    }

    func configuration(requestId: String? = nil) -> String {
        let config = FlowConfiguration(
            products: products, variables: [:], input: input, locale: Locale.current.identifier,
            platform: "ios", defaultSelectedProductId: products.first?.id,
            capabilities: FlowCapability.allCases.map { $0.rawValue }, state: nil,
            permissions: permissions)
        return PaywallBridgeProtocol.configureMessage(config, requestId: requestId, warn: { _ in })
    }

    func receive(_ event: PaywallBridgeEnvelope) -> [Effect] {
        switch event.type {
        case .refresh:
            return [.post(PaywallBridgeProtocol.statusMessage(.unavailable, requestId: event.requestId))]
        case .ready: return [.post(configuration(requestId: event.requestId))]
        case .close: return [.finished("Dismissed")]
        case .finish: return [.finished(event.string("result") ?? "Finished")]
        case .purchase, .restore:
            let buying = event.type == .purchase
            return [
                .post(PaywallBridgeProtocol.statusMessage(
                    buying ? .buying : .restoring, requestId: event.requestId,
                    productId: event.string("productId"))),
                .choose(
                    buying ? "Simulate purchase" : "Simulate restore",
                    buying ? ["Purchase succeeds", "User cancels", "Purchase fails"]
                        : ["Restore succeeds", "Nothing to restore", "Restore fails"], event),
            ]
        case .requestPermission:
            let permission = event.string("permission") ?? ""
            return [.choose("Simulate \(permission) permission", ["Allow", "Deny", "Unavailable"], event)]
        case .appAction:
            guard let id = event.requestId, let name = event.string("name") else { return [] }
            return [.reply(name, build.actions.first { $0.name == name }?.reply ?? [], id)]
        case .openExternal: return [.notice("Link simulated. No browser opened.")]
        case .setAttribute: return [.notice("Attribute simulated. No changes saved.")]
        case .track, .log, .state, .screen: return []
        }
    }

    mutating func answer(_ event: PaywallBridgeEnvelope, choice: Int) -> [Effect] {
        let id = event.requestId
        if event.type == .requestPermission, let name = event.string("permission") {
            let result = choice == 0 ? "granted" : choice == 1 ? "denied" : "unavailable"
            permissions[name] = result
            return [
                .post(PaywallBridgeProtocol.permissionsContextMessage([name: result])),
                .post(PaywallBridgeProtocol.successResponse(
                    .requestPermission, requestId: id, data: ["result": result])),
            ]
        }
        let buying = event.type == .purchase
        if choice != 0 {
            let status: PaywallBridgeStatus =
                buying ? (choice == 1 ? .cancelled : .failure) : (choice == 1 ? .empty : .unreadable)
            let cancelled = buying && choice == 1
            let message = cancelled ? "Purchase cancelled"
                : choice == 1 ? "No purchases to restore" : "Simulated failure"
            return [
                .post(PaywallBridgeProtocol.statusMessage(
                    status, requestId: id, reason: status == .failure ? "SIMULATED_FAILURE" : nil)),
                .post(PaywallBridgeProtocol.errorResponse(
                    event.type, code: "ACTION_FAILED", message: message, requestId: id)),
            ]
        }
        let product = event.string("productId")
        let ends = event.bool("endsFlow") ?? (!buying || (build.flowPackage.shouldEndFlowOnPurchase ?? true))
        var effects: [Effect] = []
        if !ends {
            for index in products.indices { products[index].introEligible = false }
            if let message = PaywallBridgeProtocol.productsMessage(products, warn: { _ in }) {
                effects.append(.post(message))
            }
        }
        effects.append(.post(PaywallBridgeProtocol.statusMessage(
            buying ? .purchased : .restored, requestId: id, productId: product)))
        effects.append(.post(PaywallBridgeProtocol.successResponse(
            event.type, requestId: id, data: product.map { ["productId": $0] })))
        if ends { effects.append(.finished(buying ? "Purchase simulated" : "Restore simulated")) }
        return effects
    }
}
