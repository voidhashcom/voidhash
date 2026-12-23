<?php

namespace Voidhash\Generated\Core\Model;

class SymbolFileJsonEncoding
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
     * The file's id, `sym_...`.
     *
     * @var string
     */
    protected $id;
    /**
     * The project it was uploaded to.
     *
     * @var string
     */
    protected $projectId;
    /**
     * What the file translates: scripts (`javascript`), native code for Apple platforms (`apple`) or names R8 shortened (`android`).
     *
     * @var string
     */
    protected $kind;
    /**
     * What it was made from: a script's path in the build, a binary with its architecture, or the mapping's file name.
     *
     * @var string
     */
    protected $name;
    /**
     * What the frames of a stack carry: a binary's UUID, the map id R8 writes, or a script's debug id, in lower case without dashes.
     *
     * @var string|null
     */
    protected $imageId;
    /**
     * The app version it belongs to.
     *
     * @var string|null
     */
    protected $appVersion;
    /**
     * The app's build number it belongs to.
     *
     * @var string|null
     */
    protected $appBuild;
    /**
     * The platform it belongs to: `ios`, `android`, `web` or `node`.
     *
     * @var string|null
     */
    protected $platform;
    /**
     * The over-the-air update it belongs to.
     *
     * @var string|null
     */
    protected $updateId;
    /**
     * Whether a script's name changes with its content, as with a hash in it, so its name alone finds it.
     *
     * @var bool
     */
    protected $isNameUnique;
    /**
     * Its size in bytes.
     *
     * @var int
     */
    protected $sizeBytes;
    /**
     * When it was uploaded, as an ISO 8601 timestamp.
     *
     * @var string
     */
    protected $createdAt;
    /**
     * When it is deleted unless it is uploaded again, as an ISO 8601 timestamp.
     *
     * @var string
     */
    protected $expiresAt;
    /**
     * The file's id, `sym_...`.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The file's id, `sym_...`.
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
     * The project it was uploaded to.
     *
     * @return string
     */
    public function getProjectId(): string
    {
        return $this->projectId;
    }
    /**
     * The project it was uploaded to.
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
     * What the file translates: scripts (`javascript`), native code for Apple platforms (`apple`) or names R8 shortened (`android`).
     *
     * @return string
     */
    public function getKind(): string
    {
        return $this->kind;
    }
    /**
     * What the file translates: scripts (`javascript`), native code for Apple platforms (`apple`) or names R8 shortened (`android`).
     *
     * @param string $kind
     *
     * @return self
     */
    public function setKind(string $kind): self
    {
        $this->initialized['kind'] = true;
        $this->kind = $kind;
        return $this;
    }
    /**
     * What it was made from: a script's path in the build, a binary with its architecture, or the mapping's file name.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * What it was made from: a script's path in the build, a binary with its architecture, or the mapping's file name.
     *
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
     * What the frames of a stack carry: a binary's UUID, the map id R8 writes, or a script's debug id, in lower case without dashes.
     *
     * @return string|null
     */
    public function getImageId(): ?string
    {
        return $this->imageId;
    }
    /**
     * What the frames of a stack carry: a binary's UUID, the map id R8 writes, or a script's debug id, in lower case without dashes.
     *
     * @param string|null $imageId
     *
     * @return self
     */
    public function setImageId(?string $imageId): self
    {
        $this->initialized['imageId'] = true;
        $this->imageId = $imageId;
        return $this;
    }
    /**
     * The app version it belongs to.
     *
     * @return string|null
     */
    public function getAppVersion(): ?string
    {
        return $this->appVersion;
    }
    /**
     * The app version it belongs to.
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
     * The app's build number it belongs to.
     *
     * @return string|null
     */
    public function getAppBuild(): ?string
    {
        return $this->appBuild;
    }
    /**
     * The app's build number it belongs to.
     *
     * @param string|null $appBuild
     *
     * @return self
     */
    public function setAppBuild(?string $appBuild): self
    {
        $this->initialized['appBuild'] = true;
        $this->appBuild = $appBuild;
        return $this;
    }
    /**
     * The platform it belongs to: `ios`, `android`, `web` or `node`.
     *
     * @return string|null
     */
    public function getPlatform(): ?string
    {
        return $this->platform;
    }
    /**
     * The platform it belongs to: `ios`, `android`, `web` or `node`.
     *
     * @param string|null $platform
     *
     * @return self
     */
    public function setPlatform(?string $platform): self
    {
        $this->initialized['platform'] = true;
        $this->platform = $platform;
        return $this;
    }
    /**
     * The over-the-air update it belongs to.
     *
     * @return string|null
     */
    public function getUpdateId(): ?string
    {
        return $this->updateId;
    }
    /**
     * The over-the-air update it belongs to.
     *
     * @param string|null $updateId
     *
     * @return self
     */
    public function setUpdateId(?string $updateId): self
    {
        $this->initialized['updateId'] = true;
        $this->updateId = $updateId;
        return $this;
    }
    /**
     * Whether a script's name changes with its content, as with a hash in it, so its name alone finds it.
     *
     * @return bool
     */
    public function getIsNameUnique(): bool
    {
        return $this->isNameUnique;
    }
    /**
     * Whether a script's name changes with its content, as with a hash in it, so its name alone finds it.
     *
     * @param bool $isNameUnique
     *
     * @return self
     */
    public function setIsNameUnique(bool $isNameUnique): self
    {
        $this->initialized['isNameUnique'] = true;
        $this->isNameUnique = $isNameUnique;
        return $this;
    }
    /**
     * Its size in bytes.
     *
     * @return int
     */
    public function getSizeBytes(): int
    {
        return $this->sizeBytes;
    }
    /**
     * Its size in bytes.
     *
     * @param int $sizeBytes
     *
     * @return self
     */
    public function setSizeBytes(int $sizeBytes): self
    {
        $this->initialized['sizeBytes'] = true;
        $this->sizeBytes = $sizeBytes;
        return $this;
    }
    /**
     * When it was uploaded, as an ISO 8601 timestamp.
     *
     * @return string
     */
    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }
    /**
     * When it was uploaded, as an ISO 8601 timestamp.
     *
     * @param string $createdAt
     *
     * @return self
     */
    public function setCreatedAt(string $createdAt): self
    {
        $this->initialized['createdAt'] = true;
        $this->createdAt = $createdAt;
        return $this;
    }
    /**
     * When it is deleted unless it is uploaded again, as an ISO 8601 timestamp.
     *
     * @return string
     */
    public function getExpiresAt(): string
    {
        return $this->expiresAt;
    }
    /**
     * When it is deleted unless it is uploaded again, as an ISO 8601 timestamp.
     *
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