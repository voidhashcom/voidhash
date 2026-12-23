import Foundation

/// A queue in the App Group that one process owns and another may finish for it.
///
/// Extensions are stopped without notice, often with events still queued. Each process keeps its
/// queue in a file of its own, `events/<owner>.ndjson`, and touches it before every request. A file
/// nobody touched for ``silenceSeconds`` belongs to a process that ended or was suspended, and the
/// next one to look, the app or another extension, takes it over by renaming it to a file of its own.
/// Taking over and touching both happen under one lock, so a file has one owner at any time, and only
/// its owner sends what is in it: a process that was suspended finds its file gone when it comes back
/// and forgets the events in it.
///
/// The lock is held for the few file operations of one step and never while waiting: iOS ends a
/// process that is suspended while it holds a lock in an App Group.
///
/// One event can still arrive twice, when its owner is stopped between Voidhash's answer and the
/// write that removes it. Voidhash counts an event id once.
public final class HandoverRecordStore: RecordStore, @unchecked Sendable {
    /// How long a file is left to its owner, longer than one request may take.
    public static let silenceSeconds: Double = 60

    private struct Record: Decodable { let id: String }

    private let directory: URL
    private let diagnostics: DiagnosticEmitter
    private let now: @Sendable () -> Date
    private let queue = DispatchQueue(label: "com.voidhash.sdk.handover")
    private let url: URL
    // Confined to `queue`.
    private var hasFile = false
    /// Ids in the file.
    private var written: Set<String> = []
    /// Ids that were this process's and are another one's to send now.
    private var lost: Set<String> = []
    /// Whether the caller still has to be told that it lost some.
    private var hasLostUnnoticed = false

    /// - Parameter owner: Names this process; no other may use the same one.
    public init(
        directory: AppGroupDirectory, owner: String = UUID().uuidString.lowercased(),
        now: @escaping @Sendable () -> Date = { Date() },
        diagnostics: DiagnosticEmitter = DiagnosticEmitter(nil)
    ) {
        self.directory = directory.events
        self.diagnostics = diagnostics
        self.now = now
        url = directory.events.appendingPathComponent("\(owner).ndjson")
    }

    /// Takes over what silent processes left, and returns it with what this one has.
    public func load() async -> RecordStoreLoad {
        return await run(or: RecordStoreLoad(lines: [], readFailed: true)) {
            self.takeOverSilentFiles()
            guard FileManager.default.fileExists(atPath: self.url.path) else {
                return RecordStoreLoad(lines: [])
            }
            guard let data = try? Data(contentsOf: self.url) else {
                return RecordStoreLoad(lines: [], readFailed: true)
            }
            let lines = Self.lines(data)
            self.written = Set(lines.compactMap(Self.id))
            // Taken back from a process that went silent in turn.
            self.lost.subtract(self.written)
            return RecordStoreLoad(
                lines: lines, droppedPartialRecord: !data.isEmpty && data.last != 0x0A)
        }
    }

    @discardableResult
    public func append(_ lines: [String]) async -> Bool {
        guard !lines.isEmpty else { return true }
        return await run(or: false) {
            self.noticeTakeover()
            let kept = self.hasFile ? (try? Data(contentsOf: self.url)).map(Self.lines) : []
            guard let kept else { return false }
            return self.write(kept + lines)
        }
    }

    @discardableResult
    public func replace(with lines: [String]) async -> Bool {
        return await run(or: false) {
            self.noticeTakeover()
            // What the file held is another process's to send now; what was never in it is not.
            let own = lines.filter { Self.id($0).map { !self.lost.contains($0) } ?? true }
            guard !own.isEmpty else {
                self.remove()
                return true
            }
            self.written = []
            return self.write(own)
        }
    }

    public func clear() async {
        await run(or: ()) {
            self.remove()
        }
    }

    public func keepOwnership() async -> Bool {
        return await run(or: false) {
            self.noticeTakeover()
            guard !self.hasLostUnnoticed else {
                self.hasLostUnnoticed = false
                return false
            }
            if self.hasFile { self.touch() }
            return true
        }
    }

    // MARK: - On the queue, under the lock

    private func noticeTakeover() {
        guard hasFile, !FileManager.default.fileExists(atPath: url.path) else { return }
        hasFile = false
        lost.formUnion(written)
        hasLostUnnoticed = true
        written = []
    }

    private func remove() {
        try? FileManager.default.removeItem(at: url)
        hasFile = false
        written = []
    }

    private func takeOverSilentFiles() {
        noticeTakeover()
        let files =
            (try? FileManager.default.contentsOfDirectory(
                at: directory, includingPropertiesForKeys: nil)) ?? []
        for file in files
        where file.pathExtension == "ndjson" && file.lastPathComponent != url.lastPathComponent {
            guard
                let touched = (try? FileManager.default.attributesOfItem(atPath: file.path))?[
                    .modificationDate] as? Date,
                // Either way: a clock that was set back must not keep a file waiting for years.
                abs(now().timeIntervalSince(touched)) > HandoverRecordStore.silenceSeconds
            else { continue }
            if hasFile {
                guard let theirs = try? Data(contentsOf: file),
                    let mine = try? Data(contentsOf: url)
                else { continue }
                // Written before the other is removed: stopped in between, both hold the same ids.
                guard write(Self.lines(mine) + Self.lines(theirs)) else { continue }
                try? FileManager.default.removeItem(at: file)
            } else if (try? FileManager.default.moveItem(at: file, to: url)) != nil {
                hasFile = true
                touch()
            }
        }
    }

    private func write(_ lines: [String]) -> Bool {
        do {
            try Data((lines.joined(separator: "\n") + "\n").utf8).write(
                to: url, options: FileRecordStore.writingOptions)
            hasFile = true
            written.formUnion(lines.compactMap(Self.id))
            touch()
            return true
        } catch {
            diagnostics.emit(
                .cache, code: "QUEUE_WRITE_FAILED", operation: "queue.write",
                message: "Could not write the extension's queue: \(error.localizedDescription)")
            return false
        }
    }

    private func touch() {
        try? FileManager.default.setAttributes([.modificationDate: now()], ofItemAtPath: url.path)
    }

    /// Runs `work` on the queue, alone among every process using this directory; `failure` when the
    /// lock can't be had, as when the directory can't be created.
    private func run<Value: Sendable>(
        or failure: Value, _ work: @escaping @Sendable () -> Value
    ) async -> Value {
        return await withCheckedContinuation { continuation in
            queue.async {
                try? FileManager.default.createDirectory(
                    at: self.directory, withIntermediateDirectories: true,
                    attributes: FileRecordStore.directoryAttributes)
                let lock = open(self.directory.appendingPathComponent("lock").path, O_CREAT | O_RDWR, 0o600)
                guard lock >= 0 else { return continuation.resume(returning: failure) }
                defer { close(lock) }
                guard flock(lock, LOCK_EX) == 0 else { return continuation.resume(returning: failure) }
                let value = work()
                _ = flock(lock, LOCK_UN)
                continuation.resume(returning: value)
            }
        }
    }

    private static func lines(_ data: Data) -> [String] {
        var lines = String(decoding: data, as: UTF8.self)
            .split(separator: "\n", omittingEmptySubsequences: true).map(String.init)
        // Cut short by a full disk or a power loss.
        if !data.isEmpty, data.last != 0x0A, !lines.isEmpty { lines.removeLast() }
        return lines
    }

    private static func id(_ line: String) -> String? {
        return (try? JSONDecoder().decode(Record.self, from: Data(line.utf8)))?.id
    }
}
