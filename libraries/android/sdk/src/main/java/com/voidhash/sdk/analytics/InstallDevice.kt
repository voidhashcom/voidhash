package com.voidhash.sdk.analytics

import android.content.Context
import android.os.Build
import com.voidhash.sdk.platform.PlatformInfo
import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.currentCoroutineContext
import kotlinx.coroutines.ensureActive
import kotlinx.coroutines.withContext
import org.json.JSONObject
import java.io.File
import java.util.TimeZone
import java.util.UUID

/** Install identity belongs to this project on this installation, even after Android restores preferences. */
internal class InstallDevice(
    private val context: Context,
    private val namespace: String,
    private val collectAdvertisingId: Boolean,
    private val optionalClass: (String) -> Class<*> = { Class.forName(it) },
) {
    private val id by lazy {
        val file = File(context.noBackupFilesDir, "voidhash-${namespace}install")
        val stored = if (file.exists()) file.readText() else null
        stored?.takeIf { runCatching { UUID.fromString(it) }.isSuccess }
            ?: UUID.randomUUID().toString().also { file.writeText(it) }
    }

    suspend fun installId(): String = withContext(Dispatchers.IO) { id }

    @Suppress("DEPRECATION")
    suspend fun facts(platform: PlatformInfo, disabled: Set<String>): JSONObject = withContext(Dispatchers.IO) {
        val installer = try {
            val manager = context.packageManager
            if (Build.VERSION.SDK_INT >= 30) manager.getInstallSourceInfo(context.packageName).installingPackageName
            else manager.getInstallerPackageName(context.packageName)
        } catch (_: android.content.pm.PackageManager.NameNotFoundException) {
            null
        } catch (_: SecurityException) {
            null
        }
        val screen = context.resources.displayMetrics
        val device = JSONObject()
            .put("model", platform.deviceName.orEmpty())
            .put("manufacturer", Build.MANUFACTURER ?: platform.deviceBrand.orEmpty())
            .put("locale", platform.locales.firstOrNull().orEmpty())
            .put("timezone", TimeZone.getDefault().id)
            .put("screen_width", screen.widthPixels)
            .put("screen_height", screen.heightPixels)
            .put("screen_density", screen.density.toDouble())
        JSONObject().put("device", device)
            .put("installer_package", installer ?: JSONObject.NULL)
            .put("ad_identifiers", identifiers(disabled))
    }

    internal suspend fun identifiers(disabled: Set<String>): JSONObject {
        val ids = JSONObject()
        currentCoroutineContext().ensureActive()
        if (collectAdvertisingId && "gaid" !in disabled) ids.put("gaid", optionalId {
            val client = optionalClass("com.google.android.gms.ads.identifier.AdvertisingIdClient")
            val info = client.getMethod("getAdvertisingIdInfo", Context::class.java).invoke(null, context)
                ?: return@optionalId null
            if (info.javaClass.getMethod("isLimitAdTrackingEnabled").invoke(info) != false) return@optionalId null
            info.javaClass.getMethod("getId").invoke(info) as? String
        })
        currentCoroutineContext().ensureActive()
        if ("meta_anon_id" !in disabled) ids.put("meta_anon_id", optionalId {
            val logger = optionalClass("com.facebook.appevents.AppEventsLogger")
            logger.getMethod("getAnonymousAppDeviceGUID", Context::class.java).invoke(null, context) as? String
        })
        return ids
    }

    // Both SDKs are optional. A present but uninitialized SDK may throw on first use.
    private inline fun optionalId(read: () -> String?): String? = try {
        read()?.trim()?.takeIf { id -> id.any { it != '0' && it != '-' } }
    } catch (_: ReflectiveOperationException) {
        null
    } catch (_: LinkageError) {
        null
    } catch (_: SecurityException) {
        null
    }
}
