<?php

namespace Voidhash\Generated\Core\Model;

class AdAudience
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
     * The audience id, beginning with adaud_.
     *
     * @var string
     */
    protected $id;
    /**
     * The project that owns the audience.
     *
     * @var string
     */
    protected $projectId;
    /**
     * The source cohort id.
     *
     * @var string
     */
    protected $cohortId;
    /**
     * The connected ad account id.
     *
     * @var string
     */
    protected $adAccountId;
    /**
     * The destination ad network.
     *
     * @var string
     */
    protected $network;
    /**
     * The provider list id, or null until confirmed.
     *
     * @var string|null
     */
    protected $listId;
    /**
     * ISO 8601 time the customer list terms were accepted.
     *
     * @var string
     */
    protected $acceptedAt;
    /**
     * The id of the person who accepted the terms.
     *
     * @var string
     */
    protected $acceptedBy;
    /**
     * One of pending, processing, synced or stopping.
     *
     * @var string
     */
    protected $status;
    /**
     * The latest problem, authorization_required, accept_terms, check_list, partial_failure, cohort_unavailable or retrying. Null when healthy.
     *
     * @var string|null
     */
    protected $issue;
    /**
     * Whether the provider reports that the list is too small to serve.
     *
     * @var bool
     */
    protected $isTooSmall;
    /**
     * Distinct eligible addresses on the last complete read.
     *
     * @var int
     */
    protected $eligible;
    /**
     * Addresses confirmed processed and still awaiting any removal. This is not a match count.
     *
     * @var int
     */
    protected $sent;
    /**
     * Addresses still awaiting confirmed removal.
     *
     * @var int
     */
    protected $waitingToRemove;
    /**
     * ISO 8601 time uploads stopped, or null while active.
     *
     * @var string|null
     */
    protected $stoppedAt;
    /**
     * ISO 8601 time of the last completed reconciliation, or null before the first.
     *
     * @var string|null
     */
    protected $lastSyncedAt;
    /**
     * The audience id, beginning with adaud_.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The audience id, beginning with adaud_.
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
     * The project that owns the audience.
     *
     * @return string
     */
    public function getProjectId(): string
    {
        return $this->projectId;
    }
    /**
     * The project that owns the audience.
     *
     * @param string $projectId
     *
     * @return self
     */
    public function setProjectId(string $projectId): self
    {
        $this->initialized['projectId'] = true;
        $this->projectId = $projectId;
        return $this;
    }
    /**
     * The source cohort id.
     *
     * @return string
     */
    public function getCohortId(): string
    {
        return $this->cohortId;
    }
    /**
     * The source cohort id.
     *
     * @param string $cohortId
     *
     * @return self
     */
    public function setCohortId(string $cohortId): self
    {
        $this->initialized['cohortId'] = true;
        $this->cohortId = $cohortId;
        return $this;
    }
    /**
     * The connected ad account id.
     *
     * @return string
     */
    public function getAdAccountId(): string
    {
        return $this->adAccountId;
    }
    /**
     * The connected ad account id.
     *
     * @param string $adAccountId
     *
     * @return self
     */
    public function setAdAccountId(string $adAccountId): self
    {
        $this->initialized['adAccountId'] = true;
        $this->adAccountId = $adAccountId;
        return $this;
    }
    /**
     * The destination ad network.
     *
     * @return string
     */
    public function getNetwork(): string
    {
        return $this->network;
    }
    /**
     * The destination ad network.
     *
     * @param string $network
     *
     * @return self
     */
    public function setNetwork(string $network): self
    {
        $this->initialized['network'] = true;
        $this->network = $network;
        return $this;
    }
    /**
     * The provider list id, or null until confirmed.
     *
     * @return string|null
     */
    public function getListId(): ?string
    {
        return $this->listId;
    }
    /**
     * The provider list id, or null until confirmed.
     *
     * @param string|null $listId
     *
     * @return self
     */
    public function setListId(?string $listId): self
    {
        $this->initialized['listId'] = true;
        $this->listId = $listId;
        return $this;
    }
    /**
     * ISO 8601 time the customer list terms were accepted.
     *
     * @return string
     */
    public function getAcceptedAt(): string
    {
        return $this->acceptedAt;
    }
    /**
     * ISO 8601 time the customer list terms were accepted.
     *
     * @param string $acceptedAt
     *
     * @return self
     */
    public function setAcceptedAt(string $acceptedAt): self
    {
        $this->initialized['acceptedAt'] = true;
        $this->acceptedAt = $acceptedAt;
        return $this;
    }
    /**
     * The id of the person who accepted the terms.
     *
     * @return string
     */
    public function getAcceptedBy(): string
    {
        return $this->acceptedBy;
    }
    /**
     * The id of the person who accepted the terms.
     *
     * @param string $acceptedBy
     *
     * @return self
     */
    public function setAcceptedBy(string $acceptedBy): self
    {
        $this->initialized['acceptedBy'] = true;
        $this->acceptedBy = $acceptedBy;
        return $this;
    }
    /**
     * One of pending, processing, synced or stopping.
     *
     * @return string
     */
    public function getStatus(): string
    {
        return $this->status;
    }
    /**
     * One of pending, processing, synced or stopping.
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
     * The latest problem, authorization_required, accept_terms, check_list, partial_failure, cohort_unavailable or retrying. Null when healthy.
     *
     * @return string|null
     */
    public function getIssue(): ?string
    {
        return $this->issue;
    }
    /**
     * The latest problem, authorization_required, accept_terms, check_list, partial_failure, cohort_unavailable or retrying. Null when healthy.
     *
     * @param string|null $issue
     *
     * @return self
     */
    public function setIssue(?string $issue): self
    {
        $this->initialized['issue'] = true;
        $this->issue = $issue;
        return $this;
    }
    /**
     * Whether the provider reports that the list is too small to serve.
     *
     * @return bool
     */
    public function getIsTooSmall(): bool
    {
        return $this->isTooSmall;
    }
    /**
     * Whether the provider reports that the list is too small to serve.
     *
     * @param bool $isTooSmall
     *
     * @return self
     */
    public function setIsTooSmall(bool $isTooSmall): self
    {
        $this->initialized['isTooSmall'] = true;
        $this->isTooSmall = $isTooSmall;
        return $this;
    }
    /**
     * Distinct eligible addresses on the last complete read.
     *
     * @return int
     */
    public function getEligible(): int
    {
        return $this->eligible;
    }
    /**
     * Distinct eligible addresses on the last complete read.
     *
     * @param int $eligible
     *
     * @return self
     */
    public function setEligible(int $eligible): self
    {
        $this->initialized['eligible'] = true;
        $this->eligible = $eligible;
        return $this;
    }
    /**
     * Addresses confirmed processed and still awaiting any removal. This is not a match count.
     *
     * @return int
     */
    public function getSent(): int
    {
        return $this->sent;
    }
    /**
     * Addresses confirmed processed and still awaiting any removal. This is not a match count.
     *
     * @param int $sent
     *
     * @return self
     */
    public function setSent(int $sent): self
    {
        $this->initialized['sent'] = true;
        $this->sent = $sent;
        return $this;
    }
    /**
     * Addresses still awaiting confirmed removal.
     *
     * @return int
     */
    public function getWaitingToRemove(): int
    {
        return $this->waitingToRemove;
    }
    /**
     * Addresses still awaiting confirmed removal.
     *
     * @param int $waitingToRemove
     *
     * @return self
     */
    public function setWaitingToRemove(int $waitingToRemove): self
    {
        $this->initialized['waitingToRemove'] = true;
        $this->waitingToRemove = $waitingToRemove;
        return $this;
    }
    /**
     * ISO 8601 time uploads stopped, or null while active.
     *
     * @return string|null
     */
    public function getStoppedAt(): ?string
    {
        return $this->stoppedAt;
    }
    /**
     * ISO 8601 time uploads stopped, or null while active.
     *
     * @param string|null $stoppedAt
     *
     * @return self
     */
    public function setStoppedAt(?string $stoppedAt): self
    {
        $this->initialized['stoppedAt'] = true;
        $this->stoppedAt = $stoppedAt;
        return $this;
    }
    /**
     * ISO 8601 time of the last completed reconciliation, or null before the first.
     *
     * @return string|null
     */
    public function getLastSyncedAt(): ?string
    {
        return $this->lastSyncedAt;
    }
    /**
     * ISO 8601 time of the last completed reconciliation, or null before the first.
     *
     * @param string|null $lastSyncedAt
     *
     * @return self
     */
    public function setLastSyncedAt(?string $lastSyncedAt): self
    {
        $this->initialized['lastSyncedAt'] = true;
        $this->lastSyncedAt = $lastSyncedAt;
        return $this;
    }
}