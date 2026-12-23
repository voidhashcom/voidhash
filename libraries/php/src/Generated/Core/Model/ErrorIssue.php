<?php

namespace Voidhash\Generated\Core\Model;

class ErrorIssue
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
     * The error's id, `error_...`. The same error of one app and environment always has the same id.
     *
     * @var string
     */
    protected $id;
    /**
     * The project whose app had it.
     *
     * @var string
     */
    protected $projectId;
    /**
     * The environment of the key the app sent it with.
     *
     * @var string
     */
    protected $environment;
    /**
     * The error's type, such as `TypeError`.
     *
     * @var string
     */
    protected $type;
    /**
     * The latest message, without the credentials and personal data Voidhash recognised in it.
     *
     * @var string
     */
    protected $message;
    /**
     * How bad it was: `warning`, `error`, or `fatal` when it ended the app.
     *
     * @var string
     */
    protected $level;
    /**
     * How the SDK learned of it: the app `reported` it with `captureError`; nothing handled the error (`unhandled_error`) or the promise rejection (`unhandled_rejection`); an `error_boundary` caught it while rendering; or the operating system recorded a crash (`crash_report`).
     *
     * @var string
     */
    protected $mechanism;
    /**
     * What was decided about the error: `open` until someone decides; `resolved`, which opens again by itself when a newer version of the app has the error; or `ignored`, which stays until someone changes it.
     *
     * @var string
     */
    protected $status;
    /**
     * When it was resolved; null when it is not.
     *
     * @var string|null
     */
    protected $resolvedAt;
    /**
     * The app version it was resolved in: a newer version that has it opens it again. Null when no version was known.
     *
     * @var string|null
     */
    protected $resolvedVersion;
    /**
     * When it opened again by itself; null when it has not since the last decision.
     *
     * @var string|null
     */
    protected $reopenedAt;
    /**
     * The app version that opened it again.
     *
     * @var string|null
     */
    protected $reopenedVersion;
    /**
     * How often it happened in the days read, counting those the limits left out: an estimate once an error happens very often.
     *
     * @var int
     */
    protected $occurrences;
    /**
     * How many people had it in the days read. Errors of nobody known, such as a server's, count none.
     *
     * @var int
     */
    protected $people;
    /**
     * When it first happened, however long ago.
     *
     * @var string
     */
    protected $firstSeenAt;
    /**
     * When it last happened.
     *
     * @var string
     */
    protected $lastSeenAt;
    /**
     * The app version of its latest occurrence.
     *
     * @var string|null
     */
    protected $latestVersion;
    /**
     * The platforms that had it in the days read, such as `ios`.
     *
     * @var list<string>
     */
    protected $platforms;
    /**
     * The error's id, `error_...`. The same error of one app and environment always has the same id.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The error's id, `error_...`. The same error of one app and environment always has the same id.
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
     * The project whose app had it.
     *
     * @return string
     */
    public function getProjectId(): string
    {
        return $this->projectId;
    }
    /**
     * The project whose app had it.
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
     * The environment of the key the app sent it with.
     *
     * @return string
     */
    public function getEnvironment(): string
    {
        return $this->environment;
    }
    /**
     * The environment of the key the app sent it with.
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
     * The error's type, such as `TypeError`.
     *
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }
    /**
     * The error's type, such as `TypeError`.
     *
     * @param string $type
     *
     * @return self
     */
    public function setType(string $type): self
    {
        $this->initialized['type'] = true;
        $this->type = $type;
        return $this;
    }
    /**
     * The latest message, without the credentials and personal data Voidhash recognised in it.
     *
     * @return string
     */
    public function getMessage(): string
    {
        return $this->message;
    }
    /**
     * The latest message, without the credentials and personal data Voidhash recognised in it.
     *
     * @param string $message
     *
     * @return self
     */
    public function setMessage(string $message): self
    {
        $this->initialized['message'] = true;
        $this->message = $message;
        return $this;
    }
    /**
     * How bad it was: `warning`, `error`, or `fatal` when it ended the app.
     *
     * @return string
     */
    public function getLevel(): string
    {
        return $this->level;
    }
    /**
     * How bad it was: `warning`, `error`, or `fatal` when it ended the app.
     *
     * @param string $level
     *
     * @return self
     */
    public function setLevel(string $level): self
    {
        $this->initialized['level'] = true;
        $this->level = $level;
        return $this;
    }
    /**
     * How the SDK learned of it: the app `reported` it with `captureError`; nothing handled the error (`unhandled_error`) or the promise rejection (`unhandled_rejection`); an `error_boundary` caught it while rendering; or the operating system recorded a crash (`crash_report`).
     *
     * @return string
     */
    public function getMechanism(): string
    {
        return $this->mechanism;
    }
    /**
     * How the SDK learned of it: the app `reported` it with `captureError`; nothing handled the error (`unhandled_error`) or the promise rejection (`unhandled_rejection`); an `error_boundary` caught it while rendering; or the operating system recorded a crash (`crash_report`).
     *
     * @param string $mechanism
     *
     * @return self
     */
    public function setMechanism(string $mechanism): self
    {
        $this->initialized['mechanism'] = true;
        $this->mechanism = $mechanism;
        return $this;
    }
    /**
     * What was decided about the error: `open` until someone decides; `resolved`, which opens again by itself when a newer version of the app has the error; or `ignored`, which stays until someone changes it.
     *
     * @return string
     */
    public function getStatus(): string
    {
        return $this->status;
    }
    /**
     * What was decided about the error: `open` until someone decides; `resolved`, which opens again by itself when a newer version of the app has the error; or `ignored`, which stays until someone changes it.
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
     * When it was resolved; null when it is not.
     *
     * @return string|null
     */
    public function getResolvedAt(): ?string
    {
        return $this->resolvedAt;
    }
    /**
     * When it was resolved; null when it is not.
     *
     * @param string|null $resolvedAt
     *
     * @return self
     */
    public function setResolvedAt(?string $resolvedAt): self
    {
        $this->initialized['resolvedAt'] = true;
        $this->resolvedAt = $resolvedAt;
        return $this;
    }
    /**
     * The app version it was resolved in: a newer version that has it opens it again. Null when no version was known.
     *
     * @return string|null
     */
    public function getResolvedVersion(): ?string
    {
        return $this->resolvedVersion;
    }
    /**
     * The app version it was resolved in: a newer version that has it opens it again. Null when no version was known.
     *
     * @param string|null $resolvedVersion
     *
     * @return self
     */
    public function setResolvedVersion(?string $resolvedVersion): self
    {
        $this->initialized['resolvedVersion'] = true;
        $this->resolvedVersion = $resolvedVersion;
        return $this;
    }
    /**
     * When it opened again by itself; null when it has not since the last decision.
     *
     * @return string|null
     */
    public function getReopenedAt(): ?string
    {
        return $this->reopenedAt;
    }
    /**
     * When it opened again by itself; null when it has not since the last decision.
     *
     * @param string|null $reopenedAt
     *
     * @return self
     */
    public function setReopenedAt(?string $reopenedAt): self
    {
        $this->initialized['reopenedAt'] = true;
        $this->reopenedAt = $reopenedAt;
        return $this;
    }
    /**
     * The app version that opened it again.
     *
     * @return string|null
     */
    public function getReopenedVersion(): ?string
    {
        return $this->reopenedVersion;
    }
    /**
     * The app version that opened it again.
     *
     * @param string|null $reopenedVersion
     *
     * @return self
     */
    public function setReopenedVersion(?string $reopenedVersion): self
    {
        $this->initialized['reopenedVersion'] = true;
        $this->reopenedVersion = $reopenedVersion;
        return $this;
    }
    /**
     * How often it happened in the days read, counting those the limits left out: an estimate once an error happens very often.
     *
     * @return int
     */
    public function getOccurrences(): int
    {
        return $this->occurrences;
    }
    /**
     * How often it happened in the days read, counting those the limits left out: an estimate once an error happens very often.
     *
     * @param int $occurrences
     *
     * @return self
     */
    public function setOccurrences(int $occurrences): self
    {
        $this->initialized['occurrences'] = true;
        $this->occurrences = $occurrences;
        return $this;
    }
    /**
     * How many people had it in the days read. Errors of nobody known, such as a server's, count none.
     *
     * @return int
     */
    public function getPeople(): int
    {
        return $this->people;
    }
    /**
     * How many people had it in the days read. Errors of nobody known, such as a server's, count none.
     *
     * @param int $people
     *
     * @return self
     */
    public function setPeople(int $people): self
    {
        $this->initialized['people'] = true;
        $this->people = $people;
        return $this;
    }
    /**
     * When it first happened, however long ago.
     *
     * @return string
     */
    public function getFirstSeenAt(): string
    {
        return $this->firstSeenAt;
    }
    /**
     * When it first happened, however long ago.
     *
     * @param string $firstSeenAt
     *
     * @return self
     */
    public function setFirstSeenAt(string $firstSeenAt): self
    {
        $this->initialized['firstSeenAt'] = true;
        $this->firstSeenAt = $firstSeenAt;
        return $this;
    }
    /**
     * When it last happened.
     *
     * @return string
     */
    public function getLastSeenAt(): string
    {
        return $this->lastSeenAt;
    }
    /**
     * When it last happened.
     *
     * @param string $lastSeenAt
     *
     * @return self
     */
    public function setLastSeenAt(string $lastSeenAt): self
    {
        $this->initialized['lastSeenAt'] = true;
        $this->lastSeenAt = $lastSeenAt;
        return $this;
    }
    /**
     * The app version of its latest occurrence.
     *
     * @return string|null
     */
    public function getLatestVersion(): ?string
    {
        return $this->latestVersion;
    }
    /**
     * The app version of its latest occurrence.
     *
     * @param string|null $latestVersion
     *
     * @return self
     */
    public function setLatestVersion(?string $latestVersion): self
    {
        $this->initialized['latestVersion'] = true;
        $this->latestVersion = $latestVersion;
        return $this;
    }
    /**
     * The platforms that had it in the days read, such as `ios`.
     *
     * @return list<string>
     */
    public function getPlatforms(): array
    {
        return $this->platforms;
    }
    /**
     * The platforms that had it in the days read, such as `ios`.
     *
     * @param list<string> $platforms
     *
     * @return self
     */
    public function setPlatforms(array $platforms): self
    {
        $this->initialized['platforms'] = true;
        $this->platforms = $platforms;
        return $this;
    }
}