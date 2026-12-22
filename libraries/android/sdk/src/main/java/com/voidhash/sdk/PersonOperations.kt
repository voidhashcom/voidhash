package com.voidhash.sdk

import com.voidhash.sdk.transactions.isScalarTraitValue
import org.json.JSONArray
import org.json.JSONObject

/**
 * Changes to a person's attributes by what they hold, for [VoidhashClient.updatePerson]. They apply
 * together or not at all, and each attribute can be named once in the whole call.
 *
 * ```kotlin
 * voidhash.updatePerson(
 *     PersonOperations(
 *         setOnce = mapOf("first_recipe" to recipe.id),
 *         increment = mapOf("recipes_cooked" to 1),
 *         addToList = mapOf("cuisines" to listOf("italian")),
 *     ),
 * )
 * ```
 *
 * @property set attributes to set, whatever they hold: strings, numbers, booleans or `null`. `email`
 *   and `name` set the person's own.
 * @property setOnce attributes to set only while the person has no value for them.
 * @property increment numbers to add to; a negative amount subtracts. A missing number starts at 0.
 * @property addToList lists to add values to, unless the list holds them already.
 * @property removeFromList lists to remove values from.
 * @property unset names of attributes to remove.
 */
class PersonOperations(
    val set: Map<String, Any?> = emptyMap(),
    val setOnce: Map<String, Any?> = emptyMap(),
    val increment: Map<String, Number> = emptyMap(),
    val addToList: Map<String, List<String>> = emptyMap(),
    val removeFromList: Map<String, List<String>> = emptyMap(),
    val unset: List<String> = emptyList(),
) {
    /**
     * Why Voidhash would refuse the call whatever the person holds, in words for the developer, or
     * `null` when it would not. The rules and their wording are shared by every SDK: see
     * `test-fixtures/person-operations.json`.
     */
    internal fun mistake(): String? {
        val lists = addToList.entries + removeFromList.entries
        val changedByValue = increment.keys.toList() + lists.map { it.key } + unset
        val nameCount = set.size + setOnce.size + changedByValue.size
        if (nameCount == 0) return "The call changes nothing: name at least one attribute."
        if (nameCount > 100) return "The call names $nameCount attributes; one call can change 100."
        val seen = HashSet<String>()
        for (name in set.keys.toList() + setOnce.keys.toList() + changedByValue) {
            if (name.isBlank() || name.length > 128) return "Attribute names have 1 to 128 characters."
            if (name.startsWith("$")) return "\"$name\" cannot be changed here: names starting with $ are reserved."
            if (isUnstorable(name)) return "An attribute name holds a character that cannot be stored."
            if (!seen.add(name)) {
                return "\"$name\" is named more than once in the call. Name each attribute once, or make two calls."
            }
        }
        for ((name, value) in set.entries + setOnce.entries) {
            if (value is String && isUnstorable(value)) {
                return "The value of \"$name\" holds a character that cannot be stored."
            }
            if (name == "email" || name == "name") {
                if (value !is String || value.length > 255) return "\"$name\" takes text of up to 255 characters."
            } else if (value is String) {
                if (value.length > 1024) return "The value of \"$name\" is longer than 1024 characters."
            } else if (!isScalarTraitValue(value) || value is Number && !value.toDouble().isFinite()) {
                return "The value of \"$name\" must be text, a finite number, a boolean or null."
            }
        }
        for ((name, amount) in increment) {
            // Negated, so that it holds for a value that is not a number.
            if (!(Math.abs(amount.toDouble()) <= LARGEST_NUMBER)) {
                return "\"$name\" cannot be incremented by that amount: use a number within $LARGEST_NUMBER of zero."
            }
        }
        for ((name, values) in lists) {
            if (values.isEmpty() || values.size > 200) return "Name 1 to 200 values for the list \"$name\"."
            if (values.any { it.isEmpty() || it.length > 256 }) {
                return "Values of the list \"$name\" have 1 to 256 characters."
            }
            if (values.any(::isUnstorable)) {
                return "A value of the list \"$name\" holds a character that cannot be stored."
            }
        }
        return changedByValue.firstOrNull { it == "email" || it == "name" }
            ?.let { "\"$it\" is the person's own $it: it can only be set." }
    }

    /** The operations as the API takes them, without those that name nothing. */
    internal fun toJson(): JSONObject = JSONObject().apply {
        fun putAll(key: String, values: Map<String, Any?>) {
            if (values.isNotEmpty()) {
                put(key, JSONObject().apply { values.forEach { (name, value) -> put(name, value ?: JSONObject.NULL) } })
            }
        }
        putAll("set", set)
        putAll("setOnce", setOnce)
        putAll("increment", increment)
        putAll("addToList", addToList.mapValues { (_, values) -> JSONArray(values) })
        putAll("removeFromList", removeFromList.mapValues { (_, values) -> JSONArray(values) })
        if (unset.isNotEmpty()) put("unset", JSONArray(unset))
    }

    @VoidhashHostApi
    companion object {
        private const val LARGEST_NUMBER = 9_007_199_254_740_991L

        /** A null character, or half of a character outside the basic plane. */
        private fun isUnstorable(text: String): Boolean {
            var index = 0
            while (index < text.length) {
                val char = text[index]
                if (char == '\u0000' || char.isLowSurrogate()) return true
                if (char.isHighSurrogate()) {
                    if (index + 1 >= text.length || !text[index + 1].isLowSurrogate()) return true
                    index += 1
                }
                index += 1
            }
            return false
        }

        /**
         * Reads [json], an object of operations as the API takes it, for a host that passes them on.
         * Throws `INVALID_ARGUMENT` for one that is not.
         */
        fun fromJson(json: String): PersonOperations {
            fun refuse(what: String): Nothing = throw VoidhashException("INVALID_ARGUMENT", what)
            val body = runCatching { JSONObject(json) }.getOrNull() ?: refuse("Pass an object of operations.")
            fun <V> read(key: String, value: (JSONObject, String) -> V): Map<String, V> {
                if (body.isNull(key)) return emptyMap()
                val values = body.optJSONObject(key) ?: refuse("$key takes an object of attribute names.")
                return values.keys().asSequence().associateWith { name -> value(values, name) }
            }
            fun texts(list: JSONArray?, what: String): List<String> {
                if (list == null) refuse(what)
                return List(list.length()) { index -> list.opt(index) as? String ?: refuse(what) }
            }
            fun list(values: JSONObject, name: String) =
                texts(values.optJSONArray(name), "Name 1 to 200 values for the list \"$name\".")
            fun scalar(values: JSONObject, name: String) = values.get(name).takeUnless { it === JSONObject.NULL }
            return PersonOperations(
                set = read("set", ::scalar),
                setOnce = read("setOnce", ::scalar),
                increment = read("increment") { values, name ->
                    values.opt(name) as? Number ?: refuse(
                        "\"$name\" cannot be incremented by that amount: use a number within $LARGEST_NUMBER of zero.",
                    )
                },
                addToList = read("addToList", ::list),
                removeFromList = read("removeFromList", ::list),
                unset = if (body.isNull("unset")) {
                    emptyList()
                } else {
                    texts(body.optJSONArray("unset"), "unset takes a list of attribute names.")
                },
            )
        }
    }
}
