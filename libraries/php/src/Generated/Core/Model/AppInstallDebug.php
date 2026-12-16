<?php

namespace Voidhash\Generated\Core\Model;

class AppInstallDebug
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
     * An app installation reported by the SDK.
     *
     * @var AppInstall
     */
    protected $install;
    /**
     * Each reported answer with the server's decision.
     *
     * @var list<AppInstallDebugSourcesItem>
     */
    protected $sources;
    /**
     * An app installation reported by the SDK.
     *
     * @return AppInstall
     */
    public function getInstall(): AppInstall
    {
        return $this->install;
    }
    /**
     * An app installation reported by the SDK.
     *
     * @param AppInstall $install
     *
     * @return self
     */
    public function setInstall(AppInstall $install): self
    {
        $this->initialized['install'] = true;
        $this->install = $install;
        return $this;
    }
    /**
     * Each reported answer with the server's decision.
     *
     * @return list<AppInstallDebugSourcesItem>
     */
    public function getSources(): array
    {
        return $this->sources;
    }
    /**
     * Each reported answer with the server's decision.
     *
     * @param list<AppInstallDebugSourcesItem> $sources
     *
     * @return self
     */
    public function setSources(array $sources): self
    {
        $this->initialized['sources'] = true;
        $this->sources = $sources;
        return $this;
    }
}