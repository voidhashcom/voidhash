<?php

namespace Voidhash\Generated\Core\Model;

class AppInstallDebugSourcesItem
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
     * The source the SDK asked.
     *
     * @var string
     */
    protected $source;
    /**
     * Reported evidence in SDK field names, excluding identifiers, tokens and encrypted referrers.
     *
     * @var array<string, mixed>
     */
    protected $answer;
    /**
     * Why this answer won or lost, such as credited, outside_window or click_preferred.
     *
     * @var string
     */
    protected $reason;
    /**
     * The source the SDK asked.
     *
     * @return string
     */
    public function getSource(): string
    {
        return $this->source;
    }
    /**
     * The source the SDK asked.
     *
     * @param string $source
     *
     * @return self
     */
    public function setSource(string $source): self
    {
        $this->initialized['source'] = true;
        $this->source = $source;
        return $this;
    }
    /**
     * Reported evidence in SDK field names, excluding identifiers, tokens and encrypted referrers.
     *
     * @return array<string, mixed>
     */
    public function getAnswer(): iterable
    {
        return $this->answer;
    }
    /**
     * Reported evidence in SDK field names, excluding identifiers, tokens and encrypted referrers.
     *
     * @param array<string, mixed> $answer
     *
     * @return self
     */
    public function setAnswer(iterable $answer): self
    {
        $this->initialized['answer'] = true;
        $this->answer = $answer;
        return $this;
    }
    /**
     * Why this answer won or lost, such as credited, outside_window or click_preferred.
     *
     * @return string
     */
    public function getReason(): string
    {
        return $this->reason;
    }
    /**
     * Why this answer won or lost, such as credited, outside_window or click_preferred.
     *
     * @param string $reason
     *
     * @return self
     */
    public function setReason(string $reason): self
    {
        $this->initialized['reason'] = true;
        $this->reason = $reason;
        return $this;
    }
}