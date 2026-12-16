<?php

namespace Voidhash\Generated\Core\Model;

class SdkLinkResult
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
     * The active link or null when unavailable.
     *
     * @var SdkLinkResultLink|null
     */
    protected $link;
    /**
     * The active link or null when unavailable.
     *
     * @return SdkLinkResultLink|null
     */
    public function getLink(): ?SdkLinkResultLink
    {
        return $this->link;
    }
    /**
     * The active link or null when unavailable.
     *
     * @param SdkLinkResultLink|null $link
     *
     * @return self
     */
    public function setLink(?SdkLinkResultLink $link): self
    {
        $this->initialized['link'] = true;
        $this->link = $link;
        return $this;
    }
}