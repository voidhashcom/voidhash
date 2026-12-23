<?php

namespace Voidhash\Generated\Core\Model;

class SdkResolvedPaywallShowingJsonEncodingPaywallReleaseFlowPackage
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
     * The package's format version.
     *
     * @var mixed
     */
    protected $abiVersion;
    /**
     * Always `paywall`. Flows have no type; SDKs only check that it is there.
     *
     * @var string
     */
    protected $kind;
    /**
     * The store product ids the package can offer, for prefetching their prices.
     *
     * @var list<string>
     */
    protected $productIds;
    /**
     * Whether a successful purchase or restore closes the flow when the message from the flow does not say (`endsFlow`).
     *
     * @var bool
     */
    protected $shouldEndFlowOnPurchase;
    /**
     * The screens an end user has no way out of except by buying, by the index the flow reports a screen by: show a close button of your own on them. Empty when every screen has another way out, or when the flow is set to not be closable. Absent for releases built before it was recorded; read that as empty.
     *
     * @var list<int>|null
     */
    protected $screensWithoutExit;
    /**
     * The SHA-256 hash of the package's bytes, as hex; verify the download against it.
     *
     * @var string
     */
    protected $sha256;
    /**
     * Where to download the package; its content never changes, so cache it by `sha256`.
     *
     * @var string
     */
    protected $url;
    /**
     * The flow runtime module the release needs, for SDKs that run the flow runtime as a downloaded module; null when none is offered for it. Other SDKs ignore it.
     *
     * @var SdkResolvedPaywallShowingJsonEncodingPaywallReleaseFlowPackageRuntime|null
     */
    protected $runtime;
    /**
     * The package's format version.
     *
     * @return mixed
     */
    public function getAbiVersion()
    {
        return $this->abiVersion;
    }
    /**
     * The package's format version.
     *
     * @param mixed $abiVersion
     *
     * @return self
     */
    public function setAbiVersion($abiVersion): self
    {
        $this->initialized['abiVersion'] = true;
        $this->abiVersion = $abiVersion;
        return $this;
    }
    /**
     * Always `paywall`. Flows have no type; SDKs only check that it is there.
     *
     * @return string
     */
    public function getKind(): string
    {
        return $this->kind;
    }
    /**
     * Always `paywall`. Flows have no type; SDKs only check that it is there.
     *
     * @param string $kind
     *
     * @return self
     */
    public function setKind(string $kind): self
    {
        $this->initialized['kind'] = true;
        $this->kind = $kind;
        return $this;
    }
    /**
     * The store product ids the package can offer, for prefetching their prices.
     *
     * @return list<string>
     */
    public function getProductIds(): array
    {
        return $this->productIds;
    }
    /**
     * The store product ids the package can offer, for prefetching their prices.
     *
     * @param list<string> $productIds
     *
     * @return self
     */
    public function setProductIds(array $productIds): self
    {
        $this->initialized['productIds'] = true;
        $this->productIds = $productIds;
        return $this;
    }
    /**
     * Whether a successful purchase or restore closes the flow when the message from the flow does not say (`endsFlow`).
     *
     * @return bool
     */
    public function getShouldEndFlowOnPurchase(): bool
    {
        return $this->shouldEndFlowOnPurchase;
    }
    /**
     * Whether a successful purchase or restore closes the flow when the message from the flow does not say (`endsFlow`).
     *
     * @param bool $shouldEndFlowOnPurchase
     *
     * @return self
     */
    public function setShouldEndFlowOnPurchase(bool $shouldEndFlowOnPurchase): self
    {
        $this->initialized['shouldEndFlowOnPurchase'] = true;
        $this->shouldEndFlowOnPurchase = $shouldEndFlowOnPurchase;
        return $this;
    }
    /**
     * The screens an end user has no way out of except by buying, by the index the flow reports a screen by: show a close button of your own on them. Empty when every screen has another way out, or when the flow is set to not be closable. Absent for releases built before it was recorded; read that as empty.
     *
     * @return list<int>|null
     */
    public function getScreensWithoutExit(): ?array
    {
        return $this->screensWithoutExit;
    }
    /**
     * The screens an end user has no way out of except by buying, by the index the flow reports a screen by: show a close button of your own on them. Empty when every screen has another way out, or when the flow is set to not be closable. Absent for releases built before it was recorded; read that as empty.
     *
     * @param list<int>|null $screensWithoutExit
     *
     * @return self
     */
    public function setScreensWithoutExit(?array $screensWithoutExit): self
    {
        $this->initialized['screensWithoutExit'] = true;
        $this->screensWithoutExit = $screensWithoutExit;
        return $this;
    }
    /**
     * The SHA-256 hash of the package's bytes, as hex; verify the download against it.
     *
     * @return string
     */
    public function getSha256(): string
    {
        return $this->sha256;
    }
    /**
     * The SHA-256 hash of the package's bytes, as hex; verify the download against it.
     *
     * @param string $sha256
     *
     * @return self
     */
    public function setSha256(string $sha256): self
    {
        $this->initialized['sha256'] = true;
        $this->sha256 = $sha256;
        return $this;
    }
    /**
     * Where to download the package; its content never changes, so cache it by `sha256`.
     *
     * @return string
     */
    public function getUrl(): string
    {
        return $this->url;
    }
    /**
     * Where to download the package; its content never changes, so cache it by `sha256`.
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
     * The flow runtime module the release needs, for SDKs that run the flow runtime as a downloaded module; null when none is offered for it. Other SDKs ignore it.
     *
     * @return SdkResolvedPaywallShowingJsonEncodingPaywallReleaseFlowPackageRuntime|null
     */
    public function getRuntime(): ?SdkResolvedPaywallShowingJsonEncodingPaywallReleaseFlowPackageRuntime
    {
        return $this->runtime;
    }
    /**
     * The flow runtime module the release needs, for SDKs that run the flow runtime as a downloaded module; null when none is offered for it. Other SDKs ignore it.
     *
     * @param SdkResolvedPaywallShowingJsonEncodingPaywallReleaseFlowPackageRuntime|null $runtime
     *
     * @return self
     */
    public function setRuntime(?SdkResolvedPaywallShowingJsonEncodingPaywallReleaseFlowPackageRuntime $runtime): self
    {
        $this->initialized['runtime'] = true;
        $this->runtime = $runtime;
        return $this;
    }
}