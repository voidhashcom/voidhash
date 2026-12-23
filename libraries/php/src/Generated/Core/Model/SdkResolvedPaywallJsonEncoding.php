<?php

namespace Voidhash\Generated\Core\Model;

class SdkResolvedPaywallJsonEncoding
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
     * The location the paywall is shown at.
     *
     * @var SdkResolvedPaywallJsonEncodingLocation
     */
    protected $location;
    /**
     * What the location shows the person now.
     *
     * @var SdkResolvedPaywallShowingJsonEncoding
     */
    protected $showing;
    /**
     * Signed flow delivery v2. Verify the release against the exact requirements string, which says what an app needs to show the flow. Verify the assignment for this installation, audience, identity generation, nonce and location until expiresAt (Unix milliseconds).
     *
     * @var SdkResolvedPaywallJsonEncodingProof|null
     */
    protected $proof;
    /**
     * SHA-256 hashes of withdrawn flow packages in hex, newest withdrawal first. Never show these packages, including from cache. The complete list contains up to 200 distinct hashes, up to 100 from the location's own flow and 100 from the flow served. It excludes the served package and is omitted when empty.
     *
     * @var list<string>|null
     */
    protected $withdrawnPackages;
    /**
     * The location the paywall is shown at.
     *
     * @return SdkResolvedPaywallJsonEncodingLocation
     */
    public function getLocation(): SdkResolvedPaywallJsonEncodingLocation
    {
        return $this->location;
    }
    /**
     * The location the paywall is shown at.
     *
     * @param SdkResolvedPaywallJsonEncodingLocation $location
     *
     * @return self
     */
    public function setLocation(SdkResolvedPaywallJsonEncodingLocation $location): self
    {
        $this->initialized['location'] = true;
        $this->location = $location;
        return $this;
    }
    /**
     * What the location shows the person now.
     *
     * @return SdkResolvedPaywallShowingJsonEncoding
     */
    public function getShowing(): SdkResolvedPaywallShowingJsonEncoding
    {
        return $this->showing;
    }
    /**
     * What the location shows the person now.
     *
     * @param SdkResolvedPaywallShowingJsonEncoding $showing
     *
     * @return self
     */
    public function setShowing(SdkResolvedPaywallShowingJsonEncoding $showing): self
    {
        $this->initialized['showing'] = true;
        $this->showing = $showing;
        return $this;
    }
    /**
     * Signed flow delivery v2. Verify the release against the exact requirements string, which says what an app needs to show the flow. Verify the assignment for this installation, audience, identity generation, nonce and location until expiresAt (Unix milliseconds).
     *
     * @return SdkResolvedPaywallJsonEncodingProof|null
     */
    public function getProof(): ?SdkResolvedPaywallJsonEncodingProof
    {
        return $this->proof;
    }
    /**
     * Signed flow delivery v2. Verify the release against the exact requirements string, which says what an app needs to show the flow. Verify the assignment for this installation, audience, identity generation, nonce and location until expiresAt (Unix milliseconds).
     *
     * @param SdkResolvedPaywallJsonEncodingProof|null $proof
     *
     * @return self
     */
    public function setProof(?SdkResolvedPaywallJsonEncodingProof $proof): self
    {
        $this->initialized['proof'] = true;
        $this->proof = $proof;
        return $this;
    }
    /**
     * SHA-256 hashes of withdrawn flow packages in hex, newest withdrawal first. Never show these packages, including from cache. The complete list contains up to 200 distinct hashes, up to 100 from the location's own flow and 100 from the flow served. It excludes the served package and is omitted when empty.
     *
     * @return list<string>|null
     */
    public function getWithdrawnPackages(): ?array
    {
        return $this->withdrawnPackages;
    }
    /**
     * SHA-256 hashes of withdrawn flow packages in hex, newest withdrawal first. Never show these packages, including from cache. The complete list contains up to 200 distinct hashes, up to 100 from the location's own flow and 100 from the flow served. It excludes the served package and is omitted when empty.
     *
     * @param list<string>|null $withdrawnPackages
     *
     * @return self
     */
    public function setWithdrawnPackages(?array $withdrawnPackages): self
    {
        $this->initialized['withdrawnPackages'] = true;
        $this->withdrawnPackages = $withdrawnPackages;
        return $this;
    }
}