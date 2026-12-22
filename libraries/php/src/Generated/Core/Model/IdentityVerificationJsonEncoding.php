<?php

namespace Voidhash\Generated\Core\Model;

class IdentityVerificationJsonEncoding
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
     * What the client API does with a request for an identified person: `off` accepts it, `report` accepts it and counts whether it was signed, and `enforce` refuses it without a valid identity token.
     *
     * @var string
     */
    protected $mode;
    /**
     * The project's identity keys, oldest first; at most three.
     *
     * @var list<IdentityKeyJsonEncoding>
     */
    protected $keys;
    /**
     * What the client API does with a request for an identified person: `off` accepts it, `report` accepts it and counts whether it was signed, and `enforce` refuses it without a valid identity token.
     *
     * @return string
     */
    public function getMode(): string
    {
        return $this->mode;
    }
    /**
     * What the client API does with a request for an identified person: `off` accepts it, `report` accepts it and counts whether it was signed, and `enforce` refuses it without a valid identity token.
     *
     * @param string $mode
     *
     * @return self
     */
    public function setMode(string $mode): self
    {
        $this->initialized['mode'] = true;
        $this->mode = $mode;
        return $this;
    }
    /**
     * The project's identity keys, oldest first; at most three.
     *
     * @return list<IdentityKeyJsonEncoding>
     */
    public function getKeys(): array
    {
        return $this->keys;
    }
    /**
     * The project's identity keys, oldest first; at most three.
     *
     * @param list<IdentityKeyJsonEncoding> $keys
     *
     * @return self
     */
    public function setKeys(array $keys): self
    {
        $this->initialized['keys'] = true;
        $this->keys = $keys;
        return $this;
    }
}