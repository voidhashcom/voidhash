<?php

namespace Voidhash\Generated\Core\Model;

class SdkFlowPreviewDeliveryActionsItem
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
     * @var string
     */
    protected $name;
    /**
     * @var list<SdkFlowPreviewDeliveryActionsItemReplyItem>
     */
    protected $reply;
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
     * @return list<SdkFlowPreviewDeliveryActionsItemReplyItem>
     */
    public function getReply(): array
    {
        return $this->reply;
    }
    /**
     * @param list<SdkFlowPreviewDeliveryActionsItemReplyItem> $reply
     *
     * @return self
     */
    public function setReply(array $reply): self
    {
        $this->initialized['reply'] = true;
        $this->reply = $reply;
        return $this;
    }
}