import Foundation
import VoidhashCore

/// What one client keeps for ``VoidhashPush``: the device, the foreground handler and the taps.
final class PushHandling: @unchecked Sendable {
    /// How long a foreground handler may take before the notification is shown without it.
    static let foregroundAnswerMilliseconds: Double = 2_000

    let opens: PushOpens
    /// Feeds ``VoidhashPush/opened()``. Keeps the taps made before the app listens.
    let opened = UpdateBroadcaster<PushOpened>(keepsWhileUnsubscribed: 50)

    private let device: any PushDevice
    private let files: PushExtensionFiles?
    private let clock: any VoidhashClock
    private let warn: VoidhashWarningHandler
    private let lock = NSLock()
    private var handler: (@Sendable (PushMessage) async -> PushPresentation)?

    init(
        device: any PushDevice, cache: CacheManager, clock: any VoidhashClock,
        files: PushExtensionFiles?, warn: @escaping VoidhashWarningHandler
    ) {
        self.device = device
        self.files = files
        self.clock = clock
        self.warn = warn
        opens = PushOpens(cache: cache)
    }

    var foregroundHandler: (@Sendable (PushMessage) async -> PushPresentation)? {
        get { lock.withLock { handler } }
        set { lock.withLock { handler = newValue } }
    }

    func permission() async -> PushPermission? {
        return await device.permission()
    }

    func request(openSettingsIfDenied: Bool, provisional: Bool) async -> PushPermission {
        guard let current = await device.permission() else { return .notDetermined }
        switch current {
        case .granted:
            break
        case .provisional where provisional:
            break
        case .denied:
            if openSettingsIfDenied { await device.openSettings() }
        // Quiet notifications the end user never chose: asking still shows the prompt.
        case .notDetermined, .provisional:
            do {
                try await device.request(provisional: provisional)
            } catch {
                warn("Asking for notification permission failed: \(error.localizedDescription)")
            }
        }
        return await device.permission() ?? current
    }

    func setBadgeCount(_ count: Int) async {
        files?.setBadgeCount(count)
        do {
            try await device.setBadgeCount(count)
        } catch {
            warn("Setting the badge failed: \(error.localizedDescription)")
        }
    }

    /// Asks the app's handler about a notification that arrived while the app is open.
    func presentation(of message: PushMessage) async -> PushPresentation {
        guard let handler = foregroundHandler else { return .show }
        let race = FirstAcrossTheLine<PushPresentation>()
        return await withCheckedContinuation { continuation in
            let answer = Task { race.resume(continuation, with: await handler(message)) }
            Task { [clock] in
                await clock.sleep(milliseconds: PushHandling.foregroundAnswerMilliseconds)
                race.resume(continuation, with: .show)
                answer.cancel()
            }
        }
    }
}

/// Where notifications the operating system reports wait for the client: iOS tells of the tap that
/// started the app before the app may have configured one.
final class PushInbox: @unchecked Sendable {
    static let shared = PushInbox(activation: .shared)

    private static let limit = 50

    private let lock = NSLock()
    private let activation: AppActivation
    private weak var client: VoidhashClient?
    private var early: [(push: PushOpened, deliveredAt: Double, openedAt: Double)] = []

    init(activation: AppActivation = AppActivation()) {
        self.activation = activation
    }

    /// Hands the taps to `client` from now on, starting with the ones that waited.
    func attach(_ client: VoidhashClient) {
        activation.observe()
        lock.withLock {
            self.client = client
            for (push, deliveredAt, openedAt) in early {
                client.pushOpened(push, deliveredAt: deliveredAt, openedAt: openedAt)
            }
            early = []
        }
    }

    func opened(_ message: PushMessage, actionId: String?, deliveredAt: Double? = nil) {
        let push = PushOpened(
            message: message, actionId: actionId, launchedApp: !activation.wasActive)
        let openedAt = Date().timeIntervalSince1970 * 1000
        let deliveredAt = deliveredAt ?? openedAt
        lock.withLock {
            if let client, !client.isShutDown {
                client.pushOpened(push, deliveredAt: deliveredAt, openedAt: openedAt)
                return
            }
            early.append((push, deliveredAt, openedAt))
            if early.count > PushInbox.limit { early.removeFirst() }
        }
    }

    func presentation(of message: PushMessage) async -> PushPresentation {
        guard let client = lock.withLock({ client }) else { return .show }
        client.pushArrived(message, at: Date().timeIntervalSince1970 * 1000)
        // One sent before Voidhash knew the app's switch is off.
        guard await client.isPushEnabled() else { return .hide }
        return await client.pushHandling.presentation(of: message)
    }
}
