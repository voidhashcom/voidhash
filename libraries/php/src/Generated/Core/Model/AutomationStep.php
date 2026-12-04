<?php

namespace Voidhash\Generated\Core\Model;

class AutomationStep extends \ArrayObject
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
     * The step's id, unique in the definition: 1 to 64 lowercase letters, digits, - and _. `entry`, `next` and run records name it; people never see it.
     *
     * @var string
     */
    protected $id;
    /**
     * The step's type, one the catalog lists, such as `action` or `wait`.
     *
     * @var string
     */
    protected $type;
    /**
     * @var string
     */
    protected $name;
    /**
     * @var array<string, string>
     */
    protected $next;
    /**
     * Where the builder draws the step; never read by a run.
     *
     * @var float|null
     */
    protected $x;
    /**
     * Where the builder draws the step; never read by a run.
     *
     * @var float|null
     */
    protected $y;
    /**
     * The step's id, unique in the definition: 1 to 64 lowercase letters, digits, - and _. `entry`, `next` and run records name it; people never see it.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The step's id, unique in the definition: 1 to 64 lowercase letters, digits, - and _. `entry`, `next` and run records name it; people never see it.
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
     * The step's type, one the catalog lists, such as `action` or `wait`.
     *
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }
    /**
     * The step's type, one the catalog lists, such as `action` or `wait`.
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
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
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
     * @return array<string, string>
     */
    public function getNext(): iterable
    {
        return $this->next;
    }
    /**
     * @param array<string, string> $next
     *
     * @return self
     */
    public function setNext(iterable $next): self
    {
        $this->initialized['next'] = true;
        $this->next = $next;
        return $this;
    }
    /**
     * Where the builder draws the step; never read by a run.
     *
     * @return float|null
     */
    public function getX(): ?float
    {
        return $this->x;
    }
    /**
     * Where the builder draws the step; never read by a run.
     *
     * @param float|null $x
     *
     * @return self
     */
    public function setX(?float $x): self
    {
        $this->initialized['x'] = true;
        $this->x = $x;
        return $this;
    }
    /**
     * Where the builder draws the step; never read by a run.
     *
     * @return float|null
     */
    public function getY(): ?float
    {
        return $this->y;
    }
    /**
     * Where the builder draws the step; never read by a run.
     *
     * @param float|null $y
     *
     * @return self
     */
    public function setY(?float $y): self
    {
        $this->initialized['y'] = true;
        $this->y = $y;
        return $this;
    }
}