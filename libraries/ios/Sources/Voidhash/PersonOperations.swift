import Foundation
import VoidhashCore

/// Changes to a person's attributes by what they hold, for ``VoidhashClient/updatePerson(_:)``.
/// They apply together or not at all, and each attribute can be named once in the whole call.
///
/// ```swift
/// try await client.updatePerson(
///     PersonOperations(
///         setOnce: ["first_recipe": .string(recipe.id)],
///         increment: ["recipes_cooked": 1],
///         addToList: ["cuisines": ["italian"]]))
/// ```
public struct PersonOperations: Sendable, Equatable {
    /// Attributes to set, whatever they hold: strings, numbers, booleans or `null`. `email` and
    /// `name` set the person's own.
    public var set: [String: JSONValue]
    /// Attributes to set only while the person has no value for them.
    public var setOnce: [String: JSONValue]
    /// Numbers to add to; a negative amount subtracts. A missing number starts at 0.
    public var increment: [String: Double]
    /// Lists to add values to, unless the list holds them already.
    public var addToList: [String: [String]]
    /// Lists to remove values from.
    public var removeFromList: [String: [String]]
    /// Names of attributes to remove.
    public var unset: [String]

    public init(
        set: [String: JSONValue] = [:],
        setOnce: [String: JSONValue] = [:],
        increment: [String: Double] = [:],
        addToList: [String: [String]] = [:],
        removeFromList: [String: [String]] = [:],
        unset: [String] = []
    ) {
        self.set = set
        self.setOnce = setOnce
        self.increment = increment
        self.addToList = addToList
        self.removeFromList = removeFromList
        self.unset = unset
    }

    /// Reads `json`, an object of operations as the API takes it, for a host that passes them on.
    ///
    /// - Throws: ``VoidhashStoreError`` with `INVALID_ARGUMENT` for one that is not.
    @_spi(VoidhashHost)
    public init(json: String) throws {
        guard
            case .object(let body)? = try? JSONDecoder().decode(
                JSONValue.self, from: Data(json.utf8))
        else {
            throw VoidhashStoreError.invalidArgument("Pass an object of operations.")
        }
        self.init(
            set: try Self.entries("set", of: body) { _, value in value },
            setOnce: try Self.entries("setOnce", of: body) { _, value in value },
            increment: try Self.entries("increment", of: body) { name, value in
                guard case .number(let amount) = value else {
                    throw VoidhashStoreError.invalidArgument(Self.invalidAmount(name))
                }
                return amount
            },
            addToList: try Self.entries("addToList", of: body) { name, value in
                try Self.texts(value, orRefuse: Self.invalidList(name))
            },
            removeFromList: try Self.entries("removeFromList", of: body) { name, value in
                try Self.texts(value, orRefuse: Self.invalidList(name))
            },
            unset: try Self.texts(
                body["unset"].flatMap { $0 == .null ? nil : $0 } ?? .array([]),
                orRefuse: "unset takes a list of attribute names."))
    }

    private static func entries<Value>(
        _ operation: String, of body: [String: JSONValue],
        _ read: (String, JSONValue) throws -> Value
    ) throws -> [String: Value] {
        switch body[operation] {
        case .none, .some(.null):
            return [:]
        case .some(.object(let values)):
            var entries: [String: Value] = [:]
            for (name, value) in values {
                entries[name] = try read(name, value)
            }
            return entries
        default:
            throw VoidhashStoreError.invalidArgument(
                "\(operation) takes an object of attribute names.")
        }
    }

    private static func texts(_ value: JSONValue, orRefuse reason: String) throws -> [String] {
        guard case .array(let elements) = value else {
            throw VoidhashStoreError.invalidArgument(reason)
        }
        return try elements.map { element in
            guard case .string(let text) = element else {
                throw VoidhashStoreError.invalidArgument(reason)
            }
            return text
        }
    }

    /// The largest number an attribute can be changed by.
    private static let largestNumber: Double = 9_007_199_254_740_991

    private static func invalidAmount(_ name: String) -> String {
        return "\"\(name)\" cannot be incremented by that amount: "
            + "use a number within 9007199254740991 of zero."
    }

    private static func invalidList(_ name: String) -> String {
        return "Name 1 to 200 values for the list \"\(name)\"."
    }

    /// Why Voidhash would refuse the call whatever the person holds, in words for the developer, or
    /// `nil` when it would not. The rules and their wording are shared by every SDK: see
    /// `test-fixtures/person-operations.json`. Lengths count UTF-16 units, as the API does.
    var mistake: String? {
        let lists = Array(addToList) + Array(removeFromList)
        let changedByValue = Array(increment.keys) + lists.map { $0.key } + unset
        let names = Array(set.keys) + Array(setOnce.keys) + changedByValue
        if names.isEmpty {
            return "The call changes nothing: name at least one attribute."
        }
        if names.count > 100 {
            return "The call names \(names.count) attributes; one call can change 100."
        }
        var seen: Set<String> = []
        for name in names {
            if name.trimmingCharacters(in: .whitespacesAndNewlines).isEmpty
                || name.utf16.count > 128
            {
                return "Attribute names have 1 to 128 characters."
            }
            if name.utf8.first == UInt8(ascii: "$") {
                return "\"\(name)\" cannot be changed here: names starting with $ are reserved."
            }
            if Self.isUnstorable(name) {
                return "An attribute name holds a character that cannot be stored."
            }
            if !seen.insert(name).inserted {
                return "\"\(name)\" is named more than once in the call. "
                    + "Name each attribute once, or make two calls."
            }
        }
        for (name, value) in Array(set) + Array(setOnce) {
            if let mistake = Self.mistake(setting: name, to: value) {
                return mistake
            }
        }
        for (name, amount) in increment where !(abs(amount) <= Self.largestNumber) {
            return Self.invalidAmount(name)
        }
        for (name, values) in lists {
            if values.isEmpty || values.count > 200 {
                return Self.invalidList(name)
            }
            if values.contains(where: { $0.isEmpty || $0.utf16.count > 256 }) {
                return "Values of the list \"\(name)\" have 1 to 256 characters."
            }
            if values.contains(where: Self.isUnstorable) {
                return "A value of the list \"\(name)\" holds a character that cannot be stored."
            }
        }
        return changedByValue.first { $0 == "email" || $0 == "name" }
            .map { "\"\($0)\" is the person's own \($0): it can only be set." }
    }

    private static func mistake(setting name: String, to value: JSONValue) -> String? {
        if case .string(let text) = value, isUnstorable(text) {
            return "The value of \"\(name)\" holds a character that cannot be stored."
        }
        if name == "email" || name == "name" {
            guard case .string(let text) = value, text.utf16.count <= 255 else {
                return "\"\(name)\" takes text of up to 255 characters."
            }
            return nil
        }
        switch value {
        case .string(let text):
            return text.utf16.count > 1024
                ? "The value of \"\(name)\" is longer than 1024 characters." : nil
        case .number(let number) where number.isFinite:
            return nil
        case .bool, .null:
            return nil
        case .number, .array, .object:
            return "The value of \"\(name)\" must be text, a finite number, a boolean or null."
        }
    }

    /// Swift text never holds half of a character, which leaves the null character.
    private static func isUnstorable(_ text: String) -> Bool {
        return text.unicodeScalars.contains { $0.value == 0 }
    }

    /// The operations as the API takes them, without those that name nothing.
    var json: JSONValue {
        var operations: [String: JSONValue] = [:]
        if !set.isEmpty {
            operations["set"] = .object(set)
        }
        if !setOnce.isEmpty {
            operations["setOnce"] = .object(setOnce)
        }
        if !increment.isEmpty {
            operations["increment"] = .object(increment.mapValues(JSONValue.number))
        }
        if !addToList.isEmpty {
            operations["addToList"] = .object(
                addToList.mapValues { .array($0.map(JSONValue.string)) })
        }
        if !removeFromList.isEmpty {
            operations["removeFromList"] = .object(
                removeFromList.mapValues { .array($0.map(JSONValue.string)) })
        }
        if !unset.isEmpty {
            operations["unset"] = .array(unset.map(JSONValue.string))
        }
        return .object(operations)
    }
}
