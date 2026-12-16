<?php

namespace Voidhash\Generated\Core\Model;

class ApiV1ProjectsProjectIdAdConversionDestinationsDestinationIdTestPostBody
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
     * Meta's test code of up to 64 letters, digits, underscores or hyphens.
     *
     * @var string
     */
    protected $testEventCode;
    /**
     * Meta's test code of up to 64 letters, digits, underscores or hyphens.
     *
     * @return string
     */
    public function getTestEventCode(): string
    {
        return $this->testEventCode;
    }
    /**
     * Meta's test code of up to 64 letters, digits, underscores or hyphens.
     *
     * @param string $testEventCode
     *
     * @return self
     */
    public function setTestEventCode(string $testEventCode): self
    {
        $this->initialized['testEventCode'] = true;
        $this->testEventCode = $testEventCode;
        return $this;
    }
}