<?php

namespace Voidhash\Generated\Core\Model;

class SdkLinkOpenResult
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
     * @var Objects9
     */
    protected $reengagement;
    /**
     * @return Objects9
     */
    public function getReengagement(): Objects9
    {
        return $this->reengagement;
    }
    /**
     * @param Objects9 $reengagement
     *
     * @return self
     */
    public function setReengagement(Objects9 $reengagement): self
    {
        $this->initialized['reengagement'] = true;
        $this->reengagement = $reengagement;
        return $this;
    }
}