<?php

namespace Voidhash\Generated\Core\Model;

class InboxNoticeJsonEncoding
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
     * What happened, as `category.event`.
     *
     * @var string
     */
    protected $type;
    /**
     * What the notice is about: one of the notice categories (`billing`, `legal`, `security`, `account`, `integrations`, `product`), or `run_stopped` for an agent run the person started that stopped before finishing.
     *
     * @var string
     */
    protected $category;
    /**
     * The notice's text, as plain text in the person's notice language.
     *
     * @var string
     */
    protected $body;
    /**
     * Whether the notice needs action now; the dashboard shows it as a banner until it is resolved or archived.
     *
     * @var bool
     */
    protected $isUrgent;
    /**
     * When what the notice reported stopped holding, such as a raised spend cap; null while it still holds.
     *
     * @var string|null
     */
    protected $resolvedAt;
    /**
     * What happened, as `category.event`.
     *
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }
    /**
     * What happened, as `category.event`.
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
     * What the notice is about: one of the notice categories (`billing`, `legal`, `security`, `account`, `integrations`, `product`), or `run_stopped` for an agent run the person started that stopped before finishing.
     *
     * @return string
     */
    public function getCategory(): string
    {
        return $this->category;
    }
    /**
     * What the notice is about: one of the notice categories (`billing`, `legal`, `security`, `account`, `integrations`, `product`), or `run_stopped` for an agent run the person started that stopped before finishing.
     *
     * @param string $category
     *
     * @return self
     */
    public function setCategory(string $category): self
    {
        $this->initialized['category'] = true;
        $this->category = $category;
        return $this;
    }
    /**
     * The notice's text, as plain text in the person's notice language.
     *
     * @return string
     */
    public function getBody(): string
    {
        return $this->body;
    }
    /**
     * The notice's text, as plain text in the person's notice language.
     *
     * @param string $body
     *
     * @return self
     */
    public function setBody(string $body): self
    {
        $this->initialized['body'] = true;
        $this->body = $body;
        return $this;
    }
    /**
     * Whether the notice needs action now; the dashboard shows it as a banner until it is resolved or archived.
     *
     * @return bool
     */
    public function getIsUrgent(): bool
    {
        return $this->isUrgent;
    }
    /**
     * Whether the notice needs action now; the dashboard shows it as a banner until it is resolved or archived.
     *
     * @param bool $isUrgent
     *
     * @return self
     */
    public function setIsUrgent(bool $isUrgent): self
    {
        $this->initialized['isUrgent'] = true;
        $this->isUrgent = $isUrgent;
        return $this;
    }
    /**
     * When what the notice reported stopped holding, such as a raised spend cap; null while it still holds.
     *
     * @return string|null
     */
    public function getResolvedAt(): ?string
    {
        return $this->resolvedAt;
    }
    /**
     * When what the notice reported stopped holding, such as a raised spend cap; null while it still holds.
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
}