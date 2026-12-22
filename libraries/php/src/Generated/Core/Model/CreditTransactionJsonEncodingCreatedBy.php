<?php

namespace Voidhash\Generated\Core\Model;

class CreditTransactionJsonEncodingCreatedBy extends \ArrayObject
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
     * Who acted: a `member` of your team (in the dashboard, the CLI or an AI assistant), a project secret key (`api_key`), a project `bot`, or Voidhash itself (`system`), for purchases, renewals, refunds and expiries.
     *
     * @var string
     */
    protected $type;
    /**
     * The member's user id, the secret key's id or the bot's key; null for `system` and for a key recorded without an id.
     *
     * @var string|null
     */
    protected $id;
    /**
     * Who acted: a `member` of your team (in the dashboard, the CLI or an AI assistant), a project secret key (`api_key`), a project `bot`, or Voidhash itself (`system`), for purchases, renewals, refunds and expiries.
     *
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }
    /**
     * Who acted: a `member` of your team (in the dashboard, the CLI or an AI assistant), a project secret key (`api_key`), a project `bot`, or Voidhash itself (`system`), for purchases, renewals, refunds and expiries.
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
     * The member's user id, the secret key's id or the bot's key; null for `system` and for a key recorded without an id.
     *
     * @return string|null
     */
    public function getId(): ?string
    {
        return $this->id;
    }
    /**
     * The member's user id, the secret key's id or the bot's key; null for `system` and for a key recorded without an id.
     *
     * @param string|null $id
     *
     * @return self
     */
    public function setId(?string $id): self
    {
        $this->initialized['id'] = true;
        $this->id = $id;
        return $this;
    }
}