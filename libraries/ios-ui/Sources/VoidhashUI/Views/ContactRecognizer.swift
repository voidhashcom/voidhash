#if os(iOS)
    import UIKit
    import UIKit.UIGestureRecognizerSubclass

    /// Settles with the core whether a dragged layer or a scroll view moves with a touch
    /// (``ContactPlan``). It looks only at touches a layer may drag with; for every other one it
    /// fails as the touch lands, so scrolling starts as it does without it.
    ///
    /// The scroll views under such a touch wait for this recognizer, so it recognizes when a
    /// layer takes the touch, which cancels it for the views under it and so any press, and
    /// fails when a scroll view may have it. Until then, and for as long as a layer has the
    /// touch, it reports the touch to the core instead of the view it landed on: a scroll view
    /// hands touches to its subviews late.
    ///
    /// A layer around the one it landed on that hears every move hears it too. Once the finger
    /// moves and nothing inside that layer scrolls, the touch is the layer's: no press comes of
    /// it, and nothing around the layer scrolls. A text field is like a button until it has the
    /// focus, and keeps its touches from then on. A native component always keeps its own: the
    /// layer hears a tap on it land and lift, and no more once the finger moves.
    ///
    /// Only the finger's movement reaches a layer. A fling and an indirect scroll are the
    /// scroll view's.
    @MainActor
    final class ContactRecognizer: UIGestureRecognizer, UIGestureRecognizerDelegate {
        private struct Contact {
            let touch: UITouch
            let id: Int64
            /// The innermost view under it that hears pointers; `nil` for a component that
            /// keeps its touches.
            let landed: NodeView?
            /// The layers around `landed` that hear every move, whichever layer moves, innermost
            /// first.
            let listeners: [NodeView]
            /// The text field it landed on, which has it once a long press focuses it.
            let field: TextInputNodeView?
            /// The component it landed on.
            let component: UIView?
            let plan: ContactPlan
            /// Where it landed, in the recognizer's view.
            let origin: CGPoint
            /// The view it is reported to, besides `listeners`.
            var target: NodeView?
            /// `landed` hears every move.
            let every: Bool
            /// A layer has it until it lifts, and the views have heard it end.
            var settled = false
            /// A layer takes it as it lands, but what is under it comes first: the core
            /// hears nothing yet.
            var waits: Bool
            /// The view it landed on has the touch too, and presses if it stays a tap.
            var adopted = false
        }

        private weak var host: NodeHost?
        private var contact: Contact?
        /// The last contact, which lifted as a tap: its view may get the touch only now.
        private var tapped: Contact?

        init(host: NodeHost) {
            self.host = host
            super.init(target: nil, action: nil)
            delaysTouchesBegan = false
            delaysTouchesEnded = false
            delegate = self
        }

        // MARK: - The view under the touch

        /// `view` got `touch`. Returns the pointer id it already has, while this recognizer
        /// reports it.
        func adopt(_ touch: UITouch, by view: NodeView) -> Int64? {
            if let contact, contact.touch === touch, contact.target === view {
                self.contact?.adopted = true
                return contact.id
            }
            if let tapped, tapped.touch === touch, tapped.landed === view {
                return tapped.id
            }
            return nil
        }

        // MARK: - Touches

        override func touchesBegan(_ touches: Set<UITouch>, with event: UIEvent) {
            tapped = nil
            guard contact == nil, touches.count == 1, let touch = touches.first,
                let view = touch.view,
                let landing = landing(on: view, at: touch.location(in: self.view))
            else {
                // Another finger beside a contact goes to the view under it.
                if contact != nil {
                    touches.forEach { ignore($0, for: event) }
                } else {
                    state = .failed
                }
                return
            }
            began(landing, touch: touch, at: touch.location(in: self.view))
        }

        override func touchesMoved(_ touches: Set<UITouch>, with event: UIEvent) {
            guard let contact, touches.contains(contact.touch) else { return }
            if platformTook(contact.touch) {
                cancelContact()
                state = state == .possible ? .failed : .cancelled
                return
            }
            moved(to: contact.touch.location(in: view))
        }

        override func touchesEnded(_ touches: Set<UITouch>, with event: UIEvent) {
            guard let contact, touches.contains(contact.touch) else { return }
            listen(contact, phase: 2)
            report(contact, phase: 2)
            self.contact = nil
            if state == .possible {
                tapped = contact.adopted ? nil : contact
                state = .failed
            } else {
                state = .ended
            }
        }

        override func touchesCancelled(_ touches: Set<UITouch>, with event: UIEvent) {
            guard let contact, touches.contains(contact.touch) else { return }
            cancelContact()
            state = state == .possible ? .failed : .cancelled
        }

        /// Also called when another recognizer won and this one never heard the end.
        override func reset() {
            super.reset()
            cancelContact()
        }

        private struct Landing {
            let view: NodeView?
            let listeners: [NodeView]
            let field: TextInputNodeView?
            let component: UIView?
            let plan: ContactPlan
            let every: Bool
            let waits: Bool
            /// The scroll views around a layer that hears every move, which don't scroll with it.
            let still: [UIScrollView]
        }

        /// What a touch on `view` may move; `nil` when no layer moves with it.
        private func landing(on view: UIView, at point: CGPoint) -> Landing? {
            guard let host else { return nil }
            var landed: NodeView?
            var component: UIView?
            var field: TextInputNodeView?
            var link = false
            var around: [NodeView] = []
            var scrolls: [(node: ScrollNodeView, inside: Bool)] = []
            var current: UIView? = view
            while let next = current, next !== self.view {
                if landed == nil, scrolls.isEmpty {
                    if let found = next as? TextInputNodeView {
                        if found.field.isFirstResponder { return nil }
                        field = found
                    }
                    if (next as? ExternalNodeView)?.component != nil { component = next }
                    if let text = next as? TextNodeView, text === view {
                        link = text.pressableRun(at: text.convert(point, from: self.view)) != nil
                    }
                }
                if let node = next as? NodeView {
                    if node.handler("onPointer") != nil {
                        if landed == nil, component == nil { landed = node } else { around.append(node) }
                    }
                    if let scroll = node as? ScrollNodeView, scroll.scrolls { scrolls.append((scroll, landed == nil)) }
                }
                current = next.superview
            }
            let axes = landed.map { host.contactAxes($0.id) } ?? []
            let every = axes.contains(.every)
            let listeners = around.filter { host.contactAxes($0.id).contains(.every) }
            // Nothing around the innermost layer that hears every move scrolls with it.
            let hears = every ? landed : listeners.first
            let reach = scrolls.filter { scroll, _ in
                hears.map { scroll.isDescendant(of: $0) } ?? true
            }.count
            let plan = ContactPlan(
                scrolls: scrolls.map { scroll, inside in
                    ContactPlan.Scroll(
                        horizontal: scroll.scrollsHorizontally, inside: inside && component == nil,
                        atStart: scroll.atStart, atEnd: scroll.atEnd,
                        around: every || component != nil ? nil : host.dragAround(scroll.id))
                }, reach: reach)
            guard
                !axes.isEmpty || !listeners.isEmpty
                    || landed != nil && plan.scrolls.contains(where: { $0.around != nil })
            else {
                return nil
            }
            return Landing(
                view: landed, listeners: listeners, field: field, component: component,
                plan: plan, every: every,
                // A text field and a link have a press of their own, which a button around them
                // doesn't show.
                waits: axes.contains(.landing) && plan.scrolls.contains(where: \.inside)
                    || !every && landed != nil && (field != nil || link),
                still: scrolls.dropFirst(reach).map(\.node.scrollView))
        }

        private func began(_ landing: Landing, touch: UITouch, at point: CGPoint) {
            guard let host else { return }
            let contact = Contact(
                touch: touch, id: host.nextPointerId(), landed: landing.view,
                listeners: landing.listeners, field: landing.field,
                component: landing.component, plan: landing.plan, origin: point,
                target: landing.view, every: landing.every, waits: landing.waits)
            // Off and on lets go of the touch, for as long as it lasts.
            for scroll in landing.still where scroll.panGestureRecognizer.isEnabled {
                scroll.panGestureRecognizer.isEnabled = false
                scroll.panGestureRecognizer.isEnabled = true
            }
            self.contact = contact
            // The core keeps the last view it hears of as the one it landed on.
            listen(contact, phase: 0)
            report(contact, phase: 0)
            if landing.view != nil, !landing.every, !landing.waits,
                host.contactClaim(contact.id) == .owned
            {
                take(contact)
            }
        }

        private func moved(to point: CGPoint) {
            guard var contact, let host else { return }
            if !contact.settled, contact.field?.field.isFirstResponder == true {
                release(contact)
                return
            }
            listen(contact, phase: 1)
            if contact.settled {
                report(contact, phase: 1)
                if state == .began || state == .changed { state = .changed }
                return
            }
            let dx = point.x - contact.origin.x
            let dy = point.y - contact.origin.y
            var verdict = contact.plan.verdict(dx: dx, dy: dy)
            guard let landed = contact.landed else {
                // What is used with the finger's movement keeps it.
                if verdict != .undecided { release(contact) }
                return
            }
            // The view it landed on sees it move, unless a scroll view in it may have it.
            if contact.every {
                report(contact, phase: 1)
                if verdict == .layers {
                    take(contact)
                    return
                }
            } else if verdict == .layers
                || verdict == .undecided && !contact.waits
                    && !contact.plan.scrolls.contains(where: \.inside)
            {
                if contact.waits {
                    contact.waits = false
                    self.contact = contact
                    report(contact, phase: 0, at: contact.origin)
                }
                report(contact, phase: 1)
                let claim = host.contactClaim(contact.id)
                if claim == .owned {
                    take(contact)
                    return
                }
                if verdict == .layers {
                    verdict = claim == .undecided ? .undecided : contact.plan.scrolling(dx: dx, dy: dy)
                }
            }
            switch verdict {
            case .undecided, .layers:
                break
            case .handOver(let handler):
                host.sampleTime(contact.touch.timestamp)
                guard let target = Self.view(hearing: handler, around: landed), let view,
                    host.handOver(
                        handler, pointer: contact.id, origin: target.convert(contact.origin, from: view),
                        at: target.convert(point, from: view))
                else {
                    settle(contact, dx: dx, dy: dy)
                    return
                }
                contact.target = target
                contact.waits = false
                take(contact)
            case .scroll:
                settle(contact, dx: dx, dy: dy)
            }
        }

        /// No dragged layer moves with the contact: a scroll view has it, or else the layer
        /// around it that hears every move.
        private func settle(_ contact: Contact, dx: Double, dy: Double) {
            guard contact.every || !contact.listeners.isEmpty, !contact.plan.scrolls(dx: dx, dy: dy)
            else {
                release(contact)
                return
            }
            var contact = contact
            if !contact.every {
                report(contact, phase: 3)
                contact.target = nil
            }
            take(contact)
        }

        /// A layer has the contact until it lifts: nothing scrolls and nothing is pressed.
        private func take(_ contact: Contact) {
            self.contact = contact
            self.contact?.settled = true
            state = .began
        }

        /// No layer moves with the contact. The view it landed on reports the rest of it, if
        /// the scroll views leave it that.
        private func release(_ contact: Contact) {
            self.contact = nil
            listen(contact, phase: 3)
            if contact.adopted {
                contact.landed?.reportsTouch(contact.touch)
            } else {
                report(contact, phase: 3)
            }
            state = .failed
        }

        private func cancelContact() {
            guard let contact else { return }
            self.contact = nil
            listen(contact, phase: 3)
            report(contact, phase: 3)
        }

        /// Tells the layers around the one it landed on that hear every move.
        private func listen(_ contact: Contact, phase: UInt8) {
            for layer in contact.listeners { deliver(contact, to: layer, phase: phase) }
        }

        private func report(_ contact: Contact, phase: UInt8, at point: CGPoint? = nil) {
            guard !contact.waits, let target = contact.target else { return }
            deliver(contact, to: target, phase: phase, at: point)
        }

        private func deliver(
            _ contact: Contact, to target: NodeView, phase: UInt8, at point: CGPoint? = nil
        ) {
            guard let host, let handler = target.handler("onPointer") else { return }
            host.sampleTime(contact.touch.timestamp)
            // A view that left the window says nothing about where the finger is.
            let shown = target.window != nil
            host.pointer(
                handler, pointer: contact.id, phase: shown ? phase : 3,
                at: shown
                    ? point.map { target.convert($0, from: view) }
                        ?? contact.touch.location(in: target) : .zero)
        }

        private static func view(hearing handler: UInt32, around view: UIView) -> NodeView? {
            var current: UIView? = view
            while let next = current {
                if let node = next as? NodeView, node.handler("onPointer") == handler { return node }
                current = next.superview
            }
            return nil
        }

        /// A drag of the presentation, a swipe back or one of the app around the flow has
        /// `touch`: those win, as they do over every view.
        private func platformTook(_ touch: UITouch) -> Bool {
            return touch.gestureRecognizers?.contains { other in
                other is UIPanGestureRecognizer && !isScroll(other)
                    && (other.state == .began || other.state == .changed)
            } == true
        }

        /// Whether `other` scrolls a scroll view of the flow.
        private func isScroll(_ other: UIGestureRecognizer) -> Bool {
            guard let scroll = other.view as? ScrollNodeView.PageScrollView else { return false }
            return other === scroll.panGestureRecognizer
        }

        // MARK: - Among other recognizers

        override func canPrevent(_ other: UIGestureRecognizer) -> Bool {
            // Also the tap that would focus the field a drag started on.
            return isScroll(other) || Self.belongs(other, to: contact?.field)
        }

        override func canBePrevented(by other: UIGestureRecognizer) -> Bool {
            // A tap on a field or a component is heard by the layers around it too.
            if Self.belongs(other, to: contact?.component) { return false }
            if other is UITapGestureRecognizer, Self.belongs(other, to: contact?.field) { return false }
            return super.canBePrevented(by: other)
        }

        private static func belongs(_ other: UIGestureRecognizer, to view: UIView?) -> Bool {
            guard let view else { return false }
            return other.view?.isDescendant(of: view) == true
        }

        func gestureRecognizer(
            _ recognizer: UIGestureRecognizer, shouldBeRequiredToFailBy other: UIGestureRecognizer
        ) -> Bool {
            return isScroll(other)
        }
    }
#endif
