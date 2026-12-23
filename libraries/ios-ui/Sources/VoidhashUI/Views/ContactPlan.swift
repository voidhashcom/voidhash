import Foundation

/// The dragged layer a contact on a scroll view may go to, as the core answers it.
struct DragAround: Equatable {
    /// The `onPointer` handler of the layer's view.
    var handler: UInt32
    /// It takes the contact before the scroll view does.
    var first: Bool
    /// The ends of the content at which it takes over.
    var atStart = true
    var atEnd = true

    init(handler: UInt32, first: Bool, atStart: Bool = true, atEnd: Bool = true) {
        self.handler = handler
        self.first = first
        self.atStart = atStart
        self.atEnd = atEnd
    }

    /// Reads the packed answer of `vhv_surface_drag_around`; `nil` when it is negative.
    init?(packed: Int64) {
        guard packed >= 0 else { return nil }
        self.init(
            handler: UInt32(truncatingIfNeeded: packed), first: packed & 1 << 32 != 0,
            atStart: packed & 1 << 33 != 0, atEnd: packed & 1 << 34 != 0)
    }
}

/// The movements of a contact that a layer takes (`vhv_surface_contact_axes`).
struct ContactAxes: OptionSet {
    let rawValue: UInt8
    static let horizontal = ContactAxes(rawValue: 1)
    static let vertical = ContactAxes(rawValue: 2)
    /// The layer the contact landed on hears every move.
    static let every = ContactAxes(rawValue: 4)
    /// A dragged layer takes the contact as it lands.
    static let landing = ContactAxes(rawValue: 8)
}

/// Who gets a contact that scroll views and dragged layers may both move with
/// (`docs/specs/component-model.md`, "Who owns a contact"): what a host settles itself, from what
/// it saw as the contact landed. The core decides between the layers.
struct ContactPlan {
    /// A scroll view the contact landed in.
    struct Scroll {
        var horizontal: Bool
        /// It lies between the point and the layer that hears the contact.
        var inside: Bool
        /// Its content was at that end as the contact landed. Content that fits is at both.
        var atStart: Bool
        var atEnd: Bool
        var around: DragAround?
    }

    enum Verdict: Equatable {
        /// It has not moved far enough to tell.
        case undecided
        /// The core decides which layer moves, if any.
        case layers
        /// The layer with this handler takes it from a scroll view.
        case handOver(UInt32)
        /// A scroll view may have it.
        case scroll
    }

    /// How far a contact moves before anything is decided, as in the core.
    static let slop = 10.0

    /// Innermost first.
    var scrolls: [Scroll]
    /// How many of `scrolls`, from the innermost, may scroll with it: none around a layer that
    /// hears every move. `nil` for all.
    var reach: Int?

    /// Who has the contact once it moved by (`dx`, `dy`) since it landed.
    func verdict(dx: Double, dy: Double) -> Verdict {
        guard max(abs(dx), abs(dy)) >= Self.slop else { return .undecided }
        // A scroll view between the point and the layer that hears the contact has what moves
        // along it before that layer does.
        if scrolls.contains(where: { $0.inside && Self.along($0, dx, dy) }) {
            return scrolling(dx: dx, dy: dy)
        }
        return .layers
    }

    /// Who has it when no layer the core knows takes it: from the inside out, the first scroll
    /// view along the movement that can still scroll that way, or the layer around one that can't.
    func scrolling(dx: Double, dy: Double) -> Verdict {
        for scroll in scrolls where Self.along(scroll, dx, dy) {
            if let around = scroll.around, around.first { return .handOver(around.handler) }
            // Moving the content's start further in shows what is before it: past the start.
            let pastStart = (scroll.horizontal ? dx : dy) > 0
            guard pastStart ? scroll.atStart : scroll.atEnd else { return .scroll }
            // Without a layer around it, the scroll view around it comes next, as UIKit has it.
            guard let around = scroll.around else { continue }
            return (pastStart ? around.atStart : around.atEnd) ? .handOver(around.handler) : .scroll
        }
        return .scroll
    }

    /// Whether a contact that moved by (`dx`, `dy`) is a scroll view's, also at the end of its
    /// content, where it bounces.
    func scrolls(dx: Double, dy: Double) -> Bool {
        return scrolls.prefix(reach ?? scrolls.count).contains { scroll in
            Self.along(scroll, dx, dy) && !(scroll.atStart && scroll.atEnd)
        }
    }

    private static func along(_ scroll: Scroll, _ dx: Double, _ dy: Double) -> Bool {
        return scroll.horizontal ? abs(dx) > abs(dy) : abs(dy) > abs(dx)
    }
}
