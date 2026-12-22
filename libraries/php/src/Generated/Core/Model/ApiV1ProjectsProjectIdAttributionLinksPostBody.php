<?php

namespace Voidhash\Generated\Core\Model;

class ApiV1ProjectsProjectIdAttributionLinksPostBody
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
     * A name for the link, up to 255 characters.
     *
     * @var string
     */
    protected $name;
    /**
     * The permanent, case-sensitive short code, 1–64 letters, digits, underscores or hyphens. Generated when omitted.
     *
     * @var string|null
     */
    protected $code;
    /**
     * The path in the app beginning with /, up to 1024 characters, or null for its first screen.
     *
     * @var string|null
     */
    protected $deepLinkPath;
    /**
     * HTTPS destination for iOS, up to 2048 characters, or null to use the configured App Store listing.
     *
     * @var string|null
     */
    protected $iosFallbackUrl;
    /**
     * HTTPS destination for Android, up to 2048 characters, or null to use the configured Play listing.
     *
     * @var string|null
     */
    protected $androidFallbackUrl;
    /**
     * HTTPS destination for other platforms or a missing store listing, up to 2048 characters, or null for no fallback.
     *
     * @var string|null
     */
    protected $webFallbackUrl;
    /**
     * Default UTM values, ad_network, ad_campaign_id, ad_adset_id, ad_id and click ids, up to 32 characters for the network, 64 for ad ids and 1000 for other fields. Defaults to empty.
     *
     * @var array<string, string>
     */
    protected $campaign;
    /**
     * Public values returned to the app, up to 32 entries with 64-character keys and 1000-character values. Defaults to empty.
     *
     * @var array<string, string>
     */
    protected $data;
    /**
     * The card messengers and social apps show for a link.
     *
     * @var object
     */
    protected $preview;
    /**
     * A name for the link, up to 255 characters.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * A name for the link, up to 255 characters.
     *
     * @param string $name
     *
     * @return self
     */
    public function setName(string $name): self
    {
        $this->initialized['name'] = true;
        $this->name = $name;
        return $this;
    }
    /**
     * The permanent, case-sensitive short code, 1–64 letters, digits, underscores or hyphens. Generated when omitted.
     *
     * @return string|null
     */
    public function getCode(): ?string
    {
        return $this->code;
    }
    /**
     * The permanent, case-sensitive short code, 1–64 letters, digits, underscores or hyphens. Generated when omitted.
     *
     * @param string|null $code
     *
     * @return self
     */
    public function setCode(?string $code): self
    {
        $this->initialized['code'] = true;
        $this->code = $code;
        return $this;
    }
    /**
     * The path in the app beginning with /, up to 1024 characters, or null for its first screen.
     *
     * @return string|null
     */
    public function getDeepLinkPath(): ?string
    {
        return $this->deepLinkPath;
    }
    /**
     * The path in the app beginning with /, up to 1024 characters, or null for its first screen.
     *
     * @param string|null $deepLinkPath
     *
     * @return self
     */
    public function setDeepLinkPath(?string $deepLinkPath): self
    {
        $this->initialized['deepLinkPath'] = true;
        $this->deepLinkPath = $deepLinkPath;
        return $this;
    }
    /**
     * HTTPS destination for iOS, up to 2048 characters, or null to use the configured App Store listing.
     *
     * @return string|null
     */
    public function getIosFallbackUrl(): ?string
    {
        return $this->iosFallbackUrl;
    }
    /**
     * HTTPS destination for iOS, up to 2048 characters, or null to use the configured App Store listing.
     *
     * @param string|null $iosFallbackUrl
     *
     * @return self
     */
    public function setIosFallbackUrl(?string $iosFallbackUrl): self
    {
        $this->initialized['iosFallbackUrl'] = true;
        $this->iosFallbackUrl = $iosFallbackUrl;
        return $this;
    }
    /**
     * HTTPS destination for Android, up to 2048 characters, or null to use the configured Play listing.
     *
     * @return string|null
     */
    public function getAndroidFallbackUrl(): ?string
    {
        return $this->androidFallbackUrl;
    }
    /**
     * HTTPS destination for Android, up to 2048 characters, or null to use the configured Play listing.
     *
     * @param string|null $androidFallbackUrl
     *
     * @return self
     */
    public function setAndroidFallbackUrl(?string $androidFallbackUrl): self
    {
        $this->initialized['androidFallbackUrl'] = true;
        $this->androidFallbackUrl = $androidFallbackUrl;
        return $this;
    }
    /**
     * HTTPS destination for other platforms or a missing store listing, up to 2048 characters, or null for no fallback.
     *
     * @return string|null
     */
    public function getWebFallbackUrl(): ?string
    {
        return $this->webFallbackUrl;
    }
    /**
     * HTTPS destination for other platforms or a missing store listing, up to 2048 characters, or null for no fallback.
     *
     * @param string|null $webFallbackUrl
     *
     * @return self
     */
    public function setWebFallbackUrl(?string $webFallbackUrl): self
    {
        $this->initialized['webFallbackUrl'] = true;
        $this->webFallbackUrl = $webFallbackUrl;
        return $this;
    }
    /**
     * Default UTM values, ad_network, ad_campaign_id, ad_adset_id, ad_id and click ids, up to 32 characters for the network, 64 for ad ids and 1000 for other fields. Defaults to empty.
     *
     * @return array<string, string>
     */
    public function getCampaign(): iterable
    {
        return $this->campaign;
    }
    /**
     * Default UTM values, ad_network, ad_campaign_id, ad_adset_id, ad_id and click ids, up to 32 characters for the network, 64 for ad ids and 1000 for other fields. Defaults to empty.
     *
     * @param array<string, string> $campaign
     *
     * @return self
     */
    public function setCampaign(iterable $campaign): self
    {
        $this->initialized['campaign'] = true;
        $this->campaign = $campaign;
        return $this;
    }
    /**
     * Public values returned to the app, up to 32 entries with 64-character keys and 1000-character values. Defaults to empty.
     *
     * @return array<string, string>
     */
    public function getData(): iterable
    {
        return $this->data;
    }
    /**
     * Public values returned to the app, up to 32 entries with 64-character keys and 1000-character values. Defaults to empty.
     *
     * @param array<string, string> $data
     *
     * @return self
     */
    public function setData(iterable $data): self
    {
        $this->initialized['data'] = true;
        $this->data = $data;
        return $this;
    }
    /**
     * The card messengers and social apps show for a link.
     *
     * @return object
     */
    public function getPreview()
    {
        return $this->preview;
    }
    /**
     * The card messengers and social apps show for a link.
     *
     * @param object $preview
     *
     * @return self
     */
    public function setPreview($preview): self
    {
        $this->initialized['preview'] = true;
        $this->preview = $preview;
        return $this;
    }
}