<?php

namespace Voidhash\Generated\Core\Model;

class UpdateFlowBodyJsonEncoding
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
     * The new name.
     *
     * @var string|null
     */
    protected $name;
    /**
     * true marks the flow as meant to keep people in it until they buy or finish, so apps add no close button to a screen of it that has no way out; false lets apps add one. Applies to builds made after the change.
     *
     * @var bool|null
     */
    protected $isHardPaywall;
    /**
     * The new name.
     *
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }
    /**
     * The new name.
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
     * true marks the flow as meant to keep people in it until they buy or finish, so apps add no close button to a screen of it that has no way out; false lets apps add one. Applies to builds made after the change.
     *
     * @return bool|null
     */
    public function getIsHardPaywall(): ?bool
    {
        return $this->isHardPaywall;
    }
    /**
     * true marks the flow as meant to keep people in it until they buy or finish, so apps add no close button to a screen of it that has no way out; false lets apps add one. Applies to builds made after the change.
     *
     * @param bool|null $isHardPaywall
     *
     * @return self
     */
    public function setIsHardPaywall(?bool $isHardPaywall): self
    {
        $this->initialized['isHardPaywall'] = true;
        $this->isHardPaywall = $isHardPaywall;
        return $this;
    }
}