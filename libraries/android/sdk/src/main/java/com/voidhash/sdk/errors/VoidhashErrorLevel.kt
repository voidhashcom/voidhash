package com.voidhash.sdk.errors

/** How bad an error is. */
enum class VoidhashErrorLevel {
    /** It did not stop what the app was doing. */
    WARNING,
    ERROR,

    /** It ended the app. */
    FATAL,
}
