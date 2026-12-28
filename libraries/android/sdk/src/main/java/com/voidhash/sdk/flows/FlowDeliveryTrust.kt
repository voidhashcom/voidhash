package com.voidhash.sdk.flows

import com.voidhash.sdk.api.FlowPackageReference
import com.voidhash.sdk.api.PaywallAnswer
import okio.ByteString.Companion.decodeBase64
import org.json.JSONArray
import org.json.JSONException
import org.json.JSONObject
import java.io.File
import java.io.IOException
import java.math.BigInteger
import java.security.GeneralSecurityException
import java.security.KeyFactory
import java.security.Signature
import java.security.spec.X509EncodedKeySpec

/**
 * The SDK build pins the keys. A resolve cannot add a key or disable verification.
 *
 * [installation] is what the resolve requests report about the SDK and the app; a signed flow is
 * accepted only for exactly that installation, so without one none is.
 */
internal class FlowDeliveryTrust(
    publishableKey: String,
    directory: File?,
    private val roots: List<Root> = emptyList(),
    private val installation: Installation? = null,
) {
    /**
     * One root serves every project. What it signs names the organization, project, environment and
     * the hash of the publishable key it is for, and is checked with this app's own key, so an
     * answer for another project or environment never verifies here.
     */
    class Root(
        val keyId: String,
        val release: ByteArray,
        val assignment: ByteArray,
        val validFrom: Long = 0,
        val validUntil: Long = Long.MAX_VALUE,
    )

    /**
     * @property journalScope the scope of the presentation's choice journal, a JSON array of five
     *   strings; `null` for an unsigned flow, which has no journal.
     * @property allowed whether the package has not been withdrawn since. Everything else is settled
     *   once, when the answer is verified.
     */
    class Permit(
        val stale: Boolean,
        val journalScope: String?,
        val allowed: () -> Boolean,
        val confirm: () -> Boolean,
    )

    /**
     * A moment on this device. The wall clock may be wrong or be changed at any time; the time
     * since the last start of the device only runs forward, and begins again at a restart.
     *
     * @property wall milliseconds since 1970 by the device's clock.
     * @property uptime milliseconds since the device started, including its sleep.
     */
    data class Moment(val wall: Long, val uptime: Long)

    /** The answer arrived after a newer one of the same location, which stays in force. */
    class OutOfOrder : Exception("A newer flow assignment arrived first")

    /**
     * An answer this device holds, aged by the time that passed since it arrived. The server dates
     * an answer; the device's own date is never compared with the server's.
     *
     * @property id SHA-256 of the signed assignment.
     * @property sha256 of its flow package.
     * @property age how long it had been held as of [seen].
     */
    private data class Held(val id: String, val sha256: String, val age: Long, val seen: Moment) {
        /**
         * The time that has passed for certain. After a restart of the device it is not less than
         * the time since then, and the clock says how long the device was off.
         */
        fun age(now: Moment): Long = age +
            if (now.uptime >= seen.uptime) now.uptime - seen.uptime else maxOf(now.uptime, now.wall - seen.wall)

        /**
         * Whether the answer may be five minutes old: asking again is all that follows, so a clock
         * that was set counts as well.
         */
        fun isStale(now: Moment): Boolean {
            val elapsed = now.wall - seen.wall
            return age(now) >= STALE_MS || age + elapsed >= STALE_MS || elapsed < -60_000
        }

        /**
         * Whether the time that has passed is worth recording, so that a restart or a changed clock
         * loses at most an hour of it.
         */
        fun needsMark(now: Moment): Boolean = now.uptime < seen.uptime || now.uptime - seen.uptime >= MARK_MS

        fun marked(now: Moment) = copy(age = age(now), seen = now)

        fun toJson(): JSONObject = JSONObject().put("id", id).put("package", sha256).put("age", age)
            .put("wall", seen.wall).put("uptime", seen.uptime)
    }

    /**
     * @property current the answer in force; `null` once the server said there is none.
     * @property shown the answer whose flow was last drawn here. It stands in while the package of
     *   the one in force cannot be downloaded.
     */
    private data class Decision(val epoch: Long = 0, val current: Held? = null, val shown: Held? = null)

    /** @property withdrawn the hashes of the withdrawn packages, newest first. */
    private data class Ledger(
        val decisions: Map<String, Decision> = emptyMap(),
        val withdrawn: List<String> = emptyList(),
    ) {
        fun with(key: String, decision: Decision) = copy(decisions = decisions + (key to decision))

        /** Remembers [packages] as withdrawn. One an answer held here names is never forgotten. */
        fun withdrawing(packages: List<String>): Ledger {
            if (withdrawn.containsAll(packages)) return this
            val held = decisions.values.flatMap { listOfNotNull(it.current?.sha256, it.shown?.sha256) }.toSet()
            return copy(
                withdrawn = (packages + withdrawn).distinct()
                    .filterIndexed { index, sha256 -> index < MAX_WITHDRAWN_PACKAGES || sha256 in held },
            )
        }

        fun toJson(): JSONObject = JSONObject()
            .put("withdrawn", JSONArray(withdrawn))
            .put(
                "decisions",
                JSONObject().also { all ->
                    decisions.forEach { (key, decision) ->
                        all.put(
                            key,
                            JSONObject().put("epoch", decision.epoch)
                                .put("current", decision.current?.toJson()).put("shown", decision.shown?.toJson()),
                        )
                    }
                },
            )

        companion object {
            /** The stored ledger, or `null` when it is damaged. */
            fun parse(stored: String): Ledger? = try {
                val json = JSONObject(stored)
                val decisions = json.getJSONObject("decisions")
                val withdrawn = json.getJSONArray("withdrawn")
                Ledger(
                    decisions.keys().asSequence().associateWith { key ->
                        val decision = decisions.getJSONObject(key)
                        val epoch = decision.getLong("epoch")
                        if (epoch !in 1..MAX_EPOCH) throw JSONException("epoch")
                        Decision(epoch, held(decision, "current"), held(decision, "shown"))
                    },
                    List(withdrawn.length()) { withdrawn.getString(it) },
                )
            } catch (_: JSONException) {
                null
            }

            private fun held(decision: JSONObject, name: String): Held? {
                if (decision.isNull(name)) return null
                val json = decision.getJSONObject(name)
                return Held(
                    json.getString("id"), json.getString("package"), json.getLong("age"),
                    Moment(json.getLong("wall"), json.getLong("uptime")),
                )
            }
        }
    }

    companion object {
        private fun spki(base64: String): ByteArray = base64.decodeBase64()?.toByteArray() ?: ByteArray(0)

        /**
         * The keys flows of released apps are signed with: the one in use, and one kept offline to
         * change to without an app update.
         */
        val production = listOf(
            Root(
                "flow-2026-12",
                spki("MFkwEwYHKoZIzj0CAQYIKoZIzj0DAQcDQgAEbl76Ng6ghU+dLKGEx7uO14zCRVAHt7NBy2pS5YNv+q9naeq/jhVC4Y24Xtd0KkiVJMz2nNg9aCh+N6o6yGFaoA=="),
                spki("MFkwEwYHKoZIzj0CAQYIKoZIzj0DAQcDQgAEtaBYGbEnVZps4iwq/+iYDdY83UGaaFsRVR3yEddOj0JiI2/ZGJbVCv8SHBcEoQy9SBdXsoJOi8E6XhC/Kg9kzw=="),
            ),
            Root(
                "flow-2026-12-backup",
                spki("MFkwEwYHKoZIzj0CAQYIKoZIzj0DAQcDQgAEfsWeC+DWVhkfC6wAW0oKFb46q9pTB9CfPmkEQfHvyWGn8Kvt3G+bF5ihhlDQRh+OzSThi0nNxJsYbtIJCXLe1w=="),
                spki("MFkwEwYHKoZIzj0CAQYIKoZIzj0DAQcDQgAEwehI+RHkKBVPyCIl7vU7bLdtQWfVslHlbjo1QeZy00Jiqn6KYlcWS0y5GP+hoO6Th/Eme0+AINtKkj1biVSEaA=="),
            ),
        )

        /** Signs for servers under development. It is no secret, so only a debug build trusts it. */
        val development =
            Root(
                "development",
                spki("MFkwEwYHKoZIzj0CAQYIKoZIzj0DAQcDQgAEldbNJW59COYxDDEsfKoTlJDDgFUOvk7xOxlR3WrenhyZPeuDK3fbaqgYfD/0OxefTkpgU8UDjCtfJ310e50VPg=="),
                spki("MFkwEwYHKoZIzj0CAQYIKoZIzj0DAQcDQgAEa4jLZ5liSQzy42WRLvfUjDR5cvKBqaeh88w94zUn+gZuy6ypPu99gICPsqTSJSXRm/tcZe1dcNerNe+APxAjow=="),
            )

        /** The roots an app trusts. */
        fun roots(isDebugBuild: Boolean): List<Root> = if (isDebugBuild) production + development else production

        private const val STALE_MS = 300_000L
        private const val MARK_MS = 3_600_000L
        private const val MAX_EPOCH = 9_007_199_254_740_991L

        /** The packages known to be withdrawn, by ledger, for the flows that are open. */
        private val withdrawn = mutableMapOf<File, MutableSet<String>>()
        private fun hash(text: String) = FlowPackageStore.sha256Hex(text.toByteArray())
        private fun message(fields: List<String>) = fields.joinToString("") { "${it.toByteArray().size}:$it" }

        /**
         * Whether a flow package may be shown without a signed assignment. With no signing roots
         * an engine that runs signed flows is never shown an unsigned one, and no engine is shown
         * an unsigned package of format 19 or later, so roots that are absent never let an
         * unsigned flow of the closed family through.
         */
        fun unsignedAllowed(reference: FlowPackageReference?, engine: FlowEngineCapabilities?): Boolean =
            reference == null ||
                reference.abiVersion < FlowEngineCapabilities.DELIVERED_PACKAGE_ABI && engine?.runsSignedFlows != true

        /** [unsignedAllowed] for an answer as the server sent it; `false` for one that does not decode. */
        fun unsignedAllowed(raw: JSONObject, engine: FlowEngineCapabilities?): Boolean = try {
            unsignedAllowed(PaywallAnswer.fromJson(raw)?.paywall?.flowPackage, engine)
        } catch (_: JSONException) {
            false
        }

        /**
         * Whether [field] can be an element of a journal scope, by the rule the runtime opens the
         * journal with: not blank by Unicode white space, and at most 1024 bytes in UTF-8.
         */
        private fun journalField(field: String): Boolean =
            field.toByteArray().size <= 1024 && field.any { it !in UNICODE_WHITE_SPACE }

        /** The characters of Unicode's White_Space property, all in the Basic Multilingual Plane. */
        private val UNICODE_WHITE_SPACE: Set<Char> =
            (('\u0009'..'\u000d') + ('\u2000'..'\u200a') +
                listOf('\u0020', '\u0085', '\u00a0', '\u1680', '\u2028', '\u2029', '\u202f', '\u205f', '\u3000')).toSet()

        private fun JSONObject.optStringOrEmpty(name: String): String = if (isNull(name)) "" else getString(name)

        private fun JSONObject.optStringOrNull(name: String): String? = if (isNull(name)) null else getString(name)

        /**
         * The signed requirements against the engine and installation the answer is for, by the
         * rule the server serves a release with: the delivered family and flags, no runtime module,
         * distinct features the engine reports (an accessibility level is met by a newer one), the
         * drawing list those features imply and the engine provides, this platform if any are
         * named, a code component ABI the engine runs, and each native component provided (its
         * contract version, on a runtime at least its `minRuntime`), embedded as a module, or with
         * a fallback. Neither the store nor the products of a flow decide whether it is shown.
         */
        private fun satisfies(
            requirements: JSONObject,
            engine: FlowEngineCapabilities,
            installation: Installation,
        ): Boolean {
            val features = requirements.getJSONArray("features").let { list -> List(list.length()) { list.getString(it) } }
            val guest = requirements.getInt("guestAbi")
            val drawList = requirements.getInt("drawList")
            val engineDrawList = engine.drawList ?: return false
            val implied = when {
                "as-draw-2" in features -> 3
                "as-draw-1" in features -> 2
                else -> 0
            }
            if (requirements.getString("family") != FlowEngineCapabilities.DELIVERED_FAMILY ||
                requirements.getInt("packageFlags") != FlowEngineCapabilities.DELIVERED_PACKAGE_FLAGS ||
                requirements.has("runtime") ||
                (guest != 0 && (guest != 5 || engine.guestAbiVersion != 5)) ||
                drawList != implied || drawList > engineDrawList ||
                "closed-logic" !in features || features.toSet().size != features.size ||
                !features.all { it in engine.features || it == "closed-accessibility-1" && "closed-accessibility-2" in engine.features }
            ) return false
            if (requirements.has("platforms")) {
                val platforms = requirements.optJSONArray("platforms") ?: return false
                val named = List(platforms.length()) { platforms.getString(it) }
                if (!named.all { it in setOf("ios", "android", "web") } || installation.platform !in named) return false
            }
            val provided = engine.nativeComponents.filter { '@' in it }
                .groupBy({ it.substringBeforeLast('@') }, { it.substringAfterLast('@') })
            val natives = requirements.getJSONArray("natives")
            for (index in 0 until natives.length()) {
                val native = natives.getJSONObject(index)
                // The server signs a contract as an object and serves by its version.
                val contract = if (native.isNull("contract")) {
                    null
                } else {
                    native.optJSONObject("contract")?.optStringOrNull("version") ?: return false
                }
                val version = provided[native.getString("id")]?.first()
                val providedHere = version != null && engine.guestAbiVersion >= native.getInt("minRuntime") &&
                    (contract == null || version == contract)
                if (!providedHere && !native.optBoolean("module") && !native.optBoolean("fallback")) return false
            }
            return true
        }

        // WebCrypto and CryptoKit use raw P-256 signatures. Android's JCA takes DER.
        private fun valid(key: ByteArray, signature: String, data: String): Boolean {
            val raw = signature.decodeBase64()?.toByteArray() ?: return false
            if (raw.size != 64) return false
            fun integer(offset: Int): ByteArray {
                val value = BigInteger(1, raw.copyOfRange(offset, offset + 32)).toByteArray()
                return byteArrayOf(2, value.size.toByte()) + value
            }
            val pair = integer(0) + integer(32)
            val verifier = Signature.getInstance("SHA256withECDSA")
            verifier.initVerify(KeyFactory.getInstance("EC").generatePublic(X509EncodedKeySpec(key)))
            verifier.update(data.toByteArray())
            return verifier.verify(byteArrayOf(48, pair.size.toByte()) + pair)
        }
    }

    val required = roots.isNotEmpty()

    /** The environment this app's own key belongs to; never one an answer names. */
    val environment = if (publishableKey.startsWith("vh_pk_test_")) "test" else "production"

    private val credential = if (required) hash(publishableKey) else ""
    private val file = directory?.let { File(it, "flow-delivery-$credential.json") }
    private fun scope(subject: String, location: String) = hash(message(listOf(subject, location)))

    /** What a change of the ledger comes to; one that is not [required] may fail to be stored. */
    private class Change(val ledger: Ledger, val required: Boolean = true)

    /**
     * The ledger after [change], or `null` when it cannot be read yet or the change could not be
     * stored. The file lives outside both caches, under noBackupFilesDir. A missing or damaged one
     * says nothing: only a live answer writes it anew, never a restored cache entry.
     */
    private fun update(change: (Ledger) -> Change): Ledger? = synchronized(withdrawn) {
        val target = file ?: return null
        try {
            val stored = if (target.exists()) Ledger.parse(target.readText()) else null
            val before = stored ?: Ledger()
            val change = change(before)
            // In force from here on, even when it cannot be stored.
            withdrawn.getOrPut(target) { mutableSetOf() } += change.ledger.withdrawn
            if (change.ledger != before) {
                try {
                    store(target, change.ledger.toJson().toString())
                } catch (error: IOException) {
                    if (change.required) throw error
                }
            }
            change.ledger
        } catch (_: IOException) {
            null
        }
    }

    private fun store(target: File, encoded: String) {
        val temporary = File.createTempFile("flow", ".tmp", target.parentFile)
        try {
            temporary.outputStream().use { stream ->
                stream.write(encoded.toByteArray())
                stream.fd.sync()
            }
            if (!temporary.renameTo(target)) throw IOException("Failed to persist flow decision")
        } finally {
            temporary.delete()
        }
    }

    // Interface revisions resolve independently but share the same signed decision.
    // Confirming a frame does not change which decision the request observed.
    data class Observation(val key: String, val epoch: Long?, val id: String?)

    private fun observation(ledger: Ledger, key: String): Observation {
        val decision = ledger.decisions[key]
        return Observation(key, decision?.epoch, decision?.current?.id)
    }

    /** What is decided for [location] now; `null` when it cannot be read. */
    fun observe(subject: String, location: String): Observation? {
        val key = scope(subject, location)
        return update { Change(it) }?.let { observation(it, key) }
    }

    /** An empty answer or failure may revoke only the decision it started with. */
    fun deny(before: Observation): Boolean {
        var current = false
        val stored = update { ledger ->
            current = observation(ledger, before.key) == before
            val decision = ledger.decisions[before.key]
            Change(if (current && decision != null) ledger.with(before.key, Decision(decision.epoch)) else ledger)
        }
        return stored != null && current
    }

    /**
     * The installation a signed flow is delivered to, as the resolve request reports it: the SDK
     * and app headers that the release and assignment signatures cover besides the engine.
     */
    data class Installation(
        val platform: String,
        val flavor: String,
        val sdk: String,
        val sdkVersion: String,
        val bundleId: String,
        val storefront: String?,
    )

    /** What one preview poll sent, which its answer's lease must be for. */
    class PreviewRequest(val code: String, val token: String, val distinctId: String, val nonce: String)

    /**
     * Until when, on the clock [now] was read from, this device may show the build [delivery] holds,
     * or `null` when it may not. The lease answers this poll, so its time runs from here: neither
     * clock is compared with the server's. Without a key there is nothing to check it with, and no
     * end. With one, a build without a valid lease is refused.
     */
    fun verifyPreview(delivery: JSONObject, request: PreviewRequest, now: Long): Long? {
        if (!required) return Long.MAX_VALUE
        val installation = installation ?: return null
        try {
            val lease = delivery.optJSONObject("lease") ?: return null
            val pkg = delivery.getJSONObject("flowPackage")
            val nonce = lease.getString("nonce")
            val issued = lease.getLong("issuedAt")
            val expiry = lease.getLong("expiresAt")
            val root = roots.firstOrNull { it.keyId == lease.getString("keyId") } ?: return null
            if (lease.getString("environment") != environment || nonce.isEmpty() || nonce != request.nonce ||
                issued < 0 || issued < root.validFrom ||
                expiry > root.validUntil || expiry <= issued || !pkg.isNull("runtime")
            ) return null
            val productIds = pkg.getJSONArray("productIds").let { list -> List(list.length()) { list.getString(it) } }
            val signed = message(
                listOf(
                    "vh.flow.preview.1", root.keyId, lease.getString("organizationId"), lease.getString("projectId"),
                    environment, credential,
                    installation.platform, installation.flavor, installation.sdk, installation.sdkVersion,
                    installation.bundleId, installation.storefront.orEmpty(),
                    request.code, hash(request.token), hash(request.distinctId),
                    delivery.getString("id"), delivery.getInt("number").toString(),
                    pkg.getString("sha256"), pkg.getInt("abiVersion").toString(), pkg.getString("url"),
                    pkg.getBoolean("shouldEndFlowOnPurchase").toString(), productIds.size.toString(),
                ) + productIds + listOf(nonce, issued.toString(), expiry.toString()),
            )
            return (now + expiry - issued).takeIf { valid(root.assignment, lease.getString("signature"), signed) }
        } catch (_: JSONException) {
            return null
        } catch (_: GeneralSecurityException) {
            return null
        }
    }

    /**
     * A nonce is present only for a live resolve. Cache reads must match the persisted decision.
     *
     * [generation] is the subject generation the request reported; an answer for any other
     * generation is refused, and so is every signed answer when it is missing or blank. [shown] asks
     * for the answer whose flow was last drawn here rather than the one in force.
     *
     * @throws OutOfOrder for a proven answer that arrived after a newer one.
     */
    fun verify(
        raw: JSONObject,
        subject: String,
        location: String,
        revision: Int,
        engine: FlowEngineCapabilities?,
        now: Moment,
        nonce: String? = null,
        stale: Boolean = false,
        generation: String? = null,
        shown: Boolean = false,
    ): Permit? {
        if (!required) return if (unsignedAllowed(raw, engine)) Permit(stale, null, { true }, { true }) else null
        if (engine == null || !engine.runsSignedFlows || generation.isNullOrBlank()) return null
        val installation = installation ?: return null
        if (installation.platform != "android" || installation.flavor != "native" || installation.bundleId.isBlank()) {
            return null
        }
        try {
            val answer = PaywallAnswer.fromJson(raw) ?: return null
            val place = raw.getJSONObject("location")
            val showing = raw.getJSONObject("showing")
            val build = showing.getJSONObject("paywallRelease")
            val pkg = build.getJSONObject("flowPackage")
            val proof = raw.getJSONObject("proof")
            val root = roots.firstOrNull { it.keyId == proof.getString("keyId") } ?: return null
            if (proof.getString("environment") != environment) return null
            val organization = proof.getString("organizationId")
            val project = proof.getString("projectId")
            val issued = proof.getLong("issuedAt")
            val expiry = proof.getLong("expiresAt")
            val epoch = proof.getLong("epoch")
            val challenge = proof.getString("nonce")
            val experiment = proof.getString("experimentId")
            val arm = proof.getString("arm")
            val paywall = showing.getString("paywallId")
            val releaseId = build.getString("releaseId")
            // Organization, project, environment, subject generation and the signed flow: the scope
            // of the presentation's durable choice journal, which a signed flow never lacks. The
            // release stays out of it, so deploying the flow again keeps what a person was given.
            // The campaign comes from the package.
            val journalFields = listOf(organization, project, environment, generation, paywall)
            if (!journalFields.all(::journalField)) return null
            val sha256 = pkg.getString("sha256")
            val abi = pkg.get("abiVersion")
            val version = build.get("version")
            val withdrawn = raw.optJSONArray("withdrawnPackages")?.let { list -> List(list.length()) { list.getString(it) } }
                .orEmpty()
            val productIds = pkg.getJSONArray("productIds").let { list -> List(list.length()) { list.getString(it) } }
            if (epoch !in 1..MAX_EPOCH || challenge.isEmpty() || (nonce != null && challenge != nonce) ||
                issued < 0 || issued < root.validFrom || expiry > root.validUntil ||
                expiry <= issued || expiry - issued > 604_800_000 ||
                experiment.isEmpty() != arm.isEmpty() ||
                place.getString("slug") != location || showing.getString("paywallReleaseId") != releaseId ||
                showing.optJSONObject("paywall")?.let { it.getString("id") != paywall } == true ||
                abi !is Int || abi != FlowEngineCapabilities.DELIVERED_PACKAGE_ABI || version !is Int ||
                !pkg.isNull("runtime") ||
                // The answer the rest of the SDK reads is the one verified here.
                answer.paywall.flowPackage?.sha256 != sha256 || answer.paywall.releaseId != releaseId ||
                answer.paywall.flowId != paywall || answer.withdrawnPackages != withdrawn
            ) return null
            val requirements = proof.getString("requirements")
            if (!satisfies(JSONObject(requirements), engine, installation)) return null

            val tenant = listOf(root.keyId, organization, project, environment, credential)
            val headers = engine.headers()
            val reported = listOf(
                installation.platform, installation.flavor, installation.sdk, installation.sdkVersion,
                installation.bundleId, installation.storefront.orEmpty(),
                headers[FlowEngineCapabilities.FAMILY_HEADER].orEmpty(),
                headers[FlowEngineCapabilities.FEATURES_HEADER].orEmpty(),
                headers[FlowEngineCapabilities.PACKAGE_ABI_HEADER].orEmpty(),
                headers[FlowEngineCapabilities.PACKAGE_FLAGS_HEADER].orEmpty(),
                headers[FlowEngineCapabilities.GUEST_ABI_HEADER].orEmpty(),
                headers[FlowEngineCapabilities.DRAW_LIST_HEADER].orEmpty(),
                headers[FlowEngineCapabilities.NATIVE_COMPONENTS_HEADER].orEmpty(),
                headers[FlowEngineCapabilities.RUNTIME_BRIDGE_HEADER].orEmpty(),
            )
            val screens = pkg.optJSONArray("screensWithoutExit")?.let { list -> List(list.length()) { list.getInt(it) } }
            val manifest = message(
                listOf("vh.flow.release.2") + tenant + reported + listOf(
                    paywall, releaseId, version.toString(), sha256, abi.toString(), requirements, pkg.getString("url"),
                    pkg.getString("kind"), pkg.getBoolean("shouldEndFlowOnPurchase").toString(),
                    productIds.size.toString(),
                ) + productIds + listOf(screens.orEmpty().joinToString(","), build.optStringOrEmpty("publishedAt")),
            )
            val release = proof.getString("release")
            val assignment = message(
                listOf("vh.flow.assignment.2") + tenant + listOf(
                    release, place.getString("id"), location, place.getInt("interfaceRevision").toString(),
                    showing.getString("id"), showing.getString("type"), showing.getString("startedAt"),
                    showing.optStringOrEmpty("exposureToken"), experiment, arm, hash(subject), generation,
                ) + reported + listOf(
                    revision.toString(), challenge, issued.toString(), expiry.toString(), epoch.toString(),
                ) + withdrawn,
            )
            if (!valid(root.release, release, manifest) || !valid(root.assignment, proof.getString("assignment"), assignment)) return null
            val journal = JSONArray(journalFields).toString().replace("\\/", "/")

            val key = scope(subject, location)
            val id = hash(assignment)
            var isStale = stale
            var accepted = false
            var late = false
            update { ledger ->
                val decision = ledger.decisions[key] ?: Decision()
                if (nonce != null) {
                    // The server proved this answer, so what it withdraws is withdrawn in any order.
                    val refusing = ledger.withdrawing(withdrawn)
                    if (epoch > decision.epoch) {
                        accepted = true
                        val current = Held(id, sha256, 0, now)
                        return@update Change(refusing.with(key, decision.copy(epoch = epoch, current = current)))
                    }
                    accepted = epoch == decision.epoch && decision.current?.id == id
                    late = !accepted
                    return@update Change(refusing)
                }
                val held = if (shown) decision.shown else decision.current
                accepted = held != null && held.id == id && (shown || decision.epoch == epoch) &&
                    held.age(now) < expiry - issued && sha256 !in ledger.withdrawn
                if (!accepted || held == null) return@update Change(ledger)
                isStale = stale || held.isStale(now)
                if (!held.needsMark(now)) return@update Change(ledger)
                fun mark(answer: Held?) = if (answer?.id == id) answer.marked(now) else answer
                Change(
                    ledger.with(key, decision.copy(current = mark(decision.current), shown = mark(decision.shown))),
                    required = false,
                )
            } ?: return null
            if (late) throw OutOfOrder()
            if (!accepted) return null
            val permit = Permit(
                isStale,
                journal,
                { synchronized(Companion.withdrawn) { sha256 !in Companion.withdrawn[file].orEmpty() } },
                {
                    var drawn = false
                    val stored = update { ledger ->
                        val decision = ledger.decisions[key]
                        val current = decision?.current?.takeIf { it.id == id }
                        val before = decision?.shown?.id == id
                        drawn = (before || current != null) && sha256 !in ledger.withdrawn
                        Change(
                            if (drawn && !before && decision != null) ledger.with(key, decision.copy(shown = current)) else ledger,
                        )
                    }
                    stored != null && drawn
                },
            )
            return permit.takeIf { it.allowed() }
        } catch (_: JSONException) {
            return null
        } catch (_: GeneralSecurityException) {
            return null
        } catch (_: IllegalArgumentException) {
            return null
        }
    }
}

/**
 * The subject generation a flow resolve reports as `x-ui-subject-generation`, and every signed
 * answer is verified against: an opaque random value, never derived from the identity, kept for
 * the identity in effect across launches and ended whenever the identity changes. An answer
 * signed for an older generation then fails verification by itself.
 *
 * [read] and [write] hold one record, for the current identity only (`null` removes it), which
 * names the identity only by a digest. A missing, unreadable or blank record starts a new
 * generation, which refuses every answer signed before. [identity] is the identity in effect: a
 * read for any other, as one that straddles a switch, gets none, which refuses the answer.
 */
internal class FlowSubjectGeneration(
    private val read: () -> String?,
    private val write: (String?) -> Unit,
    private val identity: () -> String,
    private val mint: () -> String = { java.util.UUID.randomUUID().toString() },
) {
    /** The generation in force, as `owner digest` to value, once read or started. */
    private var held: Pair<String, String>? = null

    /** Counts [forget] calls, so a read made across one is not adopted. */
    private var forgotten = 0L

    /**
     * The generation of [subject], started now if none is kept for it; `null` once [subject] is not
     * the identity in effect. The stored record is read outside the lock, as the read may wait for
     * storage to load: an identity change never waits for it.
     */
    fun current(subject: String): String? {
        val owner = owner(subject)
        while (true) {
            val before = synchronized(this) {
                if (identity() != subject) return null
                held?.takeIf { it.first == owner }?.let { return it.second }
                forgotten
            }
            val stored = try {
                read()?.let(::JSONObject)
            } catch (_: JSONException) {
                null
            }
            synchronized(this) {
                // A change of identity meanwhile ended whatever was read: read again.
                if (forgotten != before) return@synchronized
                if (identity() != subject) return null
                held?.takeIf { it.first == owner }?.let { return it.second }
                val kept = stored?.optString("generation").orEmpty()
                val generation = if (stored?.optString("subject") == owner && kept.isNotBlank()) {
                    kept
                } else {
                    mint().also { write(JSONObject().put("subject", owner).put("generation", it).toString()) }
                }
                held = owner to generation
                return generation
            }
        }
    }

    /** Whether [generation] is still the one in force: false after any change of identity. */
    @Synchronized
    fun isCurrent(generation: String): Boolean = held?.second == generation

    /**
     * Ends the generation in effect, on a sign-in, a sign-out or another change of identity: the
     * next resolve starts a new one, even for an identity that had one before. [mayBeStored] is
     * whether a record can exist that this process has not read, as for an engine that runs signed
     * flows; without it and with none read or started here, storage is left alone.
     */
    @Synchronized
    fun forget(mayBeStored: Boolean = true) {
        forgotten++
        val had = held != null
        held = null
        if (had || mayBeStored) write(null)
    }

    private fun owner(subject: String) = FlowPackageStore.sha256Hex("subject-generation:$subject".toByteArray())
}
