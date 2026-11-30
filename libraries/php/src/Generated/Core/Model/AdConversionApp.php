<?php

namespace Voidhash\Generated\Core\Model;

class AdConversionApp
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
     * The app's id on the platform (Meta: the Facebook app id).
     *
     * @var string
     */
    protected $applicationId;
    /**
     * The app's App Store or Google Play page.
     *
     * @var string
     */
    protected $storeUrl;
    /**
     * The app's id on the platform (Meta: the Facebook app id).
     *
     * @return string
     */
    public function getApplicationId(): string
    {
        return $this->applicationId;
    }
    /**
     * The app's id on the platform (Meta: the Facebook app id).
     *
     * @param string $applicationId
     *
     * @return self
     */
    public function setApplicationId(string $applicationId): self
    {
        $this->initialized['applicationId'] = true;
        $this->applicationId = $applicationId;
        return $this;
    }
    /**
     * The app's App Store or Google Play page.
     *
     * @return string
     */
    public function getStoreUrl(): string
    {
        return $this->storeUrl;
    }
    /**
     * The app's App Store or Google Play page.
     *
     * @param string $storeUrl
     *
     * @return self
     */
    public function setStoreUrl(string $storeUrl): self
    {
        $this->initialized['storeUrl'] = true;
        $this->storeUrl = $storeUrl;
        return $this;
    }
}