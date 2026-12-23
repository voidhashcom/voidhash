<?php

namespace Voidhash\Generated\Core\Model;

class RedemptionLink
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
     * The redemption's id, `redemption_...`.
     *
     * @var string
     */
    protected $id;
    /**
     * The one-time link. Show it as a button or a QR code, or send it to the buyer. It isn't stored, so it can't be read again.
     *
     * @var string
     */
    protected $redeemUrl;
    /**
     * When the link stops working, an hour after it was made.
     *
     * @var string
     */
    protected $expiresAt;
    /**
     * The redemption's id, `redemption_...`.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The redemption's id, `redemption_...`.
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
     * The one-time link. Show it as a button or a QR code, or send it to the buyer. It isn't stored, so it can't be read again.
     *
     * @return string
     */
    public function getRedeemUrl(): string
    {
        return $this->redeemUrl;
    }
    /**
     * The one-time link. Show it as a button or a QR code, or send it to the buyer. It isn't stored, so it can't be read again.
     *
     * @param string $redeemUrl
     *
     * @return self
     */
    public function setRedeemUrl(string $redeemUrl): self
    {
        $this->initialized['redeemUrl'] = true;
        $this->redeemUrl = $redeemUrl;
        return $this;
    }
    /**
     * When the link stops working, an hour after it was made.
     *
     * @return string
     */
    public function getExpiresAt(): string
    {
        return $this->expiresAt;
    }
    /**
     * When the link stops working, an hour after it was made.
     *
     * @param string $expiresAt
     *
     * @return self
     */
    public function setExpiresAt(string $expiresAt): self
    {
        $this->initialized['expiresAt'] = true;
        $this->expiresAt = $expiresAt;
        return $this;
    }
}