<?php

namespace Voidhash\Generated\Core\Model;

class AttributionLink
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
     * The link's id, beginning with alink_.
     *
     * @var string
     */
    protected $id;
    /**
     * The project that owns the link.
     *
     * @var string
     */
    protected $projectId;
    /**
     * A name for the link, up to 255 characters.
     *
     * @var string
     */
    protected $name;
    /**
     * The permanent, case-sensitive short code, 1–64 letters, digits, underscores or hyphens. Generated when omitted.
     *
     * @var string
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
     * Shareable URL on the project's oldest active tracking domain, or the shared API host.
     *
     * @var string
     */
    protected $url;
    /**
     * Number of counted redirects in the last 90 days, excluding previews and erased clicks.
     *
     * @var int
     */
    protected $clickCount;
    /**
     * ISO 8601 time the link stopped serving, or null while active.
     *
     * @var string|null
     */
    protected $archivedAt;
    /**
     * ISO 8601 creation time.
     *
     * @var string
     */
    protected $createdAt;
    /**
     * The link's id, beginning with alink_.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The link's id, beginning with alink_.
     *
     * @param string $id
     *
     * @return self
     */
    public function setId(string $id): self
    {
        $this->initialized['id'] = true;
        $this->id = $id;
        return $this;
    }
    /**
     * The project that owns the link.
     *
     * @return string
     */
    public function getProjectId(): string
    {
        return $this->projectId;
    }
    /**
     * The project that owns the link.
     *
     * @param string $projectId
     *
     * @return self
     */
    public function setProjectId(string $projectId): self
    {
        $this->initialized['projectId'] = true;
        $this->projectId = $projectId;
        return $this;
    }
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
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * The permanent, case-sensitive short code, 1–64 letters, digits, underscores or hyphens. Generated when omitted.
     *
     * @param string $code
     *
     * @return self
     */
    public function setCode(string $code): self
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
     * Shareable URL on the project's oldest active tracking domain, or the shared API host.
     *
     * @return string
     */
    public function getUrl(): string
    {
        return $this->url;
    }
    /**
     * Shareable URL on the project's oldest active tracking domain, or the shared API host.
     *
     * @param string $url
     *
     * @return self
     */
    public function setUrl(string $url): self
    {
        $this->initialized['url'] = true;
        $this->url = $url;
        return $this;
    }
    /**
     * Number of counted redirects in the last 90 days, excluding previews and erased clicks.
     *
     * @return int
     */
    public function getClickCount(): int
    {
        return $this->clickCount;
    }
    /**
     * Number of counted redirects in the last 90 days, excluding previews and erased clicks.
     *
     * @param int $clickCount
     *
     * @return self
     */
    public function setClickCount(int $clickCount): self
    {
        $this->initialized['clickCount'] = true;
        $this->clickCount = $clickCount;
        return $this;
    }
    /**
     * ISO 8601 time the link stopped serving, or null while active.
     *
     * @return string|null
     */
    public function getArchivedAt(): ?string
    {
        return $this->archivedAt;
    }
    /**
     * ISO 8601 time the link stopped serving, or null while active.
     *
     * @param string|null $archivedAt
     *
     * @return self
     */
    public function setArchivedAt(?string $archivedAt): self
    {
        $this->initialized['archivedAt'] = true;
        $this->archivedAt = $archivedAt;
        return $this;
    }
    /**
     * ISO 8601 creation time.
     *
     * @return string
     */
    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }
    /**
     * ISO 8601 creation time.
     *
     * @param string $createdAt
     *
     * @return self
     */
    public function setCreatedAt(string $createdAt): self
    {
        $this->initialized['createdAt'] = true;
        $this->createdAt = $createdAt;
        return $this;
    }
}