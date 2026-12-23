<?php

namespace Voidhash\Generated\Core\Model;

class UpdateErrorIssueBodyJsonEncoding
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
     * What was decided about the error: `open` until someone decides; `resolved`, which opens again by itself when a newer version of the app has the error; or `ignored`, which stays until someone changes it.
     *
     * @var string
     */
    protected $status;
    /**
     * With `resolved`, the app version that fixes it: only a newer one that has it opens it again. Without it, the newest version that had it so far.
     *
     * @var string|null
     */
    protected $version;
    /**
     * What was decided about the error: `open` until someone decides; `resolved`, which opens again by itself when a newer version of the app has the error; or `ignored`, which stays until someone changes it.
     *
     * @return string
     */
    public function getStatus(): string
    {
        return $this->status;
    }
    /**
     * What was decided about the error: `open` until someone decides; `resolved`, which opens again by itself when a newer version of the app has the error; or `ignored`, which stays until someone changes it.
     *
     * @param string $status
     *
     * @return self
     */
    public function setStatus(string $status): self
    {
        $this->initialized['status'] = true;
        $this->status = $status;
        return $this;
    }
    /**
     * With `resolved`, the app version that fixes it: only a newer one that has it opens it again. Without it, the newest version that had it so far.
     *
     * @return string|null
     */
    public function getVersion(): ?string
    {
        return $this->version;
    }
    /**
     * With `resolved`, the app version that fixes it: only a newer one that has it opens it again. Without it, the newest version that had it so far.
     *
     * @param string|null $version
     *
     * @return self
     */
    public function setVersion(?string $version): self
    {
        $this->initialized['version'] = true;
        $this->version = $version;
        return $this;
    }
}