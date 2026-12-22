# AndroidX Navigation is an optional integration: the SDK compiles against it and reaches it only
# in an app that ships it, for fragment destination names and VoidhashScreenTracking. An app
# without it must not fail its R8 build over classes the SDK never loads there.
-dontwarn androidx.navigation.**

# Optional ad identifiers are read by reflection only when their SDK is present.
-keep,allowoptimization class com.google.android.gms.ads.identifier.AdvertisingIdClient {
    public static *** getAdvertisingIdInfo(android.content.Context);
}
-keep,allowoptimization class com.google.android.gms.ads.identifier.AdvertisingIdClient$Info {
    public boolean isLimitAdTrackingEnabled();
    public java.lang.String getId();
}
-keep,allowoptimization class com.facebook.appevents.AppEventsLogger {
    public static java.lang.String getAnonymousAppDeviceGUID(android.content.Context);
}

# A tapped notification that reaches an activity already open is read through its new-intent
# listener, found by name: the SDK depends on no AndroidX activity.
-keepclassmembers class androidx.activity.ComponentActivity {
    public void addOnNewIntentListener(androidx.core.util.Consumer);
}
-keep interface androidx.core.util.Consumer { *; }
