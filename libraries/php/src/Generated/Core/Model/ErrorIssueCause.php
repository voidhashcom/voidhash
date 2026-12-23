<?php

namespace Voidhash\Generated\Core\Model;

class ErrorIssueCause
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
     * The cause's type.
     *
     * @var string
     */
    protected $type;
    /**
     * The cause's message.
     *
     * @var string
     */
    protected $message;
    /**
     * The cause's stack, innermost call first.
     *
     * @var list<ErrorIssueFrame>
     */
    protected $frames;
    /**
     * The cause's type.
     *
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }
    /**
     * The cause's type.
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
     * The cause's message.
     *
     * @return string
     */
    public function getMessage(): string
    {
        return $this->message;
    }
    /**
     * The cause's message.
     *
     * @param string $message
     *
     * @return self
     */
    public function setMessage(string $message): self
    {
        $this->initialized['message'] = true;
        $this->message = $message;
        return $this;
    }
    /**
     * The cause's stack, innermost call first.
     *
     * @return list<ErrorIssueFrame>
     */
    public function getFrames(): array
    {
        return $this->frames;
    }
    /**
     * The cause's stack, innermost call first.
     *
     * @param list<ErrorIssueFrame> $frames
     *
     * @return self
     */
    public function setFrames(array $frames): self
    {
        $this->initialized['frames'] = true;
        $this->frames = $frames;
        return $this;
    }
}