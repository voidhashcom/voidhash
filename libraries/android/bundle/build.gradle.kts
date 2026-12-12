plugins {
    id("com.android.library")
}

// The renderer implements the SDK's flow interfaces. Expose both through one dependency
// without asking either module to depend on itself.
android {
    namespace = "com.voidhash.bundle"
    compileSdk = (findProperty("Voidhash_compileSdkVersion") as String?)?.toInt() ?: 35

    defaultConfig {
        minSdk = (findProperty("Voidhash_minSdkVersion") as String?)?.toInt() ?: 23
    }
}

dependencies {
    api(project(":voidhash-ui"))
    testImplementation("junit:junit:4.13.2")
}
