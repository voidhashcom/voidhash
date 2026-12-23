<?php

namespace Voidhash\Generated\Core\Model;

class PushNotificationJsonEncoding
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
     * What was sent: `title`, `body` and the optional fields of the send; `{}` once `isMessagePurged` is `true`.
     *
     * @var array<string, mixed>
     */
    protected $message;
    /**
     * Whether the message was erased, as it is when a person it was sent to is erased.
     *
     * @var bool
     */
    protected $isMessagePurged;
    /**
     * How many person ids the send named in `personIds`.
     *
     * @var int
     */
    protected $requestedPersonCount;
    /**
     * How many distinct ids the send named in `distinctIds`.
     *
     * @var int
     */
    protected $requestedDistinctIdCount;
    /**
     * The requested distinct ids that named no person; nothing was sent for them.
     *
     * @var list<string>
     */
    protected $unresolvedDistinctIds;
    /**
     * The cohort it is for; null for named persons.
     *
     * @var string|null
     */
    protected $cohortId;
    /**
     * When it goes out, or went, as an ISO 8601 timestamp; null for one sent to named persons right away.
     *
     * @var string|null
     */
    protected $scheduledFor;
    /**
     * Why it ended before everyone it was for was reached: `cohort_deleted`, `cohort_unavailable` when who is in the cohort can't be worked out, `message_erased` when it was erased with a person it was written to, or `too_late` when it could not go out for too long after its time. Null otherwise.
     *
     * @var string|null
     */
    protected $stopReason;
    /**
     * How many devices it goes to: the recipients' devices of an enabled push service, each counted once.
     *
     * @var int
     */
    protected $deviceCount;
    /**
     * Devices that told Voidhash they got it, usually fewer than got it: a device reports only with a recent SDK, on Apple devices with the notification extension and App Group, and only when the person agreed to analytics. It can rise for days, as devices come online.
     *
     * @var int
     */
    protected $deliveredCount;
    /**
     * Devices the push service accepted it for; `deliveredCount` says how many reported it. For a device registered with Expo, Expo's receipt, read about 15 minutes later and again at about an hour, can still turn a delivery to `failed`, so this count can go down and `failedCount` up after `completedAt`.
     *
     * @var int
     */
    protected $succeededCount;
    /**
     * Devices it could not be delivered to, after any retries, including Expo deliveries whose receipt reported an error.
     *
     * @var int
     */
    protected $failedCount;
    /**
     * Devices left out because the project has not enabled their push service.
     *
     * @var int
     */
    protected $skippedCount;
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
     * Whether it went only to people's inbox, with no push to their devices.
     *
     * @var bool
     */
    protected $isInboxOnly;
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
     * People who read it in their inbox, on any of their devices. A read counts within a minute or two.
     *
     * @var int
     */
    protected $inboxReadCount;
    /**
     * The topic it is about; null for none.
     *
     * @var string|null
     */
    protected $topicId;
    /**
     * Whether it was sent past the project's limits, quiet hours and topics.
     *
     * @var bool
     */
    protected $isTransactional;
    /**
     * The `Idempotency-Key` header the send was made with; null without one.
     *
     * @var string|null
     */
    protected $idempotencyKey;
    /**
     * When the push notification was sent, as an ISO 8601 timestamp.
     *
     * @var string
     */
    protected $createdAt;
    /**
     * When every delivery settled, as an ISO 8601 timestamp; null while deliveries continue. When an Expo receipt later fails a delivery, it moves to that time.
     *
     * @var string|null
     */
    protected $completedAt;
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
     * What was sent: `title`, `body` and the optional fields of the send; `{}` once `isMessagePurged` is `true`.
     *
     * @return array<string, mixed>
     */
    public function getMessage(): iterable
    {
        return $this->message;
    }
    /**
     * What was sent: `title`, `body` and the optional fields of the send; `{}` once `isMessagePurged` is `true`.
     *
     * @param array<string, mixed> $message
     *
     * @return self
     */
    public function setMessage(iterable $message): self
    {
        $this->initialized['message'] = true;
        $this->message = $message;
        return $this;
    }
    /**
     * Whether the message was erased, as it is when a person it was sent to is erased.
     *
     * @return bool
     */
    public function getIsMessagePurged(): bool
    {
        return $this->isMessagePurged;
    }
    /**
     * Whether the message was erased, as it is when a person it was sent to is erased.
     *
     * @param bool $isMessagePurged
     *
     * @return self
     */
    public function setIsMessagePurged(bool $isMessagePurged): self
    {
        $this->initialized['isMessagePurged'] = true;
        $this->isMessagePurged = $isMessagePurged;
        return $this;
    }
    /**
     * How many person ids the send named in `personIds`.
     *
     * @return int
     */
    public function getRequestedPersonCount(): int
    {
        return $this->requestedPersonCount;
    }
    /**
     * How many person ids the send named in `personIds`.
     *
     * @param int $requestedPersonCount
     *
     * @return self
     */
    public function setRequestedPersonCount(int $requestedPersonCount): self
    {
        $this->initialized['requestedPersonCount'] = true;
        $this->requestedPersonCount = $requestedPersonCount;
        return $this;
    }
    /**
     * How many distinct ids the send named in `distinctIds`.
     *
     * @return int
     */
    public function getRequestedDistinctIdCount(): int
    {
        return $this->requestedDistinctIdCount;
    }
    /**
     * How many distinct ids the send named in `distinctIds`.
     *
     * @param int $requestedDistinctIdCount
     *
     * @return self
     */
    public function setRequestedDistinctIdCount(int $requestedDistinctIdCount): self
    {
        $this->initialized['requestedDistinctIdCount'] = true;
        $this->requestedDistinctIdCount = $requestedDistinctIdCount;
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
    /**
     * The cohort it is for; null for named persons.
     *
     * @return string|null
     */
    public function getCohortId(): ?string
    {
        return $this->cohortId;
    }
    /**
     * The cohort it is for; null for named persons.
     *
     * @param string|null $cohortId
     *
     * @return self
     */
    public function setCohortId(?string $cohortId): self
    {
        $this->initialized['cohortId'] = true;
        $this->cohortId = $cohortId;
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
     * Why it ended before everyone it was for was reached: `cohort_deleted`, `cohort_unavailable` when who is in the cohort can't be worked out, `message_erased` when it was erased with a person it was written to, or `too_late` when it could not go out for too long after its time. Null otherwise.
     *
     * @return string|null
     */
    public function getStopReason(): ?string
    {
        return $this->stopReason;
    }
    /**
     * Why it ended before everyone it was for was reached: `cohort_deleted`, `cohort_unavailable` when who is in the cohort can't be worked out, `message_erased` when it was erased with a person it was written to, or `too_late` when it could not go out for too long after its time. Null otherwise.
     *
     * @param string|null $stopReason
     *
     * @return self
     */
    public function setStopReason(?string $stopReason): self
    {
        $this->initialized['stopReason'] = true;
        $this->stopReason = $stopReason;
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
     * Devices that told Voidhash they got it, usually fewer than got it: a device reports only with a recent SDK, on Apple devices with the notification extension and App Group, and only when the person agreed to analytics. It can rise for days, as devices come online.
     *
     * @return int
     */
    public function getDeliveredCount(): int
    {
        return $this->deliveredCount;
    }
    /**
     * Devices that told Voidhash they got it, usually fewer than got it: a device reports only with a recent SDK, on Apple devices with the notification extension and App Group, and only when the person agreed to analytics. It can rise for days, as devices come online.
     *
     * @param int $deliveredCount
     *
     * @return self
     */
    public function setDeliveredCount(int $deliveredCount): self
    {
        $this->initialized['deliveredCount'] = true;
        $this->deliveredCount = $deliveredCount;
        return $this;
    }
    /**
     * Devices the push service accepted it for; `deliveredCount` says how many reported it. For a device registered with Expo, Expo's receipt, read about 15 minutes later and again at about an hour, can still turn a delivery to `failed`, so this count can go down and `failedCount` up after `completedAt`.
     *
     * @return int
     */
    public function getSucceededCount(): int
    {
        return $this->succeededCount;
    }
    /**
     * Devices the push service accepted it for; `deliveredCount` says how many reported it. For a device registered with Expo, Expo's receipt, read about 15 minutes later and again at about an hour, can still turn a delivery to `failed`, so this count can go down and `failedCount` up after `completedAt`.
     *
     * @param int $succeededCount
     *
     * @return self
     */
    public function setSucceededCount(int $succeededCount): self
    {
        $this->initialized['succeededCount'] = true;
        $this->succeededCount = $succeededCount;
        return $this;
    }
    /**
     * Devices it could not be delivered to, after any retries, including Expo deliveries whose receipt reported an error.
     *
     * @return int
     */
    public function getFailedCount(): int
    {
        return $this->failedCount;
    }
    /**
     * Devices it could not be delivered to, after any retries, including Expo deliveries whose receipt reported an error.
     *
     * @param int $failedCount
     *
     * @return self
     */
    public function setFailedCount(int $failedCount): self
    {
        $this->initialized['failedCount'] = true;
        $this->failedCount = $failedCount;
        return $this;
    }
    /**
     * Devices left out because the project has not enabled their push service.
     *
     * @return int
     */
    public function getSkippedCount(): int
    {
        return $this->skippedCount;
    }
    /**
     * Devices left out because the project has not enabled their push service.
     *
     * @param int $skippedCount
     *
     * @return self
     */
    public function setSkippedCount(int $skippedCount): self
    {
        $this->initialized['skippedCount'] = true;
        $this->skippedCount = $skippedCount;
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
     * Whether it went only to people's inbox, with no push to their devices.
     *
     * @return bool
     */
    public function getIsInboxOnly(): bool
    {
        return $this->isInboxOnly;
    }
    /**
     * Whether it went only to people's inbox, with no push to their devices.
     *
     * @param bool $isInboxOnly
     *
     * @return self
     */
    public function setIsInboxOnly(bool $isInboxOnly): self
    {
        $this->initialized['isInboxOnly'] = true;
        $this->isInboxOnly = $isInboxOnly;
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
     * People who read it in their inbox, on any of their devices. A read counts within a minute or two.
     *
     * @return int
     */
    public function getInboxReadCount(): int
    {
        return $this->inboxReadCount;
    }
    /**
     * People who read it in their inbox, on any of their devices. A read counts within a minute or two.
     *
     * @param int $inboxReadCount
     *
     * @return self
     */
    public function setInboxReadCount(int $inboxReadCount): self
    {
        $this->initialized['inboxReadCount'] = true;
        $this->inboxReadCount = $inboxReadCount;
        return $this;
    }
    /**
     * The topic it is about; null for none.
     *
     * @return string|null
     */
    public function getTopicId(): ?string
    {
        return $this->topicId;
    }
    /**
     * The topic it is about; null for none.
     *
     * @param string|null $topicId
     *
     * @return self
     */
    public function setTopicId(?string $topicId): self
    {
        $this->initialized['topicId'] = true;
        $this->topicId = $topicId;
        return $this;
    }
    /**
     * Whether it was sent past the project's limits, quiet hours and topics.
     *
     * @return bool
     */
    public function getIsTransactional(): bool
    {
        return $this->isTransactional;
    }
    /**
     * Whether it was sent past the project's limits, quiet hours and topics.
     *
     * @param bool $isTransactional
     *
     * @return self
     */
    public function setIsTransactional(bool $isTransactional): self
    {
        $this->initialized['isTransactional'] = true;
        $this->isTransactional = $isTransactional;
        return $this;
    }
    /**
     * The `Idempotency-Key` header the send was made with; null without one.
     *
     * @return string|null
     */
    public function getIdempotencyKey(): ?string
    {
        return $this->idempotencyKey;
    }
    /**
     * The `Idempotency-Key` header the send was made with; null without one.
     *
     * @param string|null $idempotencyKey
     *
     * @return self
     */
    public function setIdempotencyKey(?string $idempotencyKey): self
    {
        $this->initialized['idempotencyKey'] = true;
        $this->idempotencyKey = $idempotencyKey;
        return $this;
    }
    /**
     * When the push notification was sent, as an ISO 8601 timestamp.
     *
     * @return string
     */
    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }
    /**
     * When the push notification was sent, as an ISO 8601 timestamp.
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
     * When every delivery settled, as an ISO 8601 timestamp; null while deliveries continue. When an Expo receipt later fails a delivery, it moves to that time.
     *
     * @return string|null
     */
    public function getCompletedAt(): ?string
    {
        return $this->completedAt;
    }
    /**
     * When every delivery settled, as an ISO 8601 timestamp; null while deliveries continue. When an Expo receipt later fails a delivery, it moves to that time.
     *
     * @param string|null $completedAt
     *
     * @return self
     */
    public function setCompletedAt(?string $completedAt): self
    {
        $this->initialized['completedAt'] = true;
        $this->completedAt = $completedAt;
        return $this;
    }
}