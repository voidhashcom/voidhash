package com.voidhash.sdk.flows

import android.icu.text.MeasureFormat
import android.icu.text.NumberFormat
import android.icu.util.Measure
import android.icu.util.MeasureUnit
import android.os.Build
import androidx.annotation.RequiresApi
import com.voidhash.sdk.billing.VoidhashOffer
import com.voidhash.sdk.billing.VoidhashPaymentMode
import com.voidhash.sdk.billing.VoidhashPeriod
import com.voidhash.sdk.billing.VoidhashPeriodUnit
import com.voidhash.sdk.billing.VoidhashProduct
import com.voidhash.sdk.billing.VoidhashProductType
import com.voidhash.sdk.billing.perYear
import org.json.JSONObject
import java.math.BigDecimal
import java.math.MathContext
import java.util.Locale

internal enum class StoreStatus(val wire: String) {
    IDLE("idle"), LOADING("loading"), READY("ready"), CHANGED("changed"), UNAVAILABLE("unavailable"),
    BUYING("buying"), RESTORING("restoring"), CANCELLED("cancelled"), FAILURE("failure"), PENDING("pending"),
    UNCERTAIN("uncertain"), EMPTY("empty"), UNREADABLE("unreadable"),
    PURCHASED("purchased"), RESTORED("restored"), REFUSED("refused"),
}

/** ProductDetails itself is a Play object. Compare the selected mapping, tokens and phase data. */
internal fun VoidhashProduct.matchesQuote(other: VoidhashProduct): Boolean =
    copy(googlePlay = googlePlay?.copy(productDetails = null)) ==
        other.copy(googlePlay = other.googlePlay?.copy(productDetails = null))

/**
 * What a flow shows of the product and each of its offers, in [words] of the flow's language.
 *
 * A quote is a one-time purchase, a plan that renews, or that plan behind a free trial or behind a
 * paid introduction. `price` is the amount it settles at, never an introductory or free one, and
 * `terms` the whole of it. The runtime sells no quote whose parts disagree.
 */
internal fun VoidhashProduct.flowQuotes(words: FlowPeriodWords): List<JSONObject> {
    if (price.currencyCode.isBlank() || price.formatted.isBlank() ||
        type == VoidhashProductType.SUBSCRIPTION && subscription == null) return emptyList()
    val plan = subscription
    val standard = price.formatted + (plan?.let { " / ${words.period(it.period)}" } ?: "")
    fun quote(offer: VoidhashOffer?, automatic: Boolean): JSONObject {
        val phases = offer?.phases.orEmpty()
        val settled = offer?.price ?: price
        val amounts = phases.map {
            if (it.cycles == 1) "${it.price.formatted} / ${words.length(listOf(it.period to 1))}"
            else "${it.price.formatted} / ${words.period(it.period)} × ${it.cycles}"
        }
        val terms = (amounts + (offer?.price?.formatted ?: standard)).joinToString(" → ")
        return JSONObject().apply {
            put("productId", slug)
            put("reason", "ready")
            put("title", displayName)
            put("price", settled.formatted)
            put("terms", terms)
            put("button", "$displayName · $terms")
            put("amount", settled.amount.toDouble())
            put("currency", settled.currencyCode)
            if (!automatic) put("offerId", offer?.id)
            plan?.let {
                put("period", words.period(it.period))
                put("pricePerMonth", it.pricePerMonth.formatted)
                put("pricePerWeek", it.pricePerWeek.formatted)
                put("amountPerMonth", perMonth(settled.amount, it.period).toDouble())
            }
            val first = phases.firstOrNull() ?: return@apply
            val length = words.length(phases.map { it.period to it.cycles })
            if (phases.size == 1 && first.paymentMode == VoidhashPaymentMode.FREE_TRIAL && first.price.amountMicros == 0L) {
                put("trialPeriod", length)
            } else {
                put(
                    "introPrice",
                    when {
                        phases.size > 1 -> amounts.joinToString(" → ")
                        first.cycles == 1 -> first.price.formatted
                        else -> "${first.price.formatted} / ${words.period(first.period)}"
                    },
                )
                put("introPeriod", length)
            }
        }
    }
    return listOf(quote(plan?.introOffer, true)) + offers.filter { it.id.isNotBlank() }.map { quote(it, false) }
}

/**
 * What [amount], paid once every [period], comes to in a month, unrounded: flows compare plans by
 * it, and never show it as a price.
 */
private fun perMonth(amount: BigDecimal, period: VoidhashPeriod): BigDecimal = amount
    .multiply(BigDecimal.valueOf(perYear(period.unit)))
    .divide(BigDecimal.valueOf(12L * period.count), MathContext.DECIMAL64)

/**
 * How long something lasts in the words of a flow's language, from the system's formatter: "year",
 * "3 months", "7 days". In English before Android 7, which has no such formatter.
 */
internal class FlowPeriodWords(private val locale: Locale) {
    /** How often a price is paid, as it follows the price: "month" for one, "3 months" for more. */
    fun period(period: VoidhashPeriod): String {
        if (Build.VERSION.SDK_INT < Build.VERSION_CODES.N) return flowPeriodText(period.unit, period.count)
        val counted = Icu.words(locale, mapOf(period.unit to period.count))
        // Japanese keeps the one: "1 か月" is a month, and "か月" is not a word.
        if (period.count != 1 || locale.language == "ja") return counted
        // Languages that write no space after it, such as Chinese, keep it too.
        val one = Icu.one(locale)
        val rest = counted.removePrefix(one)
        return if (rest.length < counted.length && rest.firstOrNull()?.isSpace() == true) rest.drop(1) else counted
    }

    /** How long [periods], each run so many times, last together, always with a count: "7 days", "1 month". */
    fun length(periods: List<Pair<VoidhashPeriod, Int>>): String {
        val total = sortedMapOf<VoidhashPeriodUnit, Int>(compareByDescending { it.ordinal })
        for ((period, cycles) in periods) {
            val weeks = period.unit == VoidhashPeriodUnit.WEEK
            val unit = if (weeks) VoidhashPeriodUnit.DAY else period.unit
            total[unit] = (total[unit] ?: 0) + period.count * cycles * (if (weeks) 7 else 1)
        }
        if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.N) return Icu.words(locale, total)
        return total.entries.joinToString(", ") { (unit, count) -> countedPeriodText(unit, count) }
    }

    /** Kept apart so that older Android versions never load the classes it names. */
    @RequiresApi(Build.VERSION_CODES.N)
    private object Icu {
        fun words(locale: Locale, counts: Map<VoidhashPeriodUnit, Int>): String =
            MeasureFormat.getInstance(locale, MeasureFormat.FormatWidth.WIDE).formatMeasures(
                *counts.map { (unit, count) ->
                    Measure(
                        count,
                        when (unit) {
                            VoidhashPeriodUnit.DAY -> MeasureUnit.DAY
                            VoidhashPeriodUnit.WEEK -> MeasureUnit.WEEK
                            VoidhashPeriodUnit.MONTH -> MeasureUnit.MONTH
                            VoidhashPeriodUnit.YEAR -> MeasureUnit.YEAR
                        },
                    )
                }.toTypedArray(),
            )

        fun one(locale: Locale): String = NumberFormat.getInstance(locale).format(1)
    }

    internal companion object {
        /**
         * The words for a flow told to show itself in [device], a locale tag, and written in
         * [languages], the one it falls back to first.
         *
         * The runtime shows a text written in the device's own locale or its language, and
         * otherwise in the first of [languages], so these words follow the same choice.
         */
        fun of(device: String?, languages: List<String>): FlowPeriodWords {
            val language = device?.split('-', '_')?.first()
            val written = device != null &&
                languages.any { it.equals(device, ignoreCase = true) || it.equals(language, ignoreCase = true) }
            val tag = if (written) device!! else languages.firstOrNull() ?: device ?: "en"
            return FlowPeriodWords(Locale.forLanguageTag(tag.replace('_', '-')))
        }

        private fun Char.isSpace() = isWhitespace() || this == '\u00a0' || this == '\u202f'
    }
}
