<?php

namespace Voidhash\Generated\Core\Model;

class AppInstall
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
     * The install record id beginning with inst_.
     *
     * @var string
     */
    protected $id;
    /**
     * The project the settings belong to.
     *
     * @var string
     */
    protected $projectId;
    /**
     * The current person id, including installs recorded before a merge.
     *
     * @var string
     */
    protected $personId;
    /**
     * The installation UUID generated on first launch.
     *
     * @var string
     */
    protected $installId;
    /**
     * The app platform, ios or android.
     *
     * @var string
     */
    protected $platform;
    /**
     * Environment of the SDK key, production or test.
     *
     * @var string
     */
    protected $environment;
    /**
     * Whether a campaign won, Play found no campaign, or attribution is unavailable.
     *
     * @var string
     */
    protected $status;
    /**
     * First launch in ISO 8601 format, null for a previously installed app.
     *
     * @var string|null
     */
    protected $firstOpenedAt;
    /**
     * Latest reported app version, null if unknown.
     *
     * @var string|null
     */
    protected $appVersion;
    /**
     * Credited source, null without a winner.
     *
     * @var string|null
     */
    protected $source;
    /**
     * Credited ad network or null.
     *
     * @var string|null
     */
    protected $adNetwork;
    /**
     * Credited touch time in ISO 8601 format or null.
     *
     * @var string|null
     */
    protected $touchedAt;
    /**
     * ISO 8601 time the push service first reported the token gone, or null without an estimate. This can lag removal and misses people who never allowed push.
     *
     * @var string|null
     */
    protected $uninstalledAt;
    /**
     * Whether the store confirmed a redownload.
     *
     * @var bool
     */
    protected $isReinstall;
    /**
     * Timing warnings, which never disqualify an install.
     *
     * @var list<string>
     */
    protected $suspicions;
    /**
     * The install record id beginning with inst_.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The install record id beginning with inst_.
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
     * The project the settings belong to.
     *
     * @return string
     */
    public function getProjectId(): string
    {
        return $this->projectId;
    }
    /**
     * The project the settings belong to.
     *
     * @param string $projectId
     *
     * @return self
     */
    public function setProjectId(string $projectId): self
    {
        $this->initialized['projectId'] = true;
        $this->projectId = $projectId;
        return $this;
    }
    /**
     * The current person id, including installs recorded before a merge.
     *
     * @return string
     */
    public function getPersonId(): string
    {
        return $this->personId;
    }
    /**
     * The current person id, including installs recorded before a merge.
     *
     * @param string $personId
     *
     * @return self
     */
    public function setPersonId(string $personId): self
    {
        $this->initialized['personId'] = true;
        $this->personId = $personId;
        return $this;
    }
    /**
     * The installation UUID generated on first launch.
     *
     * @return string
     */
    public function getInstallId(): string
    {
        return $this->installId;
    }
    /**
     * The installation UUID generated on first launch.
     *
     * @param string $installId
     *
     * @return self
     */
    public function setInstallId(string $installId): self
    {
        $this->initialized['installId'] = true;
        $this->installId = $installId;
        return $this;
    }
    /**
     * The app platform, ios or android.
     *
     * @return string
     */
    public function getPlatform(): string
    {
        return $this->platform;
    }
    /**
     * The app platform, ios or android.
     *
     * @param string $platform
     *
     * @return self
     */
    public function setPlatform(string $platform): self
    {
        $this->initialized['platform'] = true;
        $this->platform = $platform;
        return $this;
    }
    /**
     * Environment of the SDK key, production or test.
     *
     * @return string
     */
    public function getEnvironment(): string
    {
        return $this->environment;
    }
    /**
     * Environment of the SDK key, production or test.
     *
     * @param string $environment
     *
     * @return self
     */
    public function setEnvironment(string $environment): self
    {
        $this->initialized['environment'] = true;
        $this->environment = $environment;
        return $this;
    }
    /**
     * Whether a campaign won, Play found no campaign, or attribution is unavailable.
     *
     * @return string
     */
    public function getStatus(): string
    {
        return $this->status;
    }
    /**
     * Whether a campaign won, Play found no campaign, or attribution is unavailable.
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
     * First launch in ISO 8601 format, null for a previously installed app.
     *
     * @return string|null
     */
    public function getFirstOpenedAt(): ?string
    {
        return $this->firstOpenedAt;
    }
    /**
     * First launch in ISO 8601 format, null for a previously installed app.
     *
     * @param string|null $firstOpenedAt
     *
     * @return self
     */
    public function setFirstOpenedAt(?string $firstOpenedAt): self
    {
        $this->initialized['firstOpenedAt'] = true;
        $this->firstOpenedAt = $firstOpenedAt;
        return $this;
    }
    /**
     * Latest reported app version, null if unknown.
     *
     * @return string|null
     */
    public function getAppVersion(): ?string
    {
        return $this->appVersion;
    }
    /**
     * Latest reported app version, null if unknown.
     *
     * @param string|null $appVersion
     *
     * @return self
     */
    public function setAppVersion(?string $appVersion): self
    {
        $this->initialized['appVersion'] = true;
        $this->appVersion = $appVersion;
        return $this;
    }
    /**
     * Credited source, null without a winner.
     *
     * @return string|null
     */
    public function getSource(): ?string
    {
        return $this->source;
    }
    /**
     * Credited source, null without a winner.
     *
     * @param string|null $source
     *
     * @return self
     */
    public function setSource(?string $source): self
    {
        $this->initialized['source'] = true;
        $this->source = $source;
        return $this;
    }
    /**
     * Credited ad network or null.
     *
     * @return string|null
     */
    public function getAdNetwork(): ?string
    {
        return $this->adNetwork;
    }
    /**
     * Credited ad network or null.
     *
     * @param string|null $adNetwork
     *
     * @return self
     */
    public function setAdNetwork(?string $adNetwork): self
    {
        $this->initialized['adNetwork'] = true;
        $this->adNetwork = $adNetwork;
        return $this;
    }
    /**
     * Credited touch time in ISO 8601 format or null.
     *
     * @return string|null
     */
    public function getTouchedAt(): ?string
    {
        return $this->touchedAt;
    }
    /**
     * Credited touch time in ISO 8601 format or null.
     *
     * @param string|null $touchedAt
     *
     * @return self
     */
    public function setTouchedAt(?string $touchedAt): self
    {
        $this->initialized['touchedAt'] = true;
        $this->touchedAt = $touchedAt;
        return $this;
    }
    /**
     * ISO 8601 time the push service first reported the token gone, or null without an estimate. This can lag removal and misses people who never allowed push.
     *
     * @return string|null
     */
    public function getUninstalledAt(): ?string
    {
        return $this->uninstalledAt;
    }
    /**
     * ISO 8601 time the push service first reported the token gone, or null without an estimate. This can lag removal and misses people who never allowed push.
     *
     * @param string|null $uninstalledAt
     *
     * @return self
     */
    public function setUninstalledAt(?string $uninstalledAt): self
    {
        $this->initialized['uninstalledAt'] = true;
        $this->uninstalledAt = $uninstalledAt;
        return $this;
    }
    /**
     * Whether the store confirmed a redownload.
     *
     * @return bool
     */
    public function getIsReinstall(): bool
    {
        return $this->isReinstall;
    }
    /**
     * Whether the store confirmed a redownload.
     *
     * @param bool $isReinstall
     *
     * @return self
     */
    public function setIsReinstall(bool $isReinstall): self
    {
        $this->initialized['isReinstall'] = true;
        $this->isReinstall = $isReinstall;
        return $this;
    }
    /**
     * Timing warnings, which never disqualify an install.
     *
     * @return list<string>
     */
    public function getSuspicions(): array
    {
        return $this->suspicions;
    }
    /**
     * Timing warnings, which never disqualify an install.
     *
     * @param list<string> $suspicions
     *
     * @return self
     */
    public function setSuspicions(array $suspicions): self
    {
        $this->initialized['suspicions'] = true;
        $this->suspicions = $suspicions;
        return $this;
    }
}