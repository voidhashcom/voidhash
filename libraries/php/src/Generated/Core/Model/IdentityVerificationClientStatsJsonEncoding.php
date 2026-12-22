<?php

namespace Voidhash\Generated\Core\Model;

class IdentityVerificationClientStatsJsonEncoding
{
    /**
     * @var array
     */
    protected $initialized = [];
    public function isInitialized($property): bool
    {
        return array_key_exists($property, $this->initialized);
    }
    /**
     * The platform the app reported, such as `ios`; `unknown` when it reported none.
     *
     * @var string
     */
    protected $platform;
    /**
     * The app's version as it reported it; `unknown` when it reported none.
     *
     * @var string
     */
    protected $appVersion;
    /**
     * The Voidhash SDK in the app, such as `react-native`; `other` for builds past the 200 counted apart each day.
     *
     * @var string
     */
    protected $sdk;
    /**
     * The SDK's version.
     *
     * @var string
     */
    protected $sdkVersion;
    /**
     * Requests with a valid identity token.
     *
     * @var int
     */
    protected $signed;
    /**
     * Requests without an identity token.
     *
     * @var int
     */
    protected $unsigned;
    /**
     * Requests whose identity token was refused, or would be with `enforce`.
     *
     * @var int
     */
    protected $invalid;
    /**
     * Why the last invalid identity token was refused; null when none was.
     *
     * @var string|null
     */
    protected $lastInvalidReason;
    /**
     * When the last request without a valid identity token arrived; null when every one had one.
     *
     * @var string|null
     */
    protected $lastUnverifiedAt;
    /**
     * The platform the app reported, such as `ios`; `unknown` when it reported none.
     *
     * @return string
     */
    public function getPlatform(): string
    {
        return $this->platform;
    }
    /**
     * The platform the app reported, such as `ios`; `unknown` when it reported none.
     *
     * @param string $platform
     *
     * @return self
     */
    public function setPlatform(string $platform): self
    {
        $this->initialized['platform'] = true;
        $this->platform = $platform;
        return $this;
    }
    /**
     * The app's version as it reported it; `unknown` when it reported none.
     *
     * @return string
     */
    public function getAppVersion(): string
    {
        return $this->appVersion;
    }
    /**
     * The app's version as it reported it; `unknown` when it reported none.
     *
     * @param string $appVersion
     *
     * @return self
     */
    public function setAppVersion(string $appVersion): self
    {
        $this->initialized['appVersion'] = true;
        $this->appVersion = $appVersion;
        return $this;
    }
    /**
     * The Voidhash SDK in the app, such as `react-native`; `other` for builds past the 200 counted apart each day.
     *
     * @return string
     */
    public function getSdk(): string
    {
        return $this->sdk;
    }
    /**
     * The Voidhash SDK in the app, such as `react-native`; `other` for builds past the 200 counted apart each day.
     *
     * @param string $sdk
     *
     * @return self
     */
    public function setSdk(string $sdk): self
    {
        $this->initialized['sdk'] = true;
        $this->sdk = $sdk;
        return $this;
    }
    /**
     * The SDK's version.
     *
     * @return string
     */
    public function getSdkVersion(): string
    {
        return $this->sdkVersion;
    }
    /**
     * The SDK's version.
     *
     * @param string $sdkVersion
     *
     * @return self
     */
    public function setSdkVersion(string $sdkVersion): self
    {
        $this->initialized['sdkVersion'] = true;
        $this->sdkVersion = $sdkVersion;
        return $this;
    }
    /**
     * Requests with a valid identity token.
     *
     * @return int
     */
    public function getSigned(): int
    {
        return $this->signed;
    }
    /**
     * Requests with a valid identity token.
     *
     * @param int $signed
     *
     * @return self
     */
    public function setSigned(int $signed): self
    {
        $this->initialized['signed'] = true;
        $this->signed = $signed;
        return $this;
    }
    /**
     * Requests without an identity token.
     *
     * @return int
     */
    public function getUnsigned(): int
    {
        return $this->unsigned;
    }
    /**
     * Requests without an identity token.
     *
     * @param int $unsigned
     *
     * @return self
     */
    public function setUnsigned(int $unsigned): self
    {
        $this->initialized['unsigned'] = true;
        $this->unsigned = $unsigned;
        return $this;
    }
    /**
     * Requests whose identity token was refused, or would be with `enforce`.
     *
     * @return int
     */
    public function getInvalid(): int
    {
        return $this->invalid;
    }
    /**
     * Requests whose identity token was refused, or would be with `enforce`.
     *
     * @param int $invalid
     *
     * @return self
     */
    public function setInvalid(int $invalid): self
    {
        $this->initialized['invalid'] = true;
        $this->invalid = $invalid;
        return $this;
    }
    /**
     * Why the last invalid identity token was refused; null when none was.
     *
     * @return string|null
     */
    public function getLastInvalidReason(): ?string
    {
        return $this->lastInvalidReason;
    }
    /**
     * Why the last invalid identity token was refused; null when none was.
     *
     * @param string|null $lastInvalidReason
     *
     * @return self
     */
    public function setLastInvalidReason(?string $lastInvalidReason): self
    {
        $this->initialized['lastInvalidReason'] = true;
        $this->lastInvalidReason = $lastInvalidReason;
        return $this;
    }
    /**
     * When the last request without a valid identity token arrived; null when every one had one.
     *
     * @return string|null
     */
    public function getLastUnverifiedAt(): ?string
    {
        return $this->lastUnverifiedAt;
    }
    /**
     * When the last request without a valid identity token arrived; null when every one had one.
     *
     * @param string|null $lastUnverifiedAt
     *
     * @return self
     */
    public function setLastUnverifiedAt(?string $lastUnverifiedAt): self
    {
        $this->initialized['lastUnverifiedAt'] = true;
        $this->lastUnverifiedAt = $lastUnverifiedAt;
        return $this;
    }
}