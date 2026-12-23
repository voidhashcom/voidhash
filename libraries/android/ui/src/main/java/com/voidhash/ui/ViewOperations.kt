package com.voidhash.ui

import android.graphics.Color

/** A prop value in the flow commit protocol's encoding (views protocol, "Values"). */
internal sealed class PropValue {
    object Undefined : PropValue()

    object Null : PropValue()

    data class Bool(val value: Boolean) : PropValue()

    data class Number(val value: Double) : PropValue()

    data class Text(val value: String) : PropValue()

    data class Array(val items: List<PropValue>) : PropValue()

    data class Object(val entries: Map<String, PropValue>) : PropValue()

    /** A finite number, or `null`. */
    val number: Double? get() = (this as? Number)?.value?.takeIf { it.isFinite() }

    val string: String? get() = (this as? Text)?.value

    val bool: Boolean? get() = (this as? Bool)?.value

    val array: List<PropValue>? get() = (this as? Array)?.items

    val obj: Map<String, PropValue>? get() = (this as? Object)?.entries

    /** The entry [key] of an object. */
    operator fun get(key: String): PropValue? = obj?.get(key)

    /** The finite numbers of an array, `null` unless every entry is one. */
    val numbers: List<Double>?
        get() {
            val items = array ?: return null
            val numbers = items.mapNotNull { it.number }
            return if (numbers.size == items.size) numbers else null
        }

    /** A colour (`0xRRGGBBAA`, straight alpha) as an Android colour int. */
    val color: Int? get() = number?.let(::rgbaColor)
}

/** `0xRRGGBBAA` with straight alpha as an Android `0xAARRGGBB` colour int. */
internal fun rgbaColor(value: Double): Int {
    val rgba = value.coerceIn(0.0, 4294967295.0).toLong()
    return ((rgba and 0xFF) shl 24 or (rgba ushr 8)).toInt()
}

/** [color] with its alpha multiplied by [alpha]. */
internal fun withAlpha(color: Int, alpha: Float): Int {
    val scaled = (Color.alpha(color) * alpha.coerceIn(0f, 1f) + 0.5f).toInt()
    return (color and 0x00FFFFFF) or (scaled shl 24)
}

/** A view's frame in its parent, in logical pixels. */
internal data class ViewFrame(val x: Float, val y: Float, val width: Float, val height: Float) {
    /** The frame with non-finite values as 0 and no negative size. */
    fun sanitized(): ViewFrame {
        fun finite(value: Float) = if (value.isFinite()) value else 0f
        return ViewFrame(finite(x), finite(y), maxOf(0f, finite(width)), maxOf(0f, finite(height)))
    }

    companion object {
        val ZERO = ViewFrame(0f, 0f, 0f, 0f)
    }
}

/** Stable ids in the haptics v1 operation. */
internal enum class HapticEffect(val id: Int) {
    TICK(1), LIGHT(2), MEDIUM(3), SUCCESS(4), WARNING(5), ERROR(6),
}

/** One view operation of a batch (views protocol, "Operation batches"). */
internal sealed class ViewOperation {
    /** Release every view except the root; the whole tree follows. */
    object Reset : ViewOperation()

    data class Haptic(val effect: HapticEffect) : ViewOperation()

    data class Create(val id: Int, val kind: Int) : ViewOperation()

    /** Props to merge; [PropValue.Null] returns a key to its default. */
    data class Props(val id: Int, val props: Map<String, PropValue>) : ViewOperation()

    data class Frame(val id: Int, val frame: ViewFrame) : ViewOperation()

    /** The view's subviews, in paint order. */
    data class Children(val id: Int, val children: IntArray) : ViewOperation() {
        override fun equals(other: Any?) = other is Children && other.id == id && other.children.contentEquals(children)

        override fun hashCode() = 31 * id + children.contentHashCode()
    }

    data class Delete(val id: Int) : ViewOperation()

    /** A canvas's next draw list and the images it references by index. */
    data class Canvas(val id: Int, val images: List<String>, val drawList: ByteArray) : ViewOperation() {
        override fun equals(other: Any?) =
            other is Canvas && other.id == id && other.images == images && other.drawList.contentEquals(drawList)

        override fun hashCode() = 31 * (31 * id + images.hashCode()) + drawList.contentHashCode()
    }

    /** Give the `textInput` view the keyboard. */
    data class TextFocus(val id: Int) : ViewOperation()

    /** Take the keyboard from the `textInput` view, when it has it. */
    data class TextBlur(val id: Int) : ViewOperation()

    /**
     * Set a `textInput` view's text and selection (UTF-16 code units), applied only while the
     * field is at revision [base] or [base] is [ANY_REVISION] (views protocol, "Revisions"). Its
     * text is the end user's, so no description carries it.
     */
    class TextSet(
        val id: Int,
        val base: Long,
        val revision: Long,
        val selectionBase: Int,
        val selectionExtent: Int,
        val text: String,
    ) : ViewOperation() {
        override fun equals(other: Any?) = other is TextSet && other.id == id && other.base == base &&
            other.revision == revision && other.selectionBase == selectionBase &&
            other.selectionExtent == selectionExtent && other.text == text

        override fun hashCode() = 31 * (31 * id + revision.hashCode()) + text.hashCode()

        override fun toString() = "TextSet(id=$id, base=$base, revision=$revision)"

        companion object {
            /** `VHV_TEXT_ANY_REVISION`, `UINT64_MAX`, read as a signed `Long`. */
            const val ANY_REVISION = -1L
        }
    }
}

/** A batch the host cannot apply at all. */
internal class OperationBatchException(message: String) : Exception(message)

/** A fully decoded batch. No partial result is returned for a malformed operation. */
internal class DecodedBatch(val operations: List<ViewOperation>)

/**
 * Decodes view operation batches, tolerant exactly as the protocol requires: an unknown operation
 * is skipped by its length, payload bytes after the known fields and unknown prop keys are left
 * alone, and a batch of another magic or version is rejected.
 */
internal object OperationBatch {
    /** `VHVO` read as a little-endian `u32`. */
    const val MAGIC = 0x4F564856
    const val VERSION = 1

    /** Magic, version, flags and operation count. */
    const val HEADER_BYTES = 12

    /** @throws OperationBatchException for another magic or version, or a truncated batch. */
    fun decode(bytes: ByteArray): DecodedBatch {
        val reader = ByteReader(bytes)
        val magic = reader.u32() ?: throw OperationBatchException("the view operation batch is truncated")
        if (magic.toInt() != MAGIC) throw OperationBatchException("the view operation batch has the wrong magic")
        val version = reader.u16()
        val flags = reader.u16()
        val count = reader.u32()
        if (version == null || flags == null || count == null) {
            throw OperationBatchException("the view operation batch is truncated")
        }
        if (version != VERSION && version != 2 && version != 3 && version != 4) throw OperationBatchException("view operation batch version $version is not supported")
        val operations = ArrayList<ViewOperation>(minOf(count, 65_536L).toInt())
        for (index in 0 until count) {
            val code = reader.u8()
            val length = reader.u32()
            val payload = if (code != null && length != null) reader.take(length) else null
            if (code == null || payload == null) throw OperationBatchException("the view operation batch is truncated")
            when (val decoded = decodeOperation(code, ByteReader(bytes, payload.first, payload.last + 1))) {
                is ViewOperation -> operations.add(decoded)
                UNKNOWN -> {}
                else -> throw OperationBatchException("operation $code has a malformed payload")
            }
        }
        if (reader.remaining != 0L) throw OperationBatchException("trailing bytes in view batch")
        val extended = operations.any { it is ViewOperation.Canvas && it.drawList.firstOrNull()?.toInt() == 0 }
        val paging = operations.any { it is ViewOperation.Props && "pageStops" in it.props }
        val haptic = operations.any { it is ViewOperation.Haptic }
        val expected = if (haptic) 4 else if (paging) 3 else if (extended) 2 else VERSION
        if (version != expected) throw OperationBatchException("view feature version mismatch")
        return DecodedBatch(operations)
    }

    /** An operation this version does not know. */
    private val UNKNOWN = Any()
    private val MALFORMED = Any()

    private fun decodeOperation(code: Int, reader: ByteReader): Any {
        when (code) {
            1 -> return ViewOperation.Reset
            2 -> {
                val id = reader.i32() ?: return MALFORMED
                val kind = reader.u8() ?: return MALFORMED
                return ViewOperation.Create(id, kind)
            }
            3 -> {
                val id = reader.i32() ?: return MALFORMED
                val props = reader.value()?.obj ?: return MALFORMED
                return ViewOperation.Props(id, props)
            }
            4 -> {
                val id = reader.i32() ?: return MALFORMED
                val x = reader.f32() ?: return MALFORMED
                val y = reader.f32() ?: return MALFORMED
                val width = reader.f32() ?: return MALFORMED
                val height = reader.f32() ?: return MALFORMED
                return ViewOperation.Frame(id, ViewFrame(x, y, width, height))
            }
            5 -> {
                val id = reader.i32() ?: return MALFORMED
                val count = reader.u32() ?: return MALFORMED
                if (count > reader.remaining / 4) return MALFORMED
                val children = IntArray(count.toInt())
                for (index in children.indices) children[index] = reader.i32() ?: return MALFORMED
                return ViewOperation.Children(id, children)
            }
            6 -> return ViewOperation.Delete(reader.i32() ?: return MALFORMED)
            7 -> {
                val id = reader.i32() ?: return MALFORMED
                val count = reader.u32() ?: return MALFORMED
                if (count > reader.remaining / 4) return MALFORMED
                val images = ArrayList<String>(count.toInt())
                repeat(count.toInt()) { images.add(reader.string() ?: return MALFORMED) }
                val length = reader.u32() ?: return MALFORMED
                val list = reader.take(length) ?: return MALFORMED
                return ViewOperation.Canvas(id, images, reader.bytes.copyOfRange(list.first, list.last + 1))
            }
            8 -> return ViewOperation.TextFocus(reader.i32() ?: return MALFORMED)
            9 -> return ViewOperation.TextBlur(reader.i32() ?: return MALFORMED)
            10 -> {
                val id = reader.i32() ?: return MALFORMED
                val base = reader.u64() ?: return MALFORMED
                val revision = reader.u64() ?: return MALFORMED
                val selectionBase = reader.u32() ?: return MALFORMED
                val selectionExtent = reader.u32() ?: return MALFORMED
                val text = reader.string() ?: return MALFORMED
                val clamp = { offset: Long -> minOf(offset, Int.MAX_VALUE.toLong()).toInt() }
                return ViewOperation.TextSet(id, base, revision, clamp(selectionBase), clamp(selectionExtent), text)
            }
            11 -> {
                val id = reader.u8() ?: return MALFORMED
                val effect = HapticEffect.entries.firstOrNull { it.id == id } ?: return MALFORMED
                return ViewOperation.Haptic(effect)
            }
            else -> return UNKNOWN
        }
    }
}

/** Reads little-endian values from `bytes[start, end)`; every read returns `null` past the end. */
internal class ByteReader(val bytes: ByteArray, start: Int = 0, private val end: Int = bytes.size) {
    private var at = start

    val remaining: Long get() = (end - at).toLong()

    /** The index range of the next [count] bytes, consumed; `null` when fewer remain. */
    fun take(count: Long): IntRange? {
        if (count < 0 || count > remaining) return null
        val range = at until at + count.toInt()
        at += count.toInt()
        return range
    }

    private fun integer(size: Int): Long? {
        val range = take(size.toLong()) ?: return null
        var value = 0L
        for ((shift, index) in range.withIndex()) value = value or ((bytes[index].toLong() and 0xFF) shl (shift * 8))
        return value
    }

    fun u8(): Int? = integer(1)?.toInt()

    fun u16(): Int? = integer(2)?.toInt()

    fun u32(): Long? = integer(4)

    fun i32(): Int? = integer(4)?.toInt()

    /** A `u64` as the `Long` of the same bits. */
    fun u64(): Long? = integer(8)

    fun f32(): Float? = integer(4)?.let { Float.fromBits(it.toInt()) }

    fun f64(): Double? = integer(8)?.let { Double.fromBits(it) }

    fun string(): String? {
        val length = u32() ?: return null
        val range = take(length) ?: return null
        return try {
            bytes.decodeToString(range.first, range.last + 1, throwOnInvalidSequence = true)
        } catch (_: java.nio.charset.CharacterCodingException) {
            null
        }
    }

    /** A value in the commit protocol's encoding; `null` when malformed or of a tag props never use. */
    fun value(depth: Int = 0): PropValue? {
        if (depth >= 64) return null
        return when (u8() ?: return null) {
            0 -> PropValue.Undefined
            1 -> PropValue.Null
            2 -> PropValue.Bool(false)
            3 -> PropValue.Bool(true)
            4 -> f64()?.takeIf { it.isFinite() }?.let(PropValue::Number)
            5 -> string()?.let(PropValue::Text)
            6 -> {
                val count = u32() ?: return null
                if (count > remaining) return null
                val items = ArrayList<PropValue>(count.toInt())
                repeat(count.toInt()) { items.add(value(depth + 1) ?: return null) }
                PropValue.Array(items)
            }
            7 -> {
                val count = u32() ?: return null
                if (count > remaining) return null
                val entries = LinkedHashMap<String, PropValue>(count.toInt())
                repeat(count.toInt()) {
                    val key = string() ?: return null
                    entries[key] = value(depth + 1) ?: return null
                }
                PropValue.Object(entries)
            }
            else -> null
        }
    }
}

/** Preflight against the last accepted tree. Only structural batches copy the maps. */
internal class ViewTopology {
    private var masks = HashMap<Int, DrawList.Mask>()
    private var kinds = hashMapOf(0 to 1)
    private var parents = HashMap<Int, Int>()
    private var children = HashMap<Int, IntArray>()

    fun accept(bytes: ByteArray, snapshot: Boolean = false): List<ViewOperation> {
        val batch = OperationBatch.decode(bytes)
        fun checkBatch(valid: Boolean) {
            if (!valid) throw OperationBatchException("invalid view operation batch")
        }
        checkBatch(batch.operations.isNotEmpty())
        val reset = batch.operations.first() == ViewOperation.Reset
        checkBatch(!snapshot || reset)
        val structural = batch.operations.any {
            it is ViewOperation.Create || it is ViewOperation.Delete || it is ViewOperation.Children
        }
        val draws = batch.operations.any { it is ViewOperation.Canvas }
        val next = when {
            reset -> ViewTopology()
            structural -> ViewTopology().also {
                it.masks.putAll(masks)
                it.kinds.putAll(kinds)
                it.parents.putAll(parents)
                it.children.putAll(children)
            }
            else -> this
        }
        val unplaced = HashSet<Int>()
        val assigned = HashSet<Int>()
        val pendingMasks = if (draws && next === this) HashMap(masks) else next.masks
        val operations = if (draws) batch.operations.toMutableList() else null
        for ((index, op) in batch.operations.withIndex()) {
            when (op) {
                ViewOperation.Reset -> checkBatch(index == 0)
                is ViewOperation.Haptic -> checkBatch(!snapshot && index == batch.operations.lastIndex)
                is ViewOperation.Create -> {
                    checkBatch(op.kind in 1..11 && next.kinds.put(op.id, op.kind) == null)
                    unplaced.add(op.id)
                }
                is ViewOperation.Delete -> {
                    checkBatch(op.id != 0 && next.kinds.remove(op.id) != null)
                    pendingMasks.remove(op.id)
                    next.parents.remove(op.id)
                    next.detachChildren(op.id)
                    unplaced.remove(op.id)
                }
                is ViewOperation.Children -> {
                    checkBatch(op.id in next.kinds)
                    next.detachChildren(op.id)
                    for (child in op.children) {
                        checkBatch(child != 0 && child in next.kinds && assigned.add(child))
                        var ancestor: Int? = op.id
                        while (ancestor != null) {
                            checkBatch(child != ancestor)
                            ancestor = next.parents[ancestor]
                        }
                        next.parents[child] = op.id
                    }
                    next.children[op.id] = op.children
                }
                is ViewOperation.Props -> {
                    checkBatch(op.id in next.kinds)
                    op.props["pageStops"]?.let {
                        checkBatch(next.kinds[op.id] == 5 && (it == PropValue.Null || PageStops.decode(it) != null))
                    }
                }
                is ViewOperation.Frame -> {
                    with(op.frame) {
                        checkBatch(op.id in next.kinds && x.isFinite() && y.isFinite() &&
                            width.isFinite() && height.isFinite() && width >= 0 && height >= 0)
                    }
                    unplaced.remove(op.id)
                }
                is ViewOperation.Canvas -> {
                    checkBatch(next.kinds[op.id] == 8)
                    val list = op.drawList
                    if (list.size >= 3 && list[0].toInt() == 0 && list[1].toInt() in 2..3 && list[2].toInt() == -1) {
                        checkBatch(op.images.isEmpty())
                        val mask = pendingMasks[op.id]?.patch(list) ?: throw OperationBatchException("missing mask")
                        pendingMasks[op.id] = mask
                        operations?.set(index, ViewOperation.Canvas(op.id, mask.images, mask.list))
                    } else {
                        pendingMasks.remove(op.id)
                        if (list.firstOrNull()?.toInt() == 0) {
                            DrawList.validate(list, op.images)?.let { pendingMasks[op.id] = it }
                        }
                    }
                }
                is ViewOperation.TextFocus -> checkBatch(next.kinds[op.id] == 9)
                is ViewOperation.TextBlur -> checkBatch(next.kinds[op.id] == 9)
                is ViewOperation.TextSet -> checkBatch(
                    next.kinds[op.id] == 9 && op.selectionBase <= op.text.length && op.selectionExtent <= op.text.length,
                )
            }
        }
        checkBatch(unplaced.isEmpty() && next.parents.size == next.kinds.size - 1)
        kinds = next.kinds
        parents = next.parents
        children = next.children
        masks = pendingMasks
        return operations ?: batch.operations
    }

    private fun detachChildren(id: Int) {
        for (child in children.remove(id) ?: return) {
            if (parents[child] == id) parents.remove(child)
        }
    }
}
