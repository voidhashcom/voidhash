<?php

namespace Voidhash\Generated\Core\Model;

class PersonImport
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
     * The import's id, `person_import_...`.
     *
     * @var string
     */
    protected $id;
    /**
     * The project the people are imported into.
     *
     * @var string
     */
    protected $projectId;
    /**
     * `uploading` while it takes rows, `running` once concluded until every row is applied, then `completed`; `failed` when Voidhash could not write some rows or kept failing (see `lastError`; retry it), or `canceled`.
     *
     * @var string
     */
    protected $status;
    /**
     * `fill` writes only what a person lacks: their traits, email and name are never replaced. `overwrite` replaces older values with the file's, and loses to anything written after the import was started.
     *
     * @var string
     */
    protected $mode;
    /**
     * The name of the file the rows come from, as given when the import started.
     *
     * @var string|null
     */
    protected $fileName;
    /**
     * How a client recognizes the same file when it continues an upload: `v1:<size in bytes>:<sha256 hex>` of the file's first and last MiB.
     *
     * @var string|null
     */
    protected $fileFingerprint;
    /**
     * How a client recognizes the same mapping of the file's columns when it continues an upload, as the client gave it when the import started; null without one.
     *
     * @var string|null
     */
    protected $mappingFingerprint;
    /**
     * Every line of the file up to this one was sent or deliberately left out; an interrupted upload continues with the line after it.
     *
     * @var int
     */
    protected $uploadedThroughRow;
    /**
     * The import's rows, by what became of them. Rows not yet applied are in none.
     *
     * @var PersonImportCounts
     */
    protected $counts;
    /**
     * Why the import failed, or the latest trouble while it runs and retries on its own; null without one.
     *
     * @var string|null
     */
    protected $lastError;
    /**
     * When the import was started, as an ISO 8601 timestamp.
     *
     * @var string
     */
    protected $requestedAt;
    /**
     * When the upload was concluded, as an ISO 8601 timestamp; null while uploading.
     *
     * @var string|null
     */
    protected $concludedAt;
    /**
     * When the import completed, failed or was canceled, as an ISO 8601 timestamp; null while it is open.
     *
     * @var string|null
     */
    protected $completedAt;
    /**
     * The import's id, `person_import_...`.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The import's id, `person_import_...`.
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
     * The project the people are imported into.
     *
     * @return string
     */
    public function getProjectId(): string
    {
        return $this->projectId;
    }
    /**
     * The project the people are imported into.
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
     * `uploading` while it takes rows, `running` once concluded until every row is applied, then `completed`; `failed` when Voidhash could not write some rows or kept failing (see `lastError`; retry it), or `canceled`.
     *
     * @return string
     */
    public function getStatus(): string
    {
        return $this->status;
    }
    /**
     * `uploading` while it takes rows, `running` once concluded until every row is applied, then `completed`; `failed` when Voidhash could not write some rows or kept failing (see `lastError`; retry it), or `canceled`.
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
     * `fill` writes only what a person lacks: their traits, email and name are never replaced. `overwrite` replaces older values with the file's, and loses to anything written after the import was started.
     *
     * @return string
     */
    public function getMode(): string
    {
        return $this->mode;
    }
    /**
     * `fill` writes only what a person lacks: their traits, email and name are never replaced. `overwrite` replaces older values with the file's, and loses to anything written after the import was started.
     *
     * @param string $mode
     *
     * @return self
     */
    public function setMode(string $mode): self
    {
        $this->initialized['mode'] = true;
        $this->mode = $mode;
        return $this;
    }
    /**
     * The name of the file the rows come from, as given when the import started.
     *
     * @return string|null
     */
    public function getFileName(): ?string
    {
        return $this->fileName;
    }
    /**
     * The name of the file the rows come from, as given when the import started.
     *
     * @param string|null $fileName
     *
     * @return self
     */
    public function setFileName(?string $fileName): self
    {
        $this->initialized['fileName'] = true;
        $this->fileName = $fileName;
        return $this;
    }
    /**
     * How a client recognizes the same file when it continues an upload: `v1:<size in bytes>:<sha256 hex>` of the file's first and last MiB.
     *
     * @return string|null
     */
    public function getFileFingerprint(): ?string
    {
        return $this->fileFingerprint;
    }
    /**
     * How a client recognizes the same file when it continues an upload: `v1:<size in bytes>:<sha256 hex>` of the file's first and last MiB.
     *
     * @param string|null $fileFingerprint
     *
     * @return self
     */
    public function setFileFingerprint(?string $fileFingerprint): self
    {
        $this->initialized['fileFingerprint'] = true;
        $this->fileFingerprint = $fileFingerprint;
        return $this;
    }
    /**
     * How a client recognizes the same mapping of the file's columns when it continues an upload, as the client gave it when the import started; null without one.
     *
     * @return string|null
     */
    public function getMappingFingerprint(): ?string
    {
        return $this->mappingFingerprint;
    }
    /**
     * How a client recognizes the same mapping of the file's columns when it continues an upload, as the client gave it when the import started; null without one.
     *
     * @param string|null $mappingFingerprint
     *
     * @return self
     */
    public function setMappingFingerprint(?string $mappingFingerprint): self
    {
        $this->initialized['mappingFingerprint'] = true;
        $this->mappingFingerprint = $mappingFingerprint;
        return $this;
    }
    /**
     * Every line of the file up to this one was sent or deliberately left out; an interrupted upload continues with the line after it.
     *
     * @return int
     */
    public function getUploadedThroughRow(): int
    {
        return $this->uploadedThroughRow;
    }
    /**
     * Every line of the file up to this one was sent or deliberately left out; an interrupted upload continues with the line after it.
     *
     * @param int $uploadedThroughRow
     *
     * @return self
     */
    public function setUploadedThroughRow(int $uploadedThroughRow): self
    {
        $this->initialized['uploadedThroughRow'] = true;
        $this->uploadedThroughRow = $uploadedThroughRow;
        return $this;
    }
    /**
     * The import's rows, by what became of them. Rows not yet applied are in none.
     *
     * @return PersonImportCounts
     */
    public function getCounts(): PersonImportCounts
    {
        return $this->counts;
    }
    /**
     * The import's rows, by what became of them. Rows not yet applied are in none.
     *
     * @param PersonImportCounts $counts
     *
     * @return self
     */
    public function setCounts(PersonImportCounts $counts): self
    {
        $this->initialized['counts'] = true;
        $this->counts = $counts;
        return $this;
    }
    /**
     * Why the import failed, or the latest trouble while it runs and retries on its own; null without one.
     *
     * @return string|null
     */
    public function getLastError(): ?string
    {
        return $this->lastError;
    }
    /**
     * Why the import failed, or the latest trouble while it runs and retries on its own; null without one.
     *
     * @param string|null $lastError
     *
     * @return self
     */
    public function setLastError(?string $lastError): self
    {
        $this->initialized['lastError'] = true;
        $this->lastError = $lastError;
        return $this;
    }
    /**
     * When the import was started, as an ISO 8601 timestamp.
     *
     * @return string
     */
    public function getRequestedAt(): string
    {
        return $this->requestedAt;
    }
    /**
     * When the import was started, as an ISO 8601 timestamp.
     *
     * @param string $requestedAt
     *
     * @return self
     */
    public function setRequestedAt(string $requestedAt): self
    {
        $this->initialized['requestedAt'] = true;
        $this->requestedAt = $requestedAt;
        return $this;
    }
    /**
     * When the upload was concluded, as an ISO 8601 timestamp; null while uploading.
     *
     * @return string|null
     */
    public function getConcludedAt(): ?string
    {
        return $this->concludedAt;
    }
    /**
     * When the upload was concluded, as an ISO 8601 timestamp; null while uploading.
     *
     * @param string|null $concludedAt
     *
     * @return self
     */
    public function setConcludedAt(?string $concludedAt): self
    {
        $this->initialized['concludedAt'] = true;
        $this->concludedAt = $concludedAt;
        return $this;
    }
    /**
     * When the import completed, failed or was canceled, as an ISO 8601 timestamp; null while it is open.
     *
     * @return string|null
     */
    public function getCompletedAt(): ?string
    {
        return $this->completedAt;
    }
    /**
     * When the import completed, failed or was canceled, as an ISO 8601 timestamp; null while it is open.
     *
     * @param string|null $completedAt
     *
     * @return self
     */
    public function setCompletedAt(?string $completedAt): self
    {
        $this->initialized['completedAt'] = true;
        $this->completedAt = $completedAt;
        return $this;
    }
}