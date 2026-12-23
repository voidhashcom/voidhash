<?php

namespace Voidhash\Generated\Core\Model;

class CreateRedemptionBodyJsonEncoding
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
     * The paid Checkout Session of your own Stripe account, `cs_live_...` or `cs_test_...`.
     *
     * @var string
     */
    protected $stripeCheckoutSessionId;
    /**
     * The buyer's email address. Voidhash sends no email: it is what webhooks hand back to your server, so it can send a new link when one expired. The app only ever sees a masked form.
     *
     * @var string|null
     */
    protected $email;
    /**
     * A JSON object to hand to the app that redeems the link, such as the answers of a web quiz. At most 8 KB. Whoever redeems the link can read it.
     *
     * @var array<string, mixed>|null
     */
    protected $answers;
    /**
     * Makes a link for a session that was already redeemed, which moves the purchase once more. Only for a buyer you have verified, such as one who lost their phone.
     *
     * @var bool|null
     */
    protected $isReissue;
    /**
     * The paid Checkout Session of your own Stripe account, `cs_live_...` or `cs_test_...`.
     *
     * @return string
     */
    public function getStripeCheckoutSessionId(): string
    {
        return $this->stripeCheckoutSessionId;
    }
    /**
     * The paid Checkout Session of your own Stripe account, `cs_live_...` or `cs_test_...`.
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
     * The buyer's email address. Voidhash sends no email: it is what webhooks hand back to your server, so it can send a new link when one expired. The app only ever sees a masked form.
     *
     * @return string|null
     */
    public function getEmail(): ?string
    {
        return $this->email;
    }
    /**
     * The buyer's email address. Voidhash sends no email: it is what webhooks hand back to your server, so it can send a new link when one expired. The app only ever sees a masked form.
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
     * A JSON object to hand to the app that redeems the link, such as the answers of a web quiz. At most 8 KB. Whoever redeems the link can read it.
     *
     * @return array<string, mixed>|null
     */
    public function getAnswers(): ?iterable
    {
        return $this->answers;
    }
    /**
     * A JSON object to hand to the app that redeems the link, such as the answers of a web quiz. At most 8 KB. Whoever redeems the link can read it.
     *
     * @param array<string, mixed>|null $answers
     *
     * @return self
     */
    public function setAnswers(?iterable $answers): self
    {
        $this->initialized['answers'] = true;
        $this->answers = $answers;
        return $this;
    }
    /**
     * Makes a link for a session that was already redeemed, which moves the purchase once more. Only for a buyer you have verified, such as one who lost their phone.
     *
     * @return bool|null
     */
    public function getIsReissue(): ?bool
    {
        return $this->isReissue;
    }
    /**
     * Makes a link for a session that was already redeemed, which moves the purchase once more. Only for a buyer you have verified, such as one who lost their phone.
     *
     * @param bool|null $isReissue
     *
     * @return self
     */
    public function setIsReissue(?bool $isReissue): self
    {
        $this->initialized['isReissue'] = true;
        $this->isReissue = $isReissue;
        return $this;
    }
}