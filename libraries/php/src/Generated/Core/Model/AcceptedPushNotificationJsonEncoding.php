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
     * Where a push notification's deliveries stand: `scheduled` until its time comes or `cancelled` when it was called off before, `pending` before the first attempt, `in_progress` while any delivery is unsettled, then `succeeded` when the push service took it for every device, `failed` when it took it for none or the send ended early (`stopReason`), `partial_failed` when it took it for some, or `no_recipients` when it reached no device. One that reached people only in their inbox is `succeeded`. `held` means the rest waits for people's quiet hours to end, and `not_sent` that limits, topics or a wait that took too long kept it from every device. Devices it was kept from don't count as failed. An Expo receipt that fails a delivery later can turn `succeeded` into `partial_failed` or `failed`.
     *
     * @var string
     */
    protected $status;
    /**
     * When it goes out, or went, as an ISO 8601 timestamp; null for one sent to named persons right away.
     *
     * @var string|null
     */
    protected $scheduledFor;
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
     * Until when it is in people's inbox, as an ISO 8601 timestamp; null when it isn't saved to it.
     *
     * @var string|null
     */
    protected $inboxExpiresAt;
    /**
     * People it was put in the inbox of. It stays when they delete the message or it expires.
     *
     * @var int
     */
    protected $inboxCount;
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
     * Where a push notification's deliveries stand: `scheduled` until its time comes or `cancelled` when it was called off before, `pending` before the first attempt, `in_progress` while any delivery is unsettled, then `succeeded` when the push service took it for every device, `failed` when it took it for none or the send ended early (`stopReason`), `partial_failed` when it took it for some, or `no_recipients` when it reached no device. One that reached people only in their inbox is `succeeded`. `held` means the rest waits for people's quiet hours to end, and `not_sent` that limits, topics or a wait that took too long kept it from every device. Devices it was kept from don't count as failed. An Expo receipt that fails a delivery later can turn `succeeded` into `partial_failed` or `failed`.
     *
     * @return string
     */
    public function getStatus(): string
    {
        return $this->status;
    }
    /**
     * Where a push notification's deliveries stand: `scheduled` until its time comes or `cancelled` when it was called off before, `pending` before the first attempt, `in_progress` while any delivery is unsettled, then `succeeded` when the push service took it for every device, `failed` when it took it for none or the send ended early (`stopReason`), `partial_failed` when it took it for some, or `no_recipients` when it reached no device. One that reached people only in their inbox is `succeeded`. `held` means the rest waits for people's quiet hours to end, and `not_sent` that limits, topics or a wait that took too long kept it from every device. Devices it was kept from don't count as failed. An Expo receipt that fails a delivery later can turn `succeeded` into `partial_failed` or `failed`.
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
     * When it goes out, or went, as an ISO 8601 timestamp; null for one sent to named persons right away.
     *
     * @return string|null
     */
    public function getScheduledFor(): ?string
    {
        return $this->scheduledFor;
    }
    /**
     * When it goes out, or went, as an ISO 8601 timestamp; null for one sent to named persons right away.
     *
     * @param string|null $scheduledFor
     *
     * @return self
     */
    public function setScheduledFor(?string $scheduledFor): self
    {
        $this->initialized['scheduledFor'] = true;
        $this->scheduledFor = $scheduledFor;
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
     * Until when it is in people's inbox, as an ISO 8601 timestamp; null when it isn't saved to it.
     *
     * @return string|null
     */
    public function getInboxExpiresAt(): ?string
    {
        return $this->inboxExpiresAt;
    }
    /**
     * Until when it is in people's inbox, as an ISO 8601 timestamp; null when it isn't saved to it.
     *
     * @param string|null $inboxExpiresAt
     *
     * @return self
     */
    public function setInboxExpiresAt(?string $inboxExpiresAt): self
    {
        $this->initialized['inboxExpiresAt'] = true;
        $this->inboxExpiresAt = $inboxExpiresAt;
        return $this;
    }
    /**
     * People it was put in the inbox of. It stays when they delete the message or it expires.
     *
     * @return int
     */
    public function getInboxCount(): int
    {
        return $this->inboxCount;
    }
    /**
     * People it was put in the inbox of. It stays when they delete the message or it expires.
     *
     * @param int $inboxCount
     *
     * @return self
     */
    public function setInboxCount(int $inboxCount): self
    {
        $this->initialized['inboxCount'] = true;
        $this->inboxCount = $inboxCount;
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