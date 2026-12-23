<?php

namespace Voidhash\Generated\Core\Model;

class ErrorIssueOccurrence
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
     * The id of the event that reported it.
     *
     * @var string
     */
    protected $id;
    /**
     * The error it is an occurrence of.
     *
     * @var string
     */
    protected $issueId;
    /**
     * When it happened. A crash is reported at the next launch, so this can be earlier than its event.
     *
     * @var string
     */
    protected $occurredAt;
    /**
     * The error's type.
     *
     * @var string
     */
    protected $type;
    /**
     * The message this time.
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
     * How many occurrences this one stands for, where the limits left others out.
     *
     * @var int
     */
    protected $represents;
    /**
     * The person who had it; null for someone anonymous, for a server's error, and for a crash that could have been of several people.
     *
     * @var string|null
     */
    protected $personId;
    /**
     * The distinct id it was reported for; null when it was nobody's.
     *
     * @var string|null
     */
    protected $distinctId;
    /**
     * The platform.
     *
     * @var string|null
     */
    protected $platform;
    /**
     * The app version that had it.
     *
     * @var string|null
     */
    protected $appVersion;
    /**
     * The app's build number.
     *
     * @var string|null
     */
    protected $appBuild;
    /**
     * The over-the-air update that ran, when the app uses them.
     *
     * @var string|null
     */
    protected $updateId;
    /**
     * The device or browser.
     *
     * @var string|null
     */
    protected $device;
    /**
     * The operating system with its version.
     *
     * @var string|null
     */
    protected $system;
    /**
     * The properties the app sent with it.
     *
     * @var array<string, mixed>
     */
    protected $properties;
    /**
     * The stack, innermost call first; empty when the platform gave none. Calls that uploaded symbols translate name the function, file and line in the source, and `compiled` what the build that ran called them. Those without a `function` have no symbols, so they name the binary and the offset instead.
     *
     * @var list<ErrorIssueFrame>
     */
    protected $frames;
    /**
     * Calls left out of a stack too deep to show whole.
     *
     * @var int
     */
    protected $framesOmitted;
    /**
     * What caused the error, the nearest cause first.
     *
     * @var list<ErrorIssueCause>
     */
    protected $causes;
    /**
     * Whether the stack can be read as it is: false when calls of the app's own code have no name, or the names a minifier gave them.
     *
     * @var bool
     */
    protected $isSymbolicated;
    /**
     * Whether uploaded symbols could translate the stack.
     *
     * @var ErrorIssueSymbols
     */
    protected $symbols;
    /**
     * The id of the event that reported it.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The id of the event that reported it.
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
     * The error it is an occurrence of.
     *
     * @return string
     */
    public function getIssueId(): string
    {
        return $this->issueId;
    }
    /**
     * The error it is an occurrence of.
     *
     * @param string $issueId
     *
     * @return self
     */
    public function setIssueId(string $issueId): self
    {
        $this->initialized['issueId'] = true;
        $this->issueId = $issueId;
        return $this;
    }
    /**
     * When it happened. A crash is reported at the next launch, so this can be earlier than its event.
     *
     * @return string
     */
    public function getOccurredAt(): string
    {
        return $this->occurredAt;
    }
    /**
     * When it happened. A crash is reported at the next launch, so this can be earlier than its event.
     *
     * @param string $occurredAt
     *
     * @return self
     */
    public function setOccurredAt(string $occurredAt): self
    {
        $this->initialized['occurredAt'] = true;
        $this->occurredAt = $occurredAt;
        return $this;
    }
    /**
     * The error's type.
     *
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }
    /**
     * The error's type.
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
     * The message this time.
     *
     * @return string
     */
    public function getMessage(): string
    {
        return $this->message;
    }
    /**
     * The message this time.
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
     * How many occurrences this one stands for, where the limits left others out.
     *
     * @return int
     */
    public function getRepresents(): int
    {
        return $this->represents;
    }
    /**
     * How many occurrences this one stands for, where the limits left others out.
     *
     * @param int $represents
     *
     * @return self
     */
    public function setRepresents(int $represents): self
    {
        $this->initialized['represents'] = true;
        $this->represents = $represents;
        return $this;
    }
    /**
     * The person who had it; null for someone anonymous, for a server's error, and for a crash that could have been of several people.
     *
     * @return string|null
     */
    public function getPersonId(): ?string
    {
        return $this->personId;
    }
    /**
     * The person who had it; null for someone anonymous, for a server's error, and for a crash that could have been of several people.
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
     * The distinct id it was reported for; null when it was nobody's.
     *
     * @return string|null
     */
    public function getDistinctId(): ?string
    {
        return $this->distinctId;
    }
    /**
     * The distinct id it was reported for; null when it was nobody's.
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
     * The platform.
     *
     * @return string|null
     */
    public function getPlatform(): ?string
    {
        return $this->platform;
    }
    /**
     * The platform.
     *
     * @param string|null $platform
     *
     * @return self
     */
    public function setPlatform(?string $platform): self
    {
        $this->initialized['platform'] = true;
        $this->platform = $platform;
        return $this;
    }
    /**
     * The app version that had it.
     *
     * @return string|null
     */
    public function getAppVersion(): ?string
    {
        return $this->appVersion;
    }
    /**
     * The app version that had it.
     *
     * @param string|null $appVersion
     *
     * @return self
     */
    public function setAppVersion(?string $appVersion): self
    {
        $this->initialized['appVersion'] = true;
        $this->appVersion = $appVersion;
        return $this;
    }
    /**
     * The app's build number.
     *
     * @return string|null
     */
    public function getAppBuild(): ?string
    {
        return $this->appBuild;
    }
    /**
     * The app's build number.
     *
     * @param string|null $appBuild
     *
     * @return self
     */
    public function setAppBuild(?string $appBuild): self
    {
        $this->initialized['appBuild'] = true;
        $this->appBuild = $appBuild;
        return $this;
    }
    /**
     * The over-the-air update that ran, when the app uses them.
     *
     * @return string|null
     */
    public function getUpdateId(): ?string
    {
        return $this->updateId;
    }
    /**
     * The over-the-air update that ran, when the app uses them.
     *
     * @param string|null $updateId
     *
     * @return self
     */
    public function setUpdateId(?string $updateId): self
    {
        $this->initialized['updateId'] = true;
        $this->updateId = $updateId;
        return $this;
    }
    /**
     * The device or browser.
     *
     * @return string|null
     */
    public function getDevice(): ?string
    {
        return $this->device;
    }
    /**
     * The device or browser.
     *
     * @param string|null $device
     *
     * @return self
     */
    public function setDevice(?string $device): self
    {
        $this->initialized['device'] = true;
        $this->device = $device;
        return $this;
    }
    /**
     * The operating system with its version.
     *
     * @return string|null
     */
    public function getSystem(): ?string
    {
        return $this->system;
    }
    /**
     * The operating system with its version.
     *
     * @param string|null $system
     *
     * @return self
     */
    public function setSystem(?string $system): self
    {
        $this->initialized['system'] = true;
        $this->system = $system;
        return $this;
    }
    /**
     * The properties the app sent with it.
     *
     * @return array<string, mixed>
     */
    public function getProperties(): iterable
    {
        return $this->properties;
    }
    /**
     * The properties the app sent with it.
     *
     * @param array<string, mixed> $properties
     *
     * @return self
     */
    public function setProperties(iterable $properties): self
    {
        $this->initialized['properties'] = true;
        $this->properties = $properties;
        return $this;
    }
    /**
     * The stack, innermost call first; empty when the platform gave none. Calls that uploaded symbols translate name the function, file and line in the source, and `compiled` what the build that ran called them. Those without a `function` have no symbols, so they name the binary and the offset instead.
     *
     * @return list<ErrorIssueFrame>
     */
    public function getFrames(): array
    {
        return $this->frames;
    }
    /**
     * The stack, innermost call first; empty when the platform gave none. Calls that uploaded symbols translate name the function, file and line in the source, and `compiled` what the build that ran called them. Those without a `function` have no symbols, so they name the binary and the offset instead.
     *
     * @param list<ErrorIssueFrame> $frames
     *
     * @return self
     */
    public function setFrames(array $frames): self
    {
        $this->initialized['frames'] = true;
        $this->frames = $frames;
        return $this;
    }
    /**
     * Calls left out of a stack too deep to show whole.
     *
     * @return int
     */
    public function getFramesOmitted(): int
    {
        return $this->framesOmitted;
    }
    /**
     * Calls left out of a stack too deep to show whole.
     *
     * @param int $framesOmitted
     *
     * @return self
     */
    public function setFramesOmitted(int $framesOmitted): self
    {
        $this->initialized['framesOmitted'] = true;
        $this->framesOmitted = $framesOmitted;
        return $this;
    }
    /**
     * What caused the error, the nearest cause first.
     *
     * @return list<ErrorIssueCause>
     */
    public function getCauses(): array
    {
        return $this->causes;
    }
    /**
     * What caused the error, the nearest cause first.
     *
     * @param list<ErrorIssueCause> $causes
     *
     * @return self
     */
    public function setCauses(array $causes): self
    {
        $this->initialized['causes'] = true;
        $this->causes = $causes;
        return $this;
    }
    /**
     * Whether the stack can be read as it is: false when calls of the app's own code have no name, or the names a minifier gave them.
     *
     * @return bool
     */
    public function getIsSymbolicated(): bool
    {
        return $this->isSymbolicated;
    }
    /**
     * Whether the stack can be read as it is: false when calls of the app's own code have no name, or the names a minifier gave them.
     *
     * @param bool $isSymbolicated
     *
     * @return self
     */
    public function setIsSymbolicated(bool $isSymbolicated): self
    {
        $this->initialized['isSymbolicated'] = true;
        $this->isSymbolicated = $isSymbolicated;
        return $this;
    }
    /**
     * Whether uploaded symbols could translate the stack.
     *
     * @return ErrorIssueSymbols
     */
    public function getSymbols(): ErrorIssueSymbols
    {
        return $this->symbols;
    }
    /**
     * Whether uploaded symbols could translate the stack.
     *
     * @param ErrorIssueSymbols $symbols
     *
     * @return self
     */
    public function setSymbols(ErrorIssueSymbols $symbols): self
    {
        $this->initialized['symbols'] = true;
        $this->symbols = $symbols;
        return $this;
    }
}