<?php

namespace Voidhash\Generated\Core\Model;

class PersonImportDevice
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
     * The push service that delivers to the device: `apns`, `fcm` or `expo`. An Expo push token (`ExponentPushToken[…]` or `ExpoPushToken[…]`) goes under `expo`, and only an Expo push token does: a row that mixes them fails with `device_token_invalid`.
     *
     * @var string|null
     */
    protected $provider;
    /**
     * The device's platform: `ios` or `android`. Required with `apns`, which is `ios`, and `fcm`; an `expo` device may leave it out, and is then stored without one.
     *
     * @var string|null
     */
    protected $platform;
    /**
     * The device's push token as your app received it: an FCM registration token, the APNs device token as hex, or an Expo push token. 1 to 1,024 characters without spaces.
     *
     * @var string|null
     */
    protected $token;
    /**
     * The bundle id of the app the token belongs to. Required with `apns`, ignored with `expo`.
     *
     * @var string|null
     */
    protected $bundleId;
    /**
     * The APNs environment the token belongs to: `production`, or `sandbox` for development builds. Required with `apns`, ignored by FCM and Expo.
     *
     * @var string|null
     */
    protected $environment;
    /**
     * The push service that delivers to the device: `apns`, `fcm` or `expo`. An Expo push token (`ExponentPushToken[…]` or `ExpoPushToken[…]`) goes under `expo`, and only an Expo push token does: a row that mixes them fails with `device_token_invalid`.
     *
     * @return string|null
     */
    public function getProvider(): ?string
    {
        return $this->provider;
    }
    /**
     * The push service that delivers to the device: `apns`, `fcm` or `expo`. An Expo push token (`ExponentPushToken[…]` or `ExpoPushToken[…]`) goes under `expo`, and only an Expo push token does: a row that mixes them fails with `device_token_invalid`.
     *
     * @param string|null $provider
     *
     * @return self
     */
    public function setProvider(?string $provider): self
    {
        $this->initialized['provider'] = true;
        $this->provider = $provider;
        return $this;
    }
    /**
     * The device's platform: `ios` or `android`. Required with `apns`, which is `ios`, and `fcm`; an `expo` device may leave it out, and is then stored without one.
     *
     * @return string|null
     */
    public function getPlatform(): ?string
    {
        return $this->platform;
    }
    /**
     * The device's platform: `ios` or `android`. Required with `apns`, which is `ios`, and `fcm`; an `expo` device may leave it out, and is then stored without one.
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
     * The device's push token as your app received it: an FCM registration token, the APNs device token as hex, or an Expo push token. 1 to 1,024 characters without spaces.
     *
     * @return string|null
     */
    public function getToken(): ?string
    {
        return $this->token;
    }
    /**
     * The device's push token as your app received it: an FCM registration token, the APNs device token as hex, or an Expo push token. 1 to 1,024 characters without spaces.
     *
     * @param string|null $token
     *
     * @return self
     */
    public function setToken(?string $token): self
    {
        $this->initialized['token'] = true;
        $this->token = $token;
        return $this;
    }
    /**
     * The bundle id of the app the token belongs to. Required with `apns`, ignored with `expo`.
     *
     * @return string|null
     */
    public function getBundleId(): ?string
    {
        return $this->bundleId;
    }
    /**
     * The bundle id of the app the token belongs to. Required with `apns`, ignored with `expo`.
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
     * The APNs environment the token belongs to: `production`, or `sandbox` for development builds. Required with `apns`, ignored by FCM and Expo.
     *
     * @return string|null
     */
    public function getEnvironment(): ?string
    {
        return $this->environment;
    }
    /**
     * The APNs environment the token belongs to: `production`, or `sandbox` for development builds. Required with `apns`, ignored by FCM and Expo.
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
}