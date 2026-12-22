package com.voidhash.sdk

/** Why there is no usable identity token for a person. */
enum class IdentityTokenFailureReason {
    /** Voidhash refused the token as expired: the backend's clock is wrong, or the token was reused. */
    EXPIRED,

    /** Voidhash knows no key that made the token's signature: the key was removed, or is another project's. */
    INVALID_SIGNATURE,

    /** The callback returned something other than an identity token, or one signed the wrong way. */
    INVALID_TOKEN,

    /** The callback threw, took too long, or returned nothing while Voidhash needs a token. */
    PROVIDER_FAILED,

    /** The token was signed for another person than the one the callback was asked for. */
    WRONG_PERSON,
}

/**
 * What [VoidhashOptions.onIdentityTokenFailure] is told.
 *
 * @property distinctId the person the token was for, who is signed in now.
 * @property message a sentence for the app's logs. It never holds the token.
 */
data class IdentityTokenFailure(
    val distinctId: String,
    val reason: IdentityTokenFailureReason,
    val message: String,
)
