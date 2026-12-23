<?php

namespace Voidhash\Generated\Core\Model;

class Redemption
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
     * Whether someone redeemed it in the app, or nobody has yet (`waiting`).
     *
     * @var string
     */
    protected $status;
    /**
     * `production` for a purchase in Stripe's live mode, `test` for one in its test mode.
     *
     * @var string
     */
    protected $environment;
    /**
     * The Stripe Checkout Session that was paid, `cs_...`.
     *
     * @var string
     */
    protected $stripeCheckoutSessionId;
    /**
     * The product bought, `prod_...`; the first one of a payment for several.
     *
     * @var string
     */
    protected $productId;
    /**
     * The product's name; null when the product is gone.
     *
     * @var string|null
     */
    protected $productName;
    /**
     * Who had the purchase when the last link was made, `person_...`.
     *
     * @var string
     */
    protected $buyerPersonId;
    /**
     * The buyer's distinct id; null once their data was erased.
     *
     * @var string|null
     */
    protected $buyerDistinctId;
    /**
     * Who redeemed it in the app, `person_...`; null until someone does.
     *
     * @var string|null
     */
    protected $redeemedByPersonId;
    /**
     * The distinct id of the person who redeemed it; null until someone does and once their data was erased.
     *
     * @var string|null
     */
    protected $redeemedByDistinctId;
    /**
     * The address given when the link was made; null without one, and from 30 days after the redemption.
     *
     * @var string|null
     */
    protected $email;
    /**
     * When the first link was made, as an ISO 8601 timestamp.
     *
     * @var string
     */
    protected $createdAt;
    /**
     * When the newest link stops working, as an ISO 8601 timestamp; null once links are forgotten, 30 days after they expire.
     *
     * @var string|null
     */
    protected $linkExpiresAt;
    /**
     * When it was redeemed, as an ISO 8601 timestamp; null until someone does.
     *
     * @var string|null
     */
    protected $redeemedAt;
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
     * Whether someone redeemed it in the app, or nobody has yet (`waiting`).
     *
     * @return string
     */
    public function getStatus(): string
    {
        return $this->status;
    }
    /**
     * Whether someone redeemed it in the app, or nobody has yet (`waiting`).
     *
     * @param string $status
     *
     * @return self
     */
    public function setStatus(string $status): self
    {
        $this->initialized['status'] = true;
        $this->status = $status;
        return $this;
    }
    /**
     * `production` for a purchase in Stripe's live mode, `test` for one in its test mode.
     *
     * @return string
     */
    public function getEnvironment(): string
    {
        return $this->environment;
    }
    /**
     * `production` for a purchase in Stripe's live mode, `test` for one in its test mode.
     *
     * @param string $environment
     *
     * @return self
     */
    public function setEnvironment(string $environment): self
    {
        $this->initialized['environment'] = true;
        $this->environment = $environment;
        return $this;
    }
    /**
     * The Stripe Checkout Session that was paid, `cs_...`.
     *
     * @return string
     */
    public function getStripeCheckoutSessionId(): string
    {
        return $this->stripeCheckoutSessionId;
    }
    /**
     * The Stripe Checkout Session that was paid, `cs_...`.
     *
     * @param string $stripeCheckoutSessionId
     *
     * @return self
     */
    public function setStripeCheckoutSessionId(string $stripeCheckoutSessionId): self
    {
        $this->initialized['stripeCheckoutSessionId'] = true;
        $this->stripeCheckoutSessionId = $stripeCheckoutSessionId;
        return $this;
    }
    /**
     * The product bought, `prod_...`; the first one of a payment for several.
     *
     * @return string
     */
    public function getProductId(): string
    {
        return $this->productId;
    }
    /**
     * The product bought, `prod_...`; the first one of a payment for several.
     *
     * @param string $productId
     *
     * @return self
     */
    public function setProductId(string $productId): self
    {
        $this->initialized['productId'] = true;
        $this->productId = $productId;
        return $this;
    }
    /**
     * The product's name; null when the product is gone.
     *
     * @return string|null
     */
    public function getProductName(): ?string
    {
        return $this->productName;
    }
    /**
     * The product's name; null when the product is gone.
     *
     * @param string|null $productName
     *
     * @return self
     */
    public function setProductName(?string $productName): self
    {
        $this->initialized['productName'] = true;
        $this->productName = $productName;
        return $this;
    }
    /**
     * Who had the purchase when the last link was made, `person_...`.
     *
     * @return string
     */
    public function getBuyerPersonId(): string
    {
        return $this->buyerPersonId;
    }
    /**
     * Who had the purchase when the last link was made, `person_...`.
     *
     * @param string $buyerPersonId
     *
     * @return self
     */
    public function setBuyerPersonId(string $buyerPersonId): self
    {
        $this->initialized['buyerPersonId'] = true;
        $this->buyerPersonId = $buyerPersonId;
        return $this;
    }
    /**
     * The buyer's distinct id; null once their data was erased.
     *
     * @return string|null
     */
    public function getBuyerDistinctId(): ?string
    {
        return $this->buyerDistinctId;
    }
    /**
     * The buyer's distinct id; null once their data was erased.
     *
     * @param string|null $buyerDistinctId
     *
     * @return self
     */
    public function setBuyerDistinctId(?string $buyerDistinctId): self
    {
        $this->initialized['buyerDistinctId'] = true;
        $this->buyerDistinctId = $buyerDistinctId;
        return $this;
    }
    /**
     * Who redeemed it in the app, `person_...`; null until someone does.
     *
     * @return string|null
     */
    public function getRedeemedByPersonId(): ?string
    {
        return $this->redeemedByPersonId;
    }
    /**
     * Who redeemed it in the app, `person_...`; null until someone does.
     *
     * @param string|null $redeemedByPersonId
     *
     * @return self
     */
    public function setRedeemedByPersonId(?string $redeemedByPersonId): self
    {
        $this->initialized['redeemedByPersonId'] = true;
        $this->redeemedByPersonId = $redeemedByPersonId;
        return $this;
    }
    /**
     * The distinct id of the person who redeemed it; null until someone does and once their data was erased.
     *
     * @return string|null
     */
    public function getRedeemedByDistinctId(): ?string
    {
        return $this->redeemedByDistinctId;
    }
    /**
     * The distinct id of the person who redeemed it; null until someone does and once their data was erased.
     *
     * @param string|null $redeemedByDistinctId
     *
     * @return self
     */
    public function setRedeemedByDistinctId(?string $redeemedByDistinctId): self
    {
        $this->initialized['redeemedByDistinctId'] = true;
        $this->redeemedByDistinctId = $redeemedByDistinctId;
        return $this;
    }
    /**
     * The address given when the link was made; null without one, and from 30 days after the redemption.
     *
     * @return string|null
     */
    public function getEmail(): ?string
    {
        return $this->email;
    }
    /**
     * The address given when the link was made; null without one, and from 30 days after the redemption.
     *
     * @param string|null $email
     *
     * @return self
     */
    public function setEmail(?string $email): self
    {
        $this->initialized['email'] = true;
        $this->email = $email;
        return $this;
    }
    /**
     * When the first link was made, as an ISO 8601 timestamp.
     *
     * @return string
     */
    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }
    /**
     * When the first link was made, as an ISO 8601 timestamp.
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
    /**
     * When the newest link stops working, as an ISO 8601 timestamp; null once links are forgotten, 30 days after they expire.
     *
     * @return string|null
     */
    public function getLinkExpiresAt(): ?string
    {
        return $this->linkExpiresAt;
    }
    /**
     * When the newest link stops working, as an ISO 8601 timestamp; null once links are forgotten, 30 days after they expire.
     *
     * @param string|null $linkExpiresAt
     *
     * @return self
     */
    public function setLinkExpiresAt(?string $linkExpiresAt): self
    {
        $this->initialized['linkExpiresAt'] = true;
        $this->linkExpiresAt = $linkExpiresAt;
        return $this;
    }
    /**
     * When it was redeemed, as an ISO 8601 timestamp; null until someone does.
     *
     * @return string|null
     */
    public function getRedeemedAt(): ?string
    {
        return $this->redeemedAt;
    }
    /**
     * When it was redeemed, as an ISO 8601 timestamp; null until someone does.
     *
     * @param string|null $redeemedAt
     *
     * @return self
     */
    public function setRedeemedAt(?string $redeemedAt): self
    {
        $this->initialized['redeemedAt'] = true;
        $this->redeemedAt = $redeemedAt;
        return $this;
    }
}