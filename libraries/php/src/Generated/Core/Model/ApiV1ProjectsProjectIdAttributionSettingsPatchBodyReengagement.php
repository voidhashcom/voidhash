<?php

namespace Voidhash\Generated\Core\Model;

class ApiV1ProjectsProjectIdAttributionSettingsPatchBodyReengagement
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
     * Days for which trials and purchases are credited to a link that brought someone back to the app, 1 to 90. 30 by default.
     *
     * @var int|null
     */
    protected $windowDays;
    /**
     * Do not count someone who used the app within this many days, 1 to 365, as brought back. Null, the default, counts everyone who already had the app.
     *
     * @var int|null
     */
    protected $ignoreActiveWithinDays;
    /**
     * Days for which trials and purchases are credited to a link that brought someone back to the app, 1 to 90. 30 by default.
     *
     * @return int|null
     */
    public function getWindowDays(): ?int
    {
        return $this->windowDays;
    }
    /**
     * Days for which trials and purchases are credited to a link that brought someone back to the app, 1 to 90. 30 by default.
     *
     * @param int|null $windowDays
     *
     * @return self
     */
    public function setWindowDays(?int $windowDays): self
    {
        $this->initialized['windowDays'] = true;
        $this->windowDays = $windowDays;
        return $this;
    }
    /**
     * Do not count someone who used the app within this many days, 1 to 365, as brought back. Null, the default, counts everyone who already had the app.
     *
     * @return int|null
     */
    public function getIgnoreActiveWithinDays(): ?int
    {
        return $this->ignoreActiveWithinDays;
    }
    /**
     * Do not count someone who used the app within this many days, 1 to 365, as brought back. Null, the default, counts everyone who already had the app.
     *
     * @param int|null $ignoreActiveWithinDays
     *
     * @return self
     */
    public function setIgnoreActiveWithinDays(?int $ignoreActiveWithinDays): self
    {
        $this->initialized['ignoreActiveWithinDays'] = true;
        $this->ignoreActiveWithinDays = $ignoreActiveWithinDays;
        return $this;
    }
}