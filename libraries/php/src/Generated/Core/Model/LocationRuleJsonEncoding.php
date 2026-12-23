<?php

namespace Voidhash\Generated\Core\Model;

class LocationRuleJsonEncoding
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
     * The rule's id, `pw_loc_rule_...`. Replacing the rules gives each a new one.
     *
     * @var string
     */
    protected $id;
    /**
     * The location the rule is at, `pw_loc_...`.
     *
     * @var string
     */
    protected $locationId;
    /**
     * The environment: `production`, or `test`, which a test key reads. Test follows production until a location is given a test showing of its own.
     *
     * @var string
     */
    protected $environment;
    /**
     * Where the rule is read among its environment's rules, from 0.
     *
     * @var int
     */
    protected $position;
    /**
     * A name for the rule; null when it has none.
     *
     * @var string|null
     */
    protected $name;
    /**
     * What the rule asks of an end user and their app, as a feature flag's rule does: it matches when all of these hold.
     *
     * @var list<FeatureFlagConditionJsonEncoding>
     */
    protected $conditions;
    /**
     * The flow the end users it matches are shown, `pw_...`: its deployed build.
     *
     * @var string
     */
    protected $flowId;
    /**
     * The rule's id, `pw_loc_rule_...`. Replacing the rules gives each a new one.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The rule's id, `pw_loc_rule_...`. Replacing the rules gives each a new one.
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
     * The location the rule is at, `pw_loc_...`.
     *
     * @return string
     */
    public function getLocationId(): string
    {
        return $this->locationId;
    }
    /**
     * The location the rule is at, `pw_loc_...`.
     *
     * @param string $locationId
     *
     * @return self
     */
    public function setLocationId(string $locationId): self
    {
        $this->initialized['locationId'] = true;
        $this->locationId = $locationId;
        return $this;
    }
    /**
     * The environment: `production`, or `test`, which a test key reads. Test follows production until a location is given a test showing of its own.
     *
     * @return string
     */
    public function getEnvironment(): string
    {
        return $this->environment;
    }
    /**
     * The environment: `production`, or `test`, which a test key reads. Test follows production until a location is given a test showing of its own.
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
     * Where the rule is read among its environment's rules, from 0.
     *
     * @return int
     */
    public function getPosition(): int
    {
        return $this->position;
    }
    /**
     * Where the rule is read among its environment's rules, from 0.
     *
     * @param int $position
     *
     * @return self
     */
    public function setPosition(int $position): self
    {
        $this->initialized['position'] = true;
        $this->position = $position;
        return $this;
    }
    /**
     * A name for the rule; null when it has none.
     *
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }
    /**
     * A name for the rule; null when it has none.
     *
     * @param string|null $name
     *
     * @return self
     */
    public function setName(?string $name): self
    {
        $this->initialized['name'] = true;
        $this->name = $name;
        return $this;
    }
    /**
     * What the rule asks of an end user and their app, as a feature flag's rule does: it matches when all of these hold.
     *
     * @return list<FeatureFlagConditionJsonEncoding>
     */
    public function getConditions(): array
    {
        return $this->conditions;
    }
    /**
     * What the rule asks of an end user and their app, as a feature flag's rule does: it matches when all of these hold.
     *
     * @param list<FeatureFlagConditionJsonEncoding> $conditions
     *
     * @return self
     */
    public function setConditions(array $conditions): self
    {
        $this->initialized['conditions'] = true;
        $this->conditions = $conditions;
        return $this;
    }
    /**
     * The flow the end users it matches are shown, `pw_...`: its deployed build.
     *
     * @return string
     */
    public function getFlowId(): string
    {
        return $this->flowId;
    }
    /**
     * The flow the end users it matches are shown, `pw_...`: its deployed build.
     *
     * @param string $flowId
     *
     * @return self
     */
    public function setFlowId(string $flowId): self
    {
        $this->initialized['flowId'] = true;
        $this->flowId = $flowId;
        return $this;
    }
}