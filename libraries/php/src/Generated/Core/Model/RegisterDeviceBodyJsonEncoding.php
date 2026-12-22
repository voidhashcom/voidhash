<?php

namespace Voidhash\Generated\Core\Model;

class RegisterDeviceBodyJsonEncoding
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
     * The device's platform. Required with `apns` and `fcm`. An `expo` device may leave it out and is then stored without one; registering the same Expo push token again without it keeps the platform it has.
     *
     * @var string|null
     */
    protected $platform;
    /**
     * The push service that delivers to the device: `fcm` (Firebase), `apns` (Apple) or `expo` (Expo's push service).
     *
     * @var string
     */
    protected $provider;
    /**
     * The device's push credential: an FCM registration token, the APNs device token as hex, or an Expo push token (`ExponentPushToken[...]` or `ExpoPushToken[...]`). An Expo push token is accepted only with `expo`, and `expo` accepts only an Expo push token.
     *
     * @var string
     */
    protected $platformToken;
    /**
     * The app's bundle id, which APNs delivers to; required with `apns`, ignored with `expo`.
     *
     * @var string|null
     */
    protected $bundleId;
    /**
     * The APNs environment the token belongs to: `sandbox` for development builds, `production` otherwise. Required with `apns`, ignored by FCM and Expo.
     *
     * @var string|null
     */
    protected $environment;
    /**
     * Installation UUID when ad attribution consent is granted. Unknown installs are ignored.
     *
     * @var string|null
     */
    protected $installId;
    /**
     * The device-token id an earlier install of the app registered, which is removed now that it is replaced.
     *
     * @var string|null
     */
    protected $previousPushDeviceTokenId;
    /**
     * Whether the app's own switch lets this device receive push notifications. With `false` the device stays registered and Voidhash sends it nothing. Left out, the device keeps the choice it has, or the one of the device it replaces.
     *
     * @var bool|null
     */
    protected $enabled;
    /**
     * @var string
     */
    protected $permission;
    /**
     * The device's platform. Required with `apns` and `fcm`. An `expo` device may leave it out and is then stored without one; registering the same Expo push token again without it keeps the platform it has.
     *
     * @return string|null
     */
    public function getPlatform(): ?string
    {
        return $this->platform;
    }
    /**
     * The device's platform. Required with `apns` and `fcm`. An `expo` device may leave it out and is then stored without one; registering the same Expo push token again without it keeps the platform it has.
     *
     * @param string|null $platform
     *
     * @return self
     */
    public function setPlatform(?string $platform): self
    {
        $this->initialized['platform'] = true;
        $this->platform = $platform;
        return $this;
    }
    /**
     * The push service that delivers to the device: `fcm` (Firebase), `apns` (Apple) or `expo` (Expo's push service).
     *
     * @return string
     */
    public function getProvider(): string
    {
        return $this->provider;
    }
    /**
     * The push service that delivers to the device: `fcm` (Firebase), `apns` (Apple) or `expo` (Expo's push service).
     *
     * @param string $provider
     *
     * @return self
     */
    public function setProvider(string $provider): self
    {
        $this->initialized['provider'] = true;
        $this->provider = $provider;
        return $this;
    }
    /**
     * The device's push credential: an FCM registration token, the APNs device token as hex, or an Expo push token (`ExponentPushToken[...]` or `ExpoPushToken[...]`). An Expo push token is accepted only with `expo`, and `expo` accepts only an Expo push token.
     *
     * @return string
     */
    public function getPlatformToken(): string
    {
        return $this->platformToken;
    }
    /**
     * The device's push credential: an FCM registration token, the APNs device token as hex, or an Expo push token (`ExponentPushToken[...]` or `ExpoPushToken[...]`). An Expo push token is accepted only with `expo`, and `expo` accepts only an Expo push token.
     *
     * @param string $platformToken
     *
     * @return self
     */
    public function setPlatformToken(string $platformToken): self
    {
        $this->initialized['platformToken'] = true;
        $this->platformToken = $platformToken;
        return $this;
    }
    /**
     * The app's bundle id, which APNs delivers to; required with `apns`, ignored with `expo`.
     *
     * @return string|null
     */
    public function getBundleId(): ?string
    {
        return $this->bundleId;
    }
    /**
     * The app's bundle id, which APNs delivers to; required with `apns`, ignored with `expo`.
     *
     * @param string|null $bundleId
     *
     * @return self
     */
    public function setBundleId(?string $bundleId): self
    {
        $this->initialized['bundleId'] = true;
        $this->bundleId = $bundleId;
        return $this;
    }
    /**
     * The APNs environment the token belongs to: `sandbox` for development builds, `production` otherwise. Required with `apns`, ignored by FCM and Expo.
     *
     * @return string|null
     */
    public function getEnvironment(): ?string
    {
        return $this->environment;
    }
    /**
     * The APNs environment the token belongs to: `sandbox` for development builds, `production` otherwise. Required with `apns`, ignored by FCM and Expo.
     *
     * @param string|null $environment
     *
     * @return self
     */
    public function setEnvironment(?string $environment): self
    {
        $this->initialized['environment'] = true;
        $this->environment = $environment;
        return $this;
    }
    /**
     * Installation UUID when ad attribution consent is granted. Unknown installs are ignored.
     *
     * @return string|null
     */
    public function getInstallId(): ?string
    {
        return $this->installId;
    }
    /**
     * Installation UUID when ad attribution consent is granted. Unknown installs are ignored.
     *
     * @param string|null $installId
     *
     * @return self
     */
    public function setInstallId(?string $installId): self
    {
        $this->initialized['installId'] = true;
        $this->installId = $installId;
        return $this;
    }
    /**
     * The device-token id an earlier install of the app registered, which is removed now that it is replaced.
     *
     * @return string|null
     */
    public function getPreviousPushDeviceTokenId(): ?string
    {
        return $this->previousPushDeviceTokenId;
    }
    /**
     * The device-token id an earlier install of the app registered, which is removed now that it is replaced.
     *
     * @param string|null $previousPushDeviceTokenId
     *
     * @return self
     */
    public function setPreviousPushDeviceTokenId(?string $previousPushDeviceTokenId): self
    {
        $this->initialized['previousPushDeviceTokenId'] = true;
        $this->previousPushDeviceTokenId = $previousPushDeviceTokenId;
        return $this;
    }
    /**
     * Whether the app's own switch lets this device receive push notifications. With `false` the device stays registered and Voidhash sends it nothing. Left out, the device keeps the choice it has, or the one of the device it replaces.
     *
     * @return bool|null
     */
    public function getEnabled(): ?bool
    {
        return $this->enabled;
    }
    /**
     * Whether the app's own switch lets this device receive push notifications. With `false` the device stays registered and Voidhash sends it nothing. Left out, the device keeps the choice it has, or the one of the device it replaces.
     *
     * @param bool|null $enabled
     *
     * @return self
     */
    public function setEnabled(?bool $enabled): self
    {
        $this->initialized['enabled'] = true;
        $this->enabled = $enabled;
        return $this;
    }
    /**
     * @return string
     */
    public function getPermission(): string
    {
        return $this->permission;
    }
    /**
     * @param string $permission
     *
     * @return self
     */
    public function setPermission(string $permission): self
    {
        $this->initialized['permission'] = true;
        $this->permission = $permission;
        return $this;
    }
}