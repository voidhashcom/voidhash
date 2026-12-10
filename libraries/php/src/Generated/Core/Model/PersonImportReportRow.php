<?php

namespace Voidhash\Generated\Core\Model;

class PersonImportReportRow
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
     * The line of the file.
     *
     * @var int
     */
    protected $rowNumber;
    /**
     * The row's distinct id, trimmed.
     *
     * @var string
     */
    protected $distinctId;
    /**
     * `pending` until the row is applied; then `created`, `updated` or `unchanged` for what it did to its person, or `failed`.
     *
     * @var string
     */
    protected $outcome;
    /**
     * Why it failed, or the warning it carries, as a stable code; null otherwise. A row fails with `distinct_id_required`, `distinct_id_too_long`, `distinct_id_anonymous`, `email_invalid`, `name_too_long`, `signed_up_at_invalid`, `trait_name_invalid`, `trait_name_reserved`, `trait_value_invalid`, `too_many_traits`, `device_invalid`, `device_token_invalid`, `device_apns_fields_required`, `stripe_customer_id_invalid`, `invalid_characters` (the row holds a NUL character, so it was not kept) or `apply_failed`. A row that applied without its device or its Stripe customer carries `device_owned_by_another_person`, `device_no_longer_valid`, `push_not_enabled` or `stripe_customer_bound_elsewhere`.
     *
     * @var string|null
     */
    protected $reason;
    /**
     * The reason in words, every warning the row carries when it has several; it never quotes the row's email, trait values or push token.
     *
     * @var string|null
     */
    protected $message;
    /**
     * The line of the file.
     *
     * @return int
     */
    public function getRowNumber(): int
    {
        return $this->rowNumber;
    }
    /**
     * The line of the file.
     *
     * @param int $rowNumber
     *
     * @return self
     */
    public function setRowNumber(int $rowNumber): self
    {
        $this->initialized['rowNumber'] = true;
        $this->rowNumber = $rowNumber;
        return $this;
    }
    /**
     * The row's distinct id, trimmed.
     *
     * @return string
     */
    public function getDistinctId(): string
    {
        return $this->distinctId;
    }
    /**
     * The row's distinct id, trimmed.
     *
     * @param string $distinctId
     *
     * @return self
     */
    public function setDistinctId(string $distinctId): self
    {
        $this->initialized['distinctId'] = true;
        $this->distinctId = $distinctId;
        return $this;
    }
    /**
     * `pending` until the row is applied; then `created`, `updated` or `unchanged` for what it did to its person, or `failed`.
     *
     * @return string
     */
    public function getOutcome(): string
    {
        return $this->outcome;
    }
    /**
     * `pending` until the row is applied; then `created`, `updated` or `unchanged` for what it did to its person, or `failed`.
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
     * Why it failed, or the warning it carries, as a stable code; null otherwise. A row fails with `distinct_id_required`, `distinct_id_too_long`, `distinct_id_anonymous`, `email_invalid`, `name_too_long`, `signed_up_at_invalid`, `trait_name_invalid`, `trait_name_reserved`, `trait_value_invalid`, `too_many_traits`, `device_invalid`, `device_token_invalid`, `device_apns_fields_required`, `stripe_customer_id_invalid`, `invalid_characters` (the row holds a NUL character, so it was not kept) or `apply_failed`. A row that applied without its device or its Stripe customer carries `device_owned_by_another_person`, `device_no_longer_valid`, `push_not_enabled` or `stripe_customer_bound_elsewhere`.
     *
     * @return string|null
     */
    public function getReason(): ?string
    {
        return $this->reason;
    }
    /**
     * Why it failed, or the warning it carries, as a stable code; null otherwise. A row fails with `distinct_id_required`, `distinct_id_too_long`, `distinct_id_anonymous`, `email_invalid`, `name_too_long`, `signed_up_at_invalid`, `trait_name_invalid`, `trait_name_reserved`, `trait_value_invalid`, `too_many_traits`, `device_invalid`, `device_token_invalid`, `device_apns_fields_required`, `stripe_customer_id_invalid`, `invalid_characters` (the row holds a NUL character, so it was not kept) or `apply_failed`. A row that applied without its device or its Stripe customer carries `device_owned_by_another_person`, `device_no_longer_valid`, `push_not_enabled` or `stripe_customer_bound_elsewhere`.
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
     * The reason in words, every warning the row carries when it has several; it never quotes the row's email, trait values or push token.
     *
     * @return string|null
     */
    public function getMessage(): ?string
    {
        return $this->message;
    }
    /**
     * The reason in words, every warning the row carries when it has several; it never quotes the row's email, trait values or push token.
     *
     * @param string|null $message
     *
     * @return self
     */
    public function setMessage(?string $message): self
    {
        $this->initialized['message'] = true;
        $this->message = $message;
        return $this;
    }
}