<?php

namespace Voidhash\Generated\Core\Model;

class NewSymbolFileJsonEncoding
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
     * The SHA-256 of the file, in hexadecimal, which tells what is stored already.
     *
     * @var string
     */
    protected $contentHash;
    /**
     * Its exact size in bytes, up to 104857600 (100 MB). Storage takes no other.
     *
     * @var int
     */
    protected $sizeBytes;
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
     * @var bool|null
     */
    protected $isNameUnique;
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
     * The SHA-256 of the file, in hexadecimal, which tells what is stored already.
     *
     * @return string
     */
    public function getContentHash(): string
    {
        return $this->contentHash;
    }
    /**
     * The SHA-256 of the file, in hexadecimal, which tells what is stored already.
     *
     * @param string $contentHash
     *
     * @return self
     */
    public function setContentHash(string $contentHash): self
    {
        $this->initialized['contentHash'] = true;
        $this->contentHash = $contentHash;
        return $this;
    }
    /**
     * Its exact size in bytes, up to 104857600 (100 MB). Storage takes no other.
     *
     * @return int
     */
    public function getSizeBytes(): int
    {
        return $this->sizeBytes;
    }
    /**
     * Its exact size in bytes, up to 104857600 (100 MB). Storage takes no other.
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
     * @return bool|null
     */
    public function getIsNameUnique(): ?bool
    {
        return $this->isNameUnique;
    }
    /**
     * Whether a script's name changes with its content, as with a hash in it, so its name alone finds it.
     *
     * @param bool|null $isNameUnique
     *
     * @return self
     */
    public function setIsNameUnique(?bool $isNameUnique): self
    {
        $this->initialized['isNameUnique'] = true;
        $this->isNameUnique = $isNameUnique;
        return $this;
    }
}