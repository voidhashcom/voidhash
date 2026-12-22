<?php

namespace Voidhash\Generated\Core\Model;

class AcceptedPushNotificationJsonEncoding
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
     * The push notification's id, `push_send_...`.
     *
     * @var string
     */
    protected $id;
    /**
     * Where a push notification's deliveries stand: `pending` before the first attempt, `in_progress` while any delivery is unsettled, then `succeeded` when every device received it, `failed` when none did, `partial_failed` when some did, or `no_recipients` when it reached no device. `held` means the rest waits for people's quiet hours to end, and `not_sent` that limits, topics or a wait that took too long kept it from every device. Devices it was kept from don't count as failed. An Expo receipt that fails a delivery later can turn `succeeded` into `partial_failed` or `failed`.
     *
     * @var string
     */
    protected $status;
    /**
     * How many devices it goes to: the recipients' devices of an enabled push service, each counted once.
     *
     * @var int
     */
    protected $deviceCount;
    /**
     * Devices it is held from until the person's quiet hours end.
     *
     * @var int
     */
    protected $heldCount;
    /**
     * When the first of the held deliveries goes out, as an ISO 8601 timestamp; null when none is held.
     *
     * @var string|null
     */
    protected $heldUntil;
    /**
     * Devices it did not go to because the person had reached a limit.
     *
     * @var int
     */
    protected $cappedCount;
    /**
     * Devices it did not go to because the person is not subscribed to its topic.
     *
     * @var int
     */
    protected $unsubscribedCount;
    /**
     * Devices it did not go to because it could not wait for quiet hours to end; each delivery's `dropReason` says why.
     *
     * @var int
     */
    protected $droppedCount;
    /**
     * The requested distinct ids that named no person; nothing was sent for them.
     *
     * @var list<string>
     */
    protected $unresolvedDistinctIds;
    /**
     * The push notification's id, `push_send_...`.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The push notification's id, `push_send_...`.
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
     * Where a push notification's deliveries stand: `pending` before the first attempt, `in_progress` while any delivery is unsettled, then `succeeded` when every device received it, `failed` when none did, `partial_failed` when some did, or `no_recipients` when it reached no device. `held` means the rest waits for people's quiet hours to end, and `not_sent` that limits, topics or a wait that took too long kept it from every device. Devices it was kept from don't count as failed. An Expo receipt that fails a delivery later can turn `succeeded` into `partial_failed` or `failed`.
     *
     * @return string
     */
    public function getStatus(): string
    {
        return $this->status;
    }
    /**
     * Where a push notification's deliveries stand: `pending` before the first attempt, `in_progress` while any delivery is unsettled, then `succeeded` when every device received it, `failed` when none did, `partial_failed` when some did, or `no_recipients` when it reached no device. `held` means the rest waits for people's quiet hours to end, and `not_sent` that limits, topics or a wait that took too long kept it from every device. Devices it was kept from don't count as failed. An Expo receipt that fails a delivery later can turn `succeeded` into `partial_failed` or `failed`.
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
     * How many devices it goes to: the recipients' devices of an enabled push service, each counted once.
     *
     * @return int
     */
    public function getDeviceCount(): int
    {
        return $this->deviceCount;
    }
    /**
     * How many devices it goes to: the recipients' devices of an enabled push service, each counted once.
     *
     * @param int $deviceCount
     *
     * @return self
     */
    public function setDeviceCount(int $deviceCount): self
    {
        $this->initialized['deviceCount'] = true;
        $this->deviceCount = $deviceCount;
        return $this;
    }
    /**
     * Devices it is held from until the person's quiet hours end.
     *
     * @return int
     */
    public function getHeldCount(): int
    {
        return $this->heldCount;
    }
    /**
     * Devices it is held from until the person's quiet hours end.
     *
     * @param int $heldCount
     *
     * @return self
     */
    public function setHeldCount(int $heldCount): self
    {
        $this->initialized['heldCount'] = true;
        $this->heldCount = $heldCount;
        return $this;
    }
    /**
     * When the first of the held deliveries goes out, as an ISO 8601 timestamp; null when none is held.
     *
     * @return string|null
     */
    public function getHeldUntil(): ?string
    {
        return $this->heldUntil;
    }
    /**
     * When the first of the held deliveries goes out, as an ISO 8601 timestamp; null when none is held.
     *
     * @param string|null $heldUntil
     *
     * @return self
     */
    public function setHeldUntil(?string $heldUntil): self
    {
        $this->initialized['heldUntil'] = true;
        $this->heldUntil = $heldUntil;
        return $this;
    }
    /**
     * Devices it did not go to because the person had reached a limit.
     *
     * @return int
     */
    public function getCappedCount(): int
    {
        return $this->cappedCount;
    }
    /**
     * Devices it did not go to because the person had reached a limit.
     *
     * @param int $cappedCount
     *
     * @return self
     */
    public function setCappedCount(int $cappedCount): self
    {
        $this->initialized['cappedCount'] = true;
        $this->cappedCount = $cappedCount;
        return $this;
    }
    /**
     * Devices it did not go to because the person is not subscribed to its topic.
     *
     * @return int
     */
    public function getUnsubscribedCount(): int
    {
        return $this->unsubscribedCount;
    }
    /**
     * Devices it did not go to because the person is not subscribed to its topic.
     *
     * @param int $unsubscribedCount
     *
     * @return self
     */
    public function setUnsubscribedCount(int $unsubscribedCount): self
    {
        $this->initialized['unsubscribedCount'] = true;
        $this->unsubscribedCount = $unsubscribedCount;
        return $this;
    }
    /**
     * Devices it did not go to because it could not wait for quiet hours to end; each delivery's `dropReason` says why.
     *
     * @return int
     */
    public function getDroppedCount(): int
    {
        return $this->droppedCount;
    }
    /**
     * Devices it did not go to because it could not wait for quiet hours to end; each delivery's `dropReason` says why.
     *
     * @param int $droppedCount
     *
     * @return self
     */
    public function setDroppedCount(int $droppedCount): self
    {
        $this->initialized['droppedCount'] = true;
        $this->droppedCount = $droppedCount;
        return $this;
    }
    /**
     * The requested distinct ids that named no person; nothing was sent for them.
     *
     * @return list<string>
     */
    public function getUnresolvedDistinctIds(): array
    {
        return $this->unresolvedDistinctIds;
    }
    /**
     * The requested distinct ids that named no person; nothing was sent for them.
     *
     * @param list<string> $unresolvedDistinctIds
     *
     * @return self
     */
    public function setUnresolvedDistinctIds(array $unresolvedDistinctIds): self
    {
        $this->initialized['unresolvedDistinctIds'] = true;
        $this->unresolvedDistinctIds = $unresolvedDistinctIds;
        return $this;
    }
}