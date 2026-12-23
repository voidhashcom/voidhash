<?php

namespace Voidhash\Generated\Core\Model;

class SdkInboxMessageJsonEncoding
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
     * The message's id, `push_send_...`: that of the push it was saved by.
     *
     * @var string
     */
    protected $id;
    /**
     * The title, in the language of `x-client-locale` when it was written in it.
     *
     * @var string
     */
    protected $title;
    /**
     * The text, in the language of `x-client-locale` when it was written in it.
     *
     * @var string
     */
    protected $body;
    /**
     * The `https` address of its image; null without one.
     *
     * @var string|null
     */
    protected $imageUrl;
    /**
     * What opening it leads to: a web address or one of the app's own. Null without one.
     *
     * @var string|null
     */
    protected $url;
    /**
     * Its custom data, as it was sent; `{}` without any.
     *
     * @var array<string, mixed>
     */
    protected $data;
    /**
     * Its buttons, in the order they were written.
     *
     * @var list<PushNotificationAction>
     */
    protected $actions;
    /**
     * Whether the person read it, on any of their devices.
     *
     * @var bool
     */
    protected $isRead;
    /**
     * @var string
     */
    protected $sentAt;
    /**
     * @var string
     */
    protected $expiresAt;
    /**
     * The message's id, `push_send_...`: that of the push it was saved by.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The message's id, `push_send_...`: that of the push it was saved by.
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
     * The title, in the language of `x-client-locale` when it was written in it.
     *
     * @return string
     */
    public function getTitle(): string
    {
        return $this->title;
    }
    /**
     * The title, in the language of `x-client-locale` when it was written in it.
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
     * The text, in the language of `x-client-locale` when it was written in it.
     *
     * @return string
     */
    public function getBody(): string
    {
        return $this->body;
    }
    /**
     * The text, in the language of `x-client-locale` when it was written in it.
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
     * The `https` address of its image; null without one.
     *
     * @return string|null
     */
    public function getImageUrl(): ?string
    {
        return $this->imageUrl;
    }
    /**
     * The `https` address of its image; null without one.
     *
     * @param string|null $imageUrl
     *
     * @return self
     */
    public function setImageUrl(?string $imageUrl): self
    {
        $this->initialized['imageUrl'] = true;
        $this->imageUrl = $imageUrl;
        return $this;
    }
    /**
     * What opening it leads to: a web address or one of the app's own. Null without one.
     *
     * @return string|null
     */
    public function getUrl(): ?string
    {
        return $this->url;
    }
    /**
     * What opening it leads to: a web address or one of the app's own. Null without one.
     *
     * @param string|null $url
     *
     * @return self
     */
    public function setUrl(?string $url): self
    {
        $this->initialized['url'] = true;
        $this->url = $url;
        return $this;
    }
    /**
     * Its custom data, as it was sent; `{}` without any.
     *
     * @return array<string, mixed>
     */
    public function getData(): iterable
    {
        return $this->data;
    }
    /**
     * Its custom data, as it was sent; `{}` without any.
     *
     * @param array<string, mixed> $data
     *
     * @return self
     */
    public function setData(iterable $data): self
    {
        $this->initialized['data'] = true;
        $this->data = $data;
        return $this;
    }
    /**
     * Its buttons, in the order they were written.
     *
     * @return list<PushNotificationAction>
     */
    public function getActions(): array
    {
        return $this->actions;
    }
    /**
     * Its buttons, in the order they were written.
     *
     * @param list<PushNotificationAction> $actions
     *
     * @return self
     */
    public function setActions(array $actions): self
    {
        $this->initialized['actions'] = true;
        $this->actions = $actions;
        return $this;
    }
    /**
     * Whether the person read it, on any of their devices.
     *
     * @return bool
     */
    public function getIsRead(): bool
    {
        return $this->isRead;
    }
    /**
     * Whether the person read it, on any of their devices.
     *
     * @param bool $isRead
     *
     * @return self
     */
    public function setIsRead(bool $isRead): self
    {
        $this->initialized['isRead'] = true;
        $this->isRead = $isRead;
        return $this;
    }
    /**
     * @return string
     */
    public function getSentAt(): string
    {
        return $this->sentAt;
    }
    /**
     * @param string $sentAt
     *
     * @return self
     */
    public function setSentAt(string $sentAt): self
    {
        $this->initialized['sentAt'] = true;
        $this->sentAt = $sentAt;
        return $this;
    }
    /**
     * @return string
     */
    public function getExpiresAt(): string
    {
        return $this->expiresAt;
    }
    /**
     * @param string $expiresAt
     *
     * @return self
     */
    public function setExpiresAt(string $expiresAt): self
    {
        $this->initialized['expiresAt'] = true;
        $this->expiresAt = $expiresAt;
        return $this;
    }
}