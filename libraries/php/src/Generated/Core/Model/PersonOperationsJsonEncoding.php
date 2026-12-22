<?php

namespace Voidhash\Generated\Core\Model;

class PersonOperationsJsonEncoding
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
     * A person's traits: names mapped to a string, number, boolean or null.
     *
     * @var array<string, mixed>
     */
    protected $set;
    /**
     * A person's traits: names mapped to a string, number, boolean or null.
     *
     * @var array<string, mixed>
     */
    protected $setOnce;
    /**
     * Numbers to add to, with how much to add; a negative amount subtracts. An attribute the person does not have starts at 0. Refused when it holds anything but a number.
     *
     * @var array<string, float>|null
     */
    protected $increment;
    /**
     * Text values by the name of the list they belong to.
     *
     * @var array<string, list<string>>
     */
    protected $addToList;
    /**
     * Text values by the name of the list they belong to.
     *
     * @var array<string, list<string>>
     */
    protected $removeFromList;
    /**
     * Names of attributes to remove.
     *
     * @var list<string>|null
     */
    protected $unset;
    /**
     * A person's traits: names mapped to a string, number, boolean or null.
     *
     * @return array<string, mixed>
     */
    public function getSet(): iterable
    {
        return $this->set;
    }
    /**
     * A person's traits: names mapped to a string, number, boolean or null.
     *
     * @param array<string, mixed> $set
     *
     * @return self
     */
    public function setSet(iterable $set): self
    {
        $this->initialized['set'] = true;
        $this->set = $set;
        return $this;
    }
    /**
     * A person's traits: names mapped to a string, number, boolean or null.
     *
     * @return array<string, mixed>
     */
    public function getSetOnce(): iterable
    {
        return $this->setOnce;
    }
    /**
     * A person's traits: names mapped to a string, number, boolean or null.
     *
     * @param array<string, mixed> $setOnce
     *
     * @return self
     */
    public function setSetOnce(iterable $setOnce): self
    {
        $this->initialized['setOnce'] = true;
        $this->setOnce = $setOnce;
        return $this;
    }
    /**
     * Numbers to add to, with how much to add; a negative amount subtracts. An attribute the person does not have starts at 0. Refused when it holds anything but a number.
     *
     * @return array<string, float>|null
     */
    public function getIncrement(): ?iterable
    {
        return $this->increment;
    }
    /**
     * Numbers to add to, with how much to add; a negative amount subtracts. An attribute the person does not have starts at 0. Refused when it holds anything but a number.
     *
     * @param array<string, float>|null $increment
     *
     * @return self
     */
    public function setIncrement(?iterable $increment): self
    {
        $this->initialized['increment'] = true;
        $this->increment = $increment;
        return $this;
    }
    /**
     * Text values by the name of the list they belong to.
     *
     * @return array<string, list<string>>
     */
    public function getAddToList(): iterable
    {
        return $this->addToList;
    }
    /**
     * Text values by the name of the list they belong to.
     *
     * @param array<string, list<string>> $addToList
     *
     * @return self
     */
    public function setAddToList(iterable $addToList): self
    {
        $this->initialized['addToList'] = true;
        $this->addToList = $addToList;
        return $this;
    }
    /**
     * Text values by the name of the list they belong to.
     *
     * @return array<string, list<string>>
     */
    public function getRemoveFromList(): iterable
    {
        return $this->removeFromList;
    }
    /**
     * Text values by the name of the list they belong to.
     *
     * @param array<string, list<string>> $removeFromList
     *
     * @return self
     */
    public function setRemoveFromList(iterable $removeFromList): self
    {
        $this->initialized['removeFromList'] = true;
        $this->removeFromList = $removeFromList;
        return $this;
    }
    /**
     * Names of attributes to remove.
     *
     * @return list<string>|null
     */
    public function getUnset(): ?array
    {
        return $this->unset;
    }
    /**
     * Names of attributes to remove.
     *
     * @param list<string>|null $unset
     *
     * @return self
     */
    public function setUnset(?array $unset): self
    {
        $this->initialized['unset'] = true;
        $this->unset = $unset;
        return $this;
    }
}