<?php

namespace Voidhash\Generated\Core\Model;

class SetupStep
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
     * Stable step identifier within the project.
     *
     * @var string
     */
    protected $id;
    /**
     * Topic containing the quest.
     *
     * @var string
     */
    protected $group;
    /**
     * Stable quest identifier.
     *
     * @var string
     */
    protected $quest;
    /**
     * Quest name.
     *
     * @var string
     */
    protected $title;
    /**
     * Result to verify.
     *
     * @var string
     */
    protected $name;
    /**
     * How to obtain this result safely.
     *
     * @var string
     */
    protected $instruction;
    /**
     * Current evidence or prerequisite state.
     *
     * @var string
     */
    protected $state;
    /**
     * Whether the app selected this platform for its introduction.
     *
     * @var bool
     */
    protected $isRequired;
    /**
     * Immediate missing requirements for new work.
     *
     * @var list<string>
     */
    protected $blockers;
    /**
     * Redacted observations for this step, including prior results.
     *
     * @var list<string>
     */
    protected $evidence;
    /**
     * Opaque reference for the observed target and its current version.
     *
     * @var string
     */
    protected $revision;
    /**
     * Specific judgment a person can make in Studio, if any.
     *
     * @var string|null
     */
    protected $confirmation;
    /**
     * Stable step identifier within the project.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * Stable step identifier within the project.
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
     * Topic containing the quest.
     *
     * @return string
     */
    public function getGroup(): string
    {
        return $this->group;
    }
    /**
     * Topic containing the quest.
     *
     * @param string $group
     *
     * @return self
     */
    public function setGroup(string $group): self
    {
        $this->initialized['group'] = true;
        $this->group = $group;
        return $this;
    }
    /**
     * Stable quest identifier.
     *
     * @return string
     */
    public function getQuest(): string
    {
        return $this->quest;
    }
    /**
     * Stable quest identifier.
     *
     * @param string $quest
     *
     * @return self
     */
    public function setQuest(string $quest): self
    {
        $this->initialized['quest'] = true;
        $this->quest = $quest;
        return $this;
    }
    /**
     * Quest name.
     *
     * @return string
     */
    public function getTitle(): string
    {
        return $this->title;
    }
    /**
     * Quest name.
     *
     * @param string $title
     *
     * @return self
     */
    public function setTitle(string $title): self
    {
        $this->initialized['title'] = true;
        $this->title = $title;
        return $this;
    }
    /**
     * Result to verify.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * Result to verify.
     *
     * @param string $name
     *
     * @return self
     */
    public function setName(string $name): self
    {
        $this->initialized['name'] = true;
        $this->name = $name;
        return $this;
    }
    /**
     * How to obtain this result safely.
     *
     * @return string
     */
    public function getInstruction(): string
    {
        return $this->instruction;
    }
    /**
     * How to obtain this result safely.
     *
     * @param string $instruction
     *
     * @return self
     */
    public function setInstruction(string $instruction): self
    {
        $this->initialized['instruction'] = true;
        $this->instruction = $instruction;
        return $this;
    }
    /**
     * Current evidence or prerequisite state.
     *
     * @return string
     */
    public function getState(): string
    {
        return $this->state;
    }
    /**
     * Current evidence or prerequisite state.
     *
     * @param string $state
     *
     * @return self
     */
    public function setState(string $state): self
    {
        $this->initialized['state'] = true;
        $this->state = $state;
        return $this;
    }
    /**
     * Whether the app selected this platform for its introduction.
     *
     * @return bool
     */
    public function getIsRequired(): bool
    {
        return $this->isRequired;
    }
    /**
     * Whether the app selected this platform for its introduction.
     *
     * @param bool $isRequired
     *
     * @return self
     */
    public function setIsRequired(bool $isRequired): self
    {
        $this->initialized['isRequired'] = true;
        $this->isRequired = $isRequired;
        return $this;
    }
    /**
     * Immediate missing requirements for new work.
     *
     * @return list<string>
     */
    public function getBlockers(): array
    {
        return $this->blockers;
    }
    /**
     * Immediate missing requirements for new work.
     *
     * @param list<string> $blockers
     *
     * @return self
     */
    public function setBlockers(array $blockers): self
    {
        $this->initialized['blockers'] = true;
        $this->blockers = $blockers;
        return $this;
    }
    /**
     * Redacted observations for this step, including prior results.
     *
     * @return list<string>
     */
    public function getEvidence(): array
    {
        return $this->evidence;
    }
    /**
     * Redacted observations for this step, including prior results.
     *
     * @param list<string> $evidence
     *
     * @return self
     */
    public function setEvidence(array $evidence): self
    {
        $this->initialized['evidence'] = true;
        $this->evidence = $evidence;
        return $this;
    }
    /**
     * Opaque reference for the observed target and its current version.
     *
     * @return string
     */
    public function getRevision(): string
    {
        return $this->revision;
    }
    /**
     * Opaque reference for the observed target and its current version.
     *
     * @param string $revision
     *
     * @return self
     */
    public function setRevision(string $revision): self
    {
        $this->initialized['revision'] = true;
        $this->revision = $revision;
        return $this;
    }
    /**
     * Specific judgment a person can make in Studio, if any.
     *
     * @return string|null
     */
    public function getConfirmation(): ?string
    {
        return $this->confirmation;
    }
    /**
     * Specific judgment a person can make in Studio, if any.
     *
     * @param string|null $confirmation
     *
     * @return self
     */
    public function setConfirmation(?string $confirmation): self
    {
        $this->initialized['confirmation'] = true;
        $this->confirmation = $confirmation;
        return $this;
    }
}