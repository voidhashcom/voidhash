<?php

namespace Voidhash\Generated\Core\Model;

class AutomationVariable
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
     * The variable's id, which operands and inputs name it by: letters, digits and _, not starting with a digit.
     *
     * @var string
     */
    protected $id;
    /**
     * The variable's name, as people see it.
     *
     * @var string
     */
    protected $name;
    /**
     * Its type and the value it starts with unless whoever starts the run sets another.
     *
     * @var AutomationStringLiteral|AutomationNumberLiteral|AutomationBooleanLiteral|AutomationListLiteral
     */
    protected $value;
    /**
     * The variable's id, which operands and inputs name it by: letters, digits and _, not starting with a digit.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The variable's id, which operands and inputs name it by: letters, digits and _, not starting with a digit.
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
     * The variable's name, as people see it.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * The variable's name, as people see it.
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
     * Its type and the value it starts with unless whoever starts the run sets another.
     *
     * @return AutomationStringLiteral|AutomationNumberLiteral|AutomationBooleanLiteral|AutomationListLiteral
     */
    public function getValue()
    {
        return $this->value;
    }
    /**
     * Its type and the value it starts with unless whoever starts the run sets another.
     *
     * @param AutomationStringLiteral|AutomationNumberLiteral|AutomationBooleanLiteral|AutomationListLiteral $value
     *
     * @return self
     */
    public function setValue($value): self
    {
        $this->initialized['value'] = true;
        $this->value = $value;
        return $this;
    }
}