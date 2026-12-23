package com.voidhash.ui

import android.graphics.Bitmap
import android.graphics.Canvas
import android.graphics.Paint
import android.graphics.Path
import android.graphics.RectF
import kotlin.math.abs
import kotlin.math.cos
import kotlin.math.hypot
import kotlin.math.max
import kotlin.math.min
import kotlin.math.sin

/**
 * Draws legacy and versioned lists with [Canvas].
 *
 * The canvas is in the view's logical pixels with the origin at its top-left corner. Opacity (op
 * 12) multiplies into colours and images and is saved and restored with the canvas state, as the
 * engine draws it. Legacy lists retain their open-save behaviour. Versioned lists are
 * validated before any canvas mutation.
 */
internal object DrawList {
    private fun invalid(): Nothing = throw OperationBatchException("invalid drawing")

    class Mask(
        val list: ByteArray,
        val images: List<String>,
        private val generation: Long,
        private val revision: Long,
        private val tiles: IntRange,
    ) {
        /** Revision gaps reject the batch and request the core's committed snapshot. */
        fun patch(bytes: ByteArray): Mask {
            val reader = ByteReader(bytes, 3)
            if (bytes[1] != list[1] || reader.u64() != generation || reader.u64() != revision || revision == -1L) invalid()
            val next = reader.u64() ?: invalid()
            val count = reader.u16() ?: invalid()
            if (next != revision + 1 || count !in 1..512) invalid()
            val updated = list.copyOf()
            var end = 0
            repeat(count) {
                val offset = reader.u16() ?: invalid()
                val length = reader.u16() ?: invalid()
                if (offset < end || length == 0 || offset + length > tiles.count()) invalid()
                val values = reader.take(length.toLong()) ?: invalid()
                if (values.any { bytes[it].toInt() !in 0..1 }) invalid()
                bytes.copyInto(updated, tiles.first + offset, values.first, values.last + 1)
                end = offset + length
            }
            if (reader.remaining != 0L) invalid()
            bytes.copyInto(updated, tiles.first - 8, 19, 27)
            return Mask(updated, images, generation, next, tiles)
        }
    }

    private data class Transform(
        val a: Double = 1.0, val b: Double = 0.0, val c: Double = 0.0, val d: Double = 1.0,
        val tx: Double = 0.0, val ty: Double = 0.0,
    ) {
        fun translate(x: Float, y: Float) = copy(tx = a * x + c * y + tx, ty = b * x + d * y + ty)
        fun scale(x: Float, y: Float) = copy(a = a * x, b = b * x, c = c * y, d = d * y)
        fun rotate(angle: Float): Transform {
            val s = sin(angle.toDouble())
            val t = cos(angle.toDouble())
            return copy(a = a * t + c * s, b = b * t + d * s, c = c * t - a * s, d = d * t - b * s)
        }

        fun check(x: Float, y: Float, padding: Float = 0f) {
            if (abs(a * x + c * y + tx) + padding * hypot(a, c) > 100000 ||
                abs(b * x + d * y + ty) + padding * hypot(b, d) > 100000
            ) invalid()
        }
    }

    /** Paths contain only the core's bounded, device-scale line segments. */
    private class PaintReader(val reader: ByteReader, val replay: Boolean = false) {
        private var operations = 0
        private var segments = 0
        private var clips = 0
        private var matrix = Transform()

        private fun number(limit: Float = 100000f) =
            reader.f32()?.takeIf { it.isFinite() && abs(it) <= limit } ?: invalid()

        private fun word() = reader.u32() ?: invalid()

        fun rect(positive: Boolean, rounded: Boolean = false): RectF {
            val x = number()
            val y = number()
            val w = number()
            val h = number()
            if (w < 0 || h < 0 || positive && (w == 0f || h == 0f)) invalid()
            // Compare against the encoded dimensions. At a fractional x,
            // subtracting x from x + w can round a two-point tick down.
            if (rounded && number() !in 0f..min(w, h) / 2) invalid()
            if (replay) return RectF(x, y, x + w, y + h)
            matrix.check(x, y)
            matrix.check(x + w, y)
            matrix.check(x, y + h)
            matrix.check(x + w, y + h)
            return RectF(x, y, x + w, y + h)
        }

        fun path(canvas: Canvas?, alpha: Float) {
            val path = if (canvas == null) null else Path()
            val points = ArrayList<Pair<Float, Float>>()
            var open = false
            var empty = false
            var implicit = 0
            while (true) {
                if (++operations > 2048) invalid()
                when (val code = reader.u8()) {
                    15 -> {
                        if (empty) invalid()
                        if (open) implicit++
                        val p = number() to number()
                        path?.moveTo(p.first, p.second)
                        points.add(p)
                        open = true
                        empty = true
                    }
                    26 -> {
                        val count = word()
                        if (!open || count == 0L || count + segments > 8192) invalid()
                        segments += count.toInt()
                        repeat(count.toInt()) {
                            val p = number() to number()
                            path?.lineTo(p.first, p.second)
                            points.add(p)
                        }
                        empty = false
                    }
                    20 -> {
                        if (!open || empty || ++segments > 8192) invalid()
                        path?.close()
                        open = false
                    }
                    21, 22, 24 -> {
                        if (points.isEmpty() || empty) invalid()
                        val rgba = if (code == 24) 0L else word()
                        if (code == 22) {
                            val width = number()
                            val cap = word()
                            val join = word()
                            if (width <= 0 || cap > 2 || join > 2) invalid()
                            if (!replay) for ((x, y) in points) matrix.check(x, y, if (join == 0L) width * 2 else width)
                            if (canvas != null && path != null) {
                                val paint = Paint(Paint.ANTI_ALIAS_FLAG)
                                paint.color = drawColor(rgba, alpha)
                                paint.style = Paint.Style.STROKE
                                paint.strokeWidth = width
                                paint.strokeMiter = 4f
                                paint.strokeCap = arrayOf(Paint.Cap.BUTT, Paint.Cap.ROUND, Paint.Cap.SQUARE)[cap.toInt()]
                                paint.strokeJoin = arrayOf(Paint.Join.MITER, Paint.Join.ROUND, Paint.Join.BEVEL)[join.toInt()]
                                canvas.drawPath(path, paint)
                            }
                        } else {
                            segments += implicit + if (open) 1 else 0
                            if (code == 24) clips++
                            val rule = word()
                            if (rule > 1 || segments > 8192) invalid()
                            if (!replay) for ((x, y) in points) matrix.check(x, y)
                            if (canvas != null && path != null) {
                                path.fillType = if (rule == 1L) Path.FillType.EVEN_ODD else Path.FillType.WINDING
                                if (code == 24) canvas.clipPath(path)
                                else canvas.drawPath(path, Paint(Paint.ANTI_ALIAS_FLAG).apply { color = drawColor(rgba, alpha) })
                            }
                        }
                        return
                    }
                    else -> invalid()
                }
            }
        }

        fun mask(images: List<String>, canvas: Canvas?): Mask {
            val cols = word().toInt()
            val rows = word().toInt()
            val box = rect(true)
            if (cols !in 1..256 || rows !in 1..256 || cols * rows > 4096) invalid()
            val generation = reader.u64() ?: invalid()
            val revision = reader.u64() ?: invalid()
            val tiles = reader.take((cols * rows).toLong()) ?: invalid()
            val path = if (canvas != null) Path() else null
            for (index in tiles) {
                val tile = reader.bytes[index].toInt()
                if (tile !in 0..1) invalid()
                if (tile == 0 && path != null) {
                    val x = (index - tiles.first) % cols
                    val y = (index - tiles.first) / cols
                    val w = box.width() / cols
                    val h = box.height() / rows
                    path.addRect(box.left + x * w, box.top + y * h, box.left + (x + 1) * w, box.top + (y + 1) * h, Path.Direction.CW)
                }
            }
            if (path != null) canvas?.clipPath(path)
            return Mask(reader.bytes, images, generation, revision, tiles)
        }

        fun validate(images: List<String>, imageCount: Int): Mask? {
            if (reader.bytes.size > 131090 || reader.u8() != 0) invalid()
            val version = reader.u8()
            if (version != 2 && version != 3) invalid()
            var mask: Mask? = null
            var weighted = false
            val stack = ArrayList<Pair<Transform, Int>>()
            while (reader.remaining > 0) {
                if (++operations > 2048) invalid()
                val code = reader.u8()
                if ((code == 5 || code == 13) && (reader.u16() ?: invalid()) >= imageCount) invalid()
                when (code) {
                    1, 2, 5 -> {
                        rect(false, rounded = code == 2)
                        if (code != 5) word() else if (number(1f) < 0) invalid()
                    }
                    3 -> {
                        val x = number()
                        val y = number()
                        val r = number()
                        if (r < 0) invalid()
                        matrix.check(x, y, r)
                        word()
                    }
                    4 -> {
                        val x = number()
                        val y = number()
                        val u = number()
                        val v = number()
                        val w = number()
                        if (w <= 0) invalid()
                        matrix.check(x, y, w / 2)
                        matrix.check(u, v, w / 2)
                        word()
                    }
                    6, 27 -> {
                        val x = number()
                        val y = number()
                        val size = number()
                        if (size < 1) invalid()
                        matrix.check(x, y, size)
                        word()
                        if (code == 27) {
                            weighted = true
                            val weight = word()
                            if (version != 3 || weight !in 100L..900L || weight % 100L != 0L) invalid()
                        }
                        val range = reader.take(reader.u16()?.toLong() ?: invalid()) ?: invalid()
                        val text = try {
                            reader.bytes.decodeToString(range.first, range.last + 1, throwOnInvalidSequence = true)
                        } catch (_: java.nio.charset.CharacterCodingException) {
                            invalid()
                        }
                        if (text.any { it in "\r\n\u2028\u2029" }) invalid()
                    }
                    7 -> {
                        if (stack.size == 16) invalid()
                        stack.add(matrix to clips)
                    }
                    8 -> {
                        val saved = stack.removeLastOrNull() ?: invalid()
                        matrix = saved.first
                        clips = saved.second
                    }
                    9 -> {
                        matrix = matrix.translate(number(), number())
                        matrix.check(0f, 0f)
                    }
                    10 -> matrix = matrix.rotate(number(Float.MAX_VALUE))
                    11 -> matrix = matrix.scale(number(1000f), number(1000f))
                    12 -> if (number(1f) < 0) invalid()
                    13 -> {
                        val count = word()
                        if (count !in 1L..500L || operations + count > 2048) invalid()
                        operations += count.toInt()
                        repeat(count.toInt()) {
                            val x = number()
                            val y = number()
                            val size = number()
                            number(Float.MAX_VALUE)
                            if (size < 0 || number(1f) < 0) invalid()
                            matrix.check(x, y, size * 0.70710677f)
                        }
                    }
                    14 -> path(null, 1f)
                    23 -> {
                        clips++
                        rect(true)
                    }
                    25 -> {
                        clips++
                        if (mask != null) invalid()
                        mask = this.mask(images, null)
                    }
                    else -> invalid()
                }
                if (clips > 16 || maxOf(abs(matrix.a), abs(matrix.b), abs(matrix.c), abs(matrix.d)) > 1000.0001) invalid()
            }
            if ((version == 3) != weighted || stack.isNotEmpty() || reader.bytes.size > 131074 + (if (mask == null) 0 else 16)) invalid()
            return mask
        }
    }

    fun validate(list: ByteArray, images: List<String>): Mask? = PaintReader(ByteReader(list)).validate(images, images.size)

    internal fun textPaint(fonts: FontRegistry, size: Float, weight: Int) =
        Paint(Paint.ANTI_ALIAS_FLAG or Paint.SUBPIXEL_TEXT_FLAG).apply {
            typeface = fonts.resolve("", weight, false).typeface
            textSize = size
        }

    private fun degrees(radians: Float) = Math.toDegrees(radians.toDouble() % (2 * Math.PI)).toFloat()

    fun draw(list: ByteArray, canvas: Canvas, images: (Int) -> Bitmap?, fonts: FontRegistry) {
        val extended = list.firstOrNull()?.toInt() == 0
        if (extended) {
            try {
                PaintReader(ByteReader(list)).validate(emptyList(), 65536)
            } catch (_: OperationBatchException) {
                return
            }
        }
        val reader = ByteReader(list, if (extended) 2 else 0)
        val paint = Paint(Paint.ANTI_ALIAS_FLAG or Paint.FILTER_BITMAP_FLAG)
        var alpha = 1f
        val saved = ArrayList<Float>()
        val base = canvas.save()
        try {
            while (true) {
                val code = reader.u8() ?: return
                when (code) {
                    1 -> {
                        val x = reader.f32() ?: return
                        val y = reader.f32() ?: return
                        val w = reader.f32() ?: return
                        val h = reader.f32() ?: return
                        val color = reader.u32() ?: return
                        fill(paint, color, alpha)
                        canvas.drawRect(RectF(x, y, x + w, y + h).sorted(), paint)
                    }
                    2 -> {
                        val x = reader.f32() ?: return
                        val y = reader.f32() ?: return
                        val w = reader.f32() ?: return
                        val h = reader.f32() ?: return
                        val radius = reader.f32() ?: return
                        val color = reader.u32() ?: return
                        val rect = RectF(x, y, x + w, y + h).sorted()
                        val corner = min(max(0f, radius), min(rect.width() / 2, rect.height() / 2))
                        fill(paint, color, alpha)
                        canvas.drawRoundRect(rect, corner, corner, paint)
                    }
                    3 -> {
                        val cx = reader.f32() ?: return
                        val cy = reader.f32() ?: return
                        val radius = reader.f32() ?: return
                        val color = reader.u32() ?: return
                        fill(paint, color, alpha)
                        canvas.drawCircle(cx, cy, max(0f, radius), paint)
                    }
                    4 -> {
                        val x1 = reader.f32() ?: return
                        val y1 = reader.f32() ?: return
                        val x2 = reader.f32() ?: return
                        val y2 = reader.f32() ?: return
                        val width = reader.f32() ?: return
                        val color = reader.u32() ?: return
                        fill(paint, color, alpha)
                        paint.style = Paint.Style.STROKE
                        paint.strokeWidth = width
                        paint.strokeCap = Paint.Cap.BUTT
                        canvas.drawLine(x1, y1, x2, y2, paint)
                    }
                    5 -> {
                        val index = reader.u16() ?: return
                        val x = reader.f32() ?: return
                        val y = reader.f32() ?: return
                        val w = reader.f32() ?: return
                        val h = reader.f32() ?: return
                        val opacity = reader.f32() ?: return
                        images(index)?.let { drawImage(canvas, it, RectF(x, y, x + w, y + h), opacity * alpha, paint) }
                    }
                    6, 27 -> {
                        val x = reader.f32() ?: return
                        val y = reader.f32() ?: return
                        val size = reader.f32() ?: return
                        val color = reader.u32() ?: return
                        val weight = if (code == 6) 400 else if (extended) reader.u32()?.toInt() ?: return else return
                        val length = reader.u16() ?: return
                        val range = reader.take(length.toLong()) ?: return
                        val text = String(list, range.first, range.last - range.first + 1, Charsets.UTF_8)
                        if (size > 0f && text.isNotEmpty()) {
                            // One line in the default font, its baseline at the point.
                            val textPaint = textPaint(fonts, size, weight)
                            textPaint.color = drawColor(color, alpha)
                            canvas.drawText(text, x, y, textPaint)
                        }
                    }
                    7 -> {
                        canvas.save()
                        saved.add(alpha)
                    }
                    8 -> if (saved.isNotEmpty()) {
                        canvas.restore()
                        alpha = saved.removeAt(saved.lastIndex)
                    }
                    9 -> {
                        val x = reader.f32() ?: return
                        val y = reader.f32() ?: return
                        canvas.translate(x, y)
                    }
                    10 -> canvas.rotate(degrees(reader.f32() ?: return))
                    11 -> {
                        val sx = reader.f32() ?: return
                        val sy = reader.f32() ?: return
                        canvas.scale(sx, sy)
                    }
                    12 -> alpha *= (reader.f32() ?: return).coerceIn(0f, 1f)
                    13 -> {
                        val index = reader.u16() ?: return
                        val count = reader.u32() ?: return
                        if (count > reader.remaining / 20) return
                        val image = images(index)
                        for (sprite in 0 until count) {
                            val x = reader.f32() ?: return
                            val y = reader.f32() ?: return
                            val side = reader.f32() ?: return
                            val rotation = reader.f32() ?: return
                            val opacity = reader.f32() ?: return
                            image ?: continue
                            canvas.save()
                            canvas.translate(x, y)
                            canvas.rotate(degrees(rotation))
                            drawImage(canvas, image, RectF(-side / 2, -side / 2, side / 2, side / 2), opacity * alpha, paint)
                            canvas.restore()
                        }
                    }
                    14, 23, 25 -> {
                        if (!extended) return
                        val decoder = PaintReader(reader, replay = true)
                        when (code) {
                            14 -> decoder.path(canvas, alpha)
                            23 -> canvas.clipRect(decoder.rect(true))
                            25 -> decoder.mask(emptyList(), canvas)
                        }
                    }
                    else -> return
                }
            }
        } finally {
            canvas.restoreToCount(base)
        }
    }

    /** `0xRRGGBBAA` with straight alpha, its alpha multiplied by [alpha]. */
    fun drawColor(rgba: Long, alpha: Float): Int = withAlpha(rgbaColor(rgba.toDouble()), alpha)

    private fun fill(paint: Paint, rgba: Long, alpha: Float) {
        paint.reset()
        paint.flags = Paint.ANTI_ALIAS_FLAG or Paint.FILTER_BITMAP_FLAG
        paint.color = drawColor(rgba, alpha)
    }

    private fun drawImage(canvas: Canvas, image: Bitmap, rect: RectF, alpha: Float, paint: Paint) {
        if (alpha <= 0f) return
        paint.reset()
        paint.flags = Paint.ANTI_ALIAS_FLAG or Paint.FILTER_BITMAP_FLAG
        paint.alpha = (min(alpha, 1f) * 255 + 0.5f).toInt()
        canvas.drawBitmap(image, null, rect, paint)
    }

    private fun RectF.sorted(): RectF = apply { sort() }
}
