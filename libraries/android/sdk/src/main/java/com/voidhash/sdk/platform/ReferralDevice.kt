package com.voidhash.sdk.platform

import android.annotation.SuppressLint
import android.content.Context
import android.provider.Settings
import java.security.MessageDigest

/** What some old devices all answered instead of an id of their own. */
private const val SHARED_ANDROID_ID = "9774d56d682e549c"

/**
 * An id that stays the same when the app is deleted and installed again. It is sent only with
 * referral codes and invite links, so that Voidhash can tell a second account on one device from
 * another person. Only a digest of `ANDROID_ID` with the app's package and key leaves the device,
 * so it cannot be matched with another app's. `null` when the device has none.
 */
@SuppressLint("HardwareIds")
internal fun referralDeviceId(context: Context, publishableKey: String): String? {
    val androidId = Settings.Secure.getString(context.contentResolver, Settings.Secure.ANDROID_ID)
    if (androidId.isNullOrBlank() || androidId == SHARED_ANDROID_ID) return null
    return MessageDigest.getInstance("SHA-256")
        .digest("$androidId:${context.packageName}:$publishableKey".toByteArray())
        .joinToString("") { "%02x".format(it) }
}
