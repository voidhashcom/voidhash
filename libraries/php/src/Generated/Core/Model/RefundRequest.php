<?php

namespace Voidhash\Generated\Core\Model;

class RefundRequest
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
     * The request's id, `refund_req_...`.
     *
     * @var string
     */
    protected $id;
    /**
     * Who bought it; null until Voidhash has recorded the purchase.
     *
     * @var string|null
     */
    protected $personId;
    /**
     * The person's distinct id, such as your own user id; null while the person is unknown and after their data was erased.
     *
     * @var string|null
     */
    protected $distinctId;
    /**
     * The store that was asked. Only the App Store asks apps about refund requests.
     *
     * @var string
     */
    protected $store;
    /**
     * The store environment of the purchase.
     *
     * @var string
     */
    protected $environment;
    /**
     * The product bought, `prod_...`; null until Voidhash has recorded the purchase.
     *
     * @var string|null
     */
    protected $productId;
    /**
     * The product's name; null when the product is unknown.
     *
     * @var string|null
     */
    protected $productName;
    /**
     * The store's id of the product.
     *
     * @var string|null
     */
    protected $storeProductId;
    /**
     * The store's id of the transaction to refund.
     *
     * @var string
     */
    protected $storeTransactionId;
    /**
     * Why the person wants a refund, as the store names it: `UNINTENDED_PURCHASE`, `FULFILLMENT_ISSUE`, `UNSATISFIED_WITH_PURCHASE`, `LEGAL` or `OTHER`; null when it gave none.
     *
     * @var string|null
     */
    protected $reason;
    /**
     * When the person asked, as an ISO 8601 timestamp.
     *
     * @var string
     */
    protected $requestedAt;
    /**
     * Until when the store takes an answer, as an ISO 8601 timestamp: 12 hours after the request, or 5 minutes in the sandbox.
     *
     * @var string
     */
    protected $answerBy;
    /**
     * The preference the store was sent, `none` when it got the facts without one, `not_answered` when nothing was sent, or `pending` while it is still to be sent.
     *
     * @var string
     */
    protected $answer;
    /**
     * Whether one of your `policy`s or the `person`'s own preference decided the answer; null when neither did.
     *
     * @var string|null
     */
    protected $decidedBy;
    /**
     * The policy that decided; null when none did.
     *
     * @var string|null
     */
    protected $policyId;
    /**
     * When the store accepted the answer, as an ISO 8601 timestamp; null until it did.
     *
     * @var string|null
     */
    protected $answeredAt;
    /**
     * Why nothing was sent, null unless nothing was: answering was off for this environment (`answering_off`), the person refused or never agreed and your terms don't cover it (`consent_denied`, `consent_missing`), no policy matched (`no_policy`), Voidhash couldn't tell whether the purchase was delivered (`delivery_unknown`) or never recorded it (`purchase_unknown`), the person's data was erased (`person_erased`), the store decided first (`decided_by_store`), no attempt got through in time (`deadline_passed`), or the store rejected the answer (`refused_by_store`).
     *
     * @var string|null
     */
    protected $notAnsweredReason;
    /**
     * What the store said when the last attempt to answer failed; null when none did.
     *
     * @var string|null
     */
    protected $lastError;
    /**
     * What the store decided, or `pending` until it says.
     *
     * @var string
     */
    protected $outcome;
    /**
     * When the store decided, as an ISO 8601 timestamp; null until it did.
     *
     * @var string|null
     */
    protected $outcomeAt;
    /**
     * The request's id, `refund_req_...`.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The request's id, `refund_req_...`.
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
     * Who bought it; null until Voidhash has recorded the purchase.
     *
     * @return string|null
     */
    public function getPersonId(): ?string
    {
        return $this->personId;
    }
    /**
     * Who bought it; null until Voidhash has recorded the purchase.
     *
     * @param string|null $personId
     *
     * @return self
     */
    public function setPersonId(?string $personId): self
    {
        $this->initialized['personId'] = true;
        $this->personId = $personId;
        return $this;
    }
    /**
     * The person's distinct id, such as your own user id; null while the person is unknown and after their data was erased.
     *
     * @return string|null
     */
    public function getDistinctId(): ?string
    {
        return $this->distinctId;
    }
    /**
     * The person's distinct id, such as your own user id; null while the person is unknown and after their data was erased.
     *
     * @param string|null $distinctId
     *
     * @return self
     */
    public function setDistinctId(?string $distinctId): self
    {
        $this->initialized['distinctId'] = true;
        $this->distinctId = $distinctId;
        return $this;
    }
    /**
     * The store that was asked. Only the App Store asks apps about refund requests.
     *
     * @return string
     */
    public function getStore(): string
    {
        return $this->store;
    }
    /**
     * The store that was asked. Only the App Store asks apps about refund requests.
     *
     * @param string $store
     *
     * @return self
     */
    public function setStore(string $store): self
    {
        $this->initialized['store'] = true;
        $this->store = $store;
        return $this;
    }
    /**
     * The store environment of the purchase.
     *
     * @return string
     */
    public function getEnvironment(): string
    {
        return $this->environment;
    }
    /**
     * The store environment of the purchase.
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
     * The product bought, `prod_...`; null until Voidhash has recorded the purchase.
     *
     * @return string|null
     */
    public function getProductId(): ?string
    {
        return $this->productId;
    }
    /**
     * The product bought, `prod_...`; null until Voidhash has recorded the purchase.
     *
     * @param string|null $productId
     *
     * @return self
     */
    public function setProductId(?string $productId): self
    {
        $this->initialized['productId'] = true;
        $this->productId = $productId;
        return $this;
    }
    /**
     * The product's name; null when the product is unknown.
     *
     * @return string|null
     */
    public function getProductName(): ?string
    {
        return $this->productName;
    }
    /**
     * The product's name; null when the product is unknown.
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
     * The store's id of the product.
     *
     * @return string|null
     */
    public function getStoreProductId(): ?string
    {
        return $this->storeProductId;
    }
    /**
     * The store's id of the product.
     *
     * @param string|null $storeProductId
     *
     * @return self
     */
    public function setStoreProductId(?string $storeProductId): self
    {
        $this->initialized['storeProductId'] = true;
        $this->storeProductId = $storeProductId;
        return $this;
    }
    /**
     * The store's id of the transaction to refund.
     *
     * @return string
     */
    public function getStoreTransactionId(): string
    {
        return $this->storeTransactionId;
    }
    /**
     * The store's id of the transaction to refund.
     *
     * @param string $storeTransactionId
     *
     * @return self
     */
    public function setStoreTransactionId(string $storeTransactionId): self
    {
        $this->initialized['storeTransactionId'] = true;
        $this->storeTransactionId = $storeTransactionId;
        return $this;
    }
    /**
     * Why the person wants a refund, as the store names it: `UNINTENDED_PURCHASE`, `FULFILLMENT_ISSUE`, `UNSATISFIED_WITH_PURCHASE`, `LEGAL` or `OTHER`; null when it gave none.
     *
     * @return string|null
     */
    public function getReason(): ?string
    {
        return $this->reason;
    }
    /**
     * Why the person wants a refund, as the store names it: `UNINTENDED_PURCHASE`, `FULFILLMENT_ISSUE`, `UNSATISFIED_WITH_PURCHASE`, `LEGAL` or `OTHER`; null when it gave none.
     *
     * @param string|null $reason
     *
     * @return self
     */
    public function setReason(?string $reason): self
    {
        $this->initialized['reason'] = true;
        $this->reason = $reason;
        return $this;
    }
    /**
     * When the person asked, as an ISO 8601 timestamp.
     *
     * @return string
     */
    public function getRequestedAt(): string
    {
        return $this->requestedAt;
    }
    /**
     * When the person asked, as an ISO 8601 timestamp.
     *
     * @param string $requestedAt
     *
     * @return self
     */
    public function setRequestedAt(string $requestedAt): self
    {
        $this->initialized['requestedAt'] = true;
        $this->requestedAt = $requestedAt;
        return $this;
    }
    /**
     * Until when the store takes an answer, as an ISO 8601 timestamp: 12 hours after the request, or 5 minutes in the sandbox.
     *
     * @return string
     */
    public function getAnswerBy(): string
    {
        return $this->answerBy;
    }
    /**
     * Until when the store takes an answer, as an ISO 8601 timestamp: 12 hours after the request, or 5 minutes in the sandbox.
     *
     * @param string $answerBy
     *
     * @return self
     */
    public function setAnswerBy(string $answerBy): self
    {
        $this->initialized['answerBy'] = true;
        $this->answerBy = $answerBy;
        return $this;
    }
    /**
     * The preference the store was sent, `none` when it got the facts without one, `not_answered` when nothing was sent, or `pending` while it is still to be sent.
     *
     * @return string
     */
    public function getAnswer(): string
    {
        return $this->answer;
    }
    /**
     * The preference the store was sent, `none` when it got the facts without one, `not_answered` when nothing was sent, or `pending` while it is still to be sent.
     *
     * @param string $answer
     *
     * @return self
     */
    public function setAnswer(string $answer): self
    {
        $this->initialized['answer'] = true;
        $this->answer = $answer;
        return $this;
    }
    /**
     * Whether one of your `policy`s or the `person`'s own preference decided the answer; null when neither did.
     *
     * @return string|null
     */
    public function getDecidedBy(): ?string
    {
        return $this->decidedBy;
    }
    /**
     * Whether one of your `policy`s or the `person`'s own preference decided the answer; null when neither did.
     *
     * @param string|null $decidedBy
     *
     * @return self
     */
    public function setDecidedBy(?string $decidedBy): self
    {
        $this->initialized['decidedBy'] = true;
        $this->decidedBy = $decidedBy;
        return $this;
    }
    /**
     * The policy that decided; null when none did.
     *
     * @return string|null
     */
    public function getPolicyId(): ?string
    {
        return $this->policyId;
    }
    /**
     * The policy that decided; null when none did.
     *
     * @param string|null $policyId
     *
     * @return self
     */
    public function setPolicyId(?string $policyId): self
    {
        $this->initialized['policyId'] = true;
        $this->policyId = $policyId;
        return $this;
    }
    /**
     * When the store accepted the answer, as an ISO 8601 timestamp; null until it did.
     *
     * @return string|null
     */
    public function getAnsweredAt(): ?string
    {
        return $this->answeredAt;
    }
    /**
     * When the store accepted the answer, as an ISO 8601 timestamp; null until it did.
     *
     * @param string|null $answeredAt
     *
     * @return self
     */
    public function setAnsweredAt(?string $answeredAt): self
    {
        $this->initialized['answeredAt'] = true;
        $this->answeredAt = $answeredAt;
        return $this;
    }
    /**
     * Why nothing was sent, null unless nothing was: answering was off for this environment (`answering_off`), the person refused or never agreed and your terms don't cover it (`consent_denied`, `consent_missing`), no policy matched (`no_policy`), Voidhash couldn't tell whether the purchase was delivered (`delivery_unknown`) or never recorded it (`purchase_unknown`), the person's data was erased (`person_erased`), the store decided first (`decided_by_store`), no attempt got through in time (`deadline_passed`), or the store rejected the answer (`refused_by_store`).
     *
     * @return string|null
     */
    public function getNotAnsweredReason(): ?string
    {
        return $this->notAnsweredReason;
    }
    /**
     * Why nothing was sent, null unless nothing was: answering was off for this environment (`answering_off`), the person refused or never agreed and your terms don't cover it (`consent_denied`, `consent_missing`), no policy matched (`no_policy`), Voidhash couldn't tell whether the purchase was delivered (`delivery_unknown`) or never recorded it (`purchase_unknown`), the person's data was erased (`person_erased`), the store decided first (`decided_by_store`), no attempt got through in time (`deadline_passed`), or the store rejected the answer (`refused_by_store`).
     *
     * @param string|null $notAnsweredReason
     *
     * @return self
     */
    public function setNotAnsweredReason(?string $notAnsweredReason): self
    {
        $this->initialized['notAnsweredReason'] = true;
        $this->notAnsweredReason = $notAnsweredReason;
        return $this;
    }
    /**
     * What the store said when the last attempt to answer failed; null when none did.
     *
     * @return string|null
     */
    public function getLastError(): ?string
    {
        return $this->lastError;
    }
    /**
     * What the store said when the last attempt to answer failed; null when none did.
     *
     * @param string|null $lastError
     *
     * @return self
     */
    public function setLastError(?string $lastError): self
    {
        $this->initialized['lastError'] = true;
        $this->lastError = $lastError;
        return $this;
    }
    /**
     * What the store decided, or `pending` until it says.
     *
     * @return string
     */
    public function getOutcome(): string
    {
        return $this->outcome;
    }
    /**
     * What the store decided, or `pending` until it says.
     *
     * @param string $outcome
     *
     * @return self
     */
    public function setOutcome(string $outcome): self
    {
        $this->initialized['outcome'] = true;
        $this->outcome = $outcome;
        return $this;
    }
    /**
     * When the store decided, as an ISO 8601 timestamp; null until it did.
     *
     * @return string|null
     */
    public function getOutcomeAt(): ?string
    {
        return $this->outcomeAt;
    }
    /**
     * When the store decided, as an ISO 8601 timestamp; null until it did.
     *
     * @param string|null $outcomeAt
     *
     * @return self
     */
    public function setOutcomeAt(?string $outcomeAt): self
    {
        $this->initialized['outcomeAt'] = true;
        $this->outcomeAt = $outcomeAt;
        return $this;
    }
}