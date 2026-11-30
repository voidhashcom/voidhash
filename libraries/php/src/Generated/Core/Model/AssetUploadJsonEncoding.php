<?php

namespace Voidhash\Generated\Core\Model;

class AssetUploadJsonEncoding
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
     * The upload's id, `upload_...`, which creating the asset takes.
     *
     * @var string
     */
    protected $id;
    /**
     * Where to send the file's bytes, as the body of a `PUT` request. The URL carries its own short-lived permission: send no Voidhash credential to it, and keep it to yourself.
     *
     * @var string
     */
    protected $url;
    /**
     * The headers to send, exactly as they are, besides `content-length`, which must be the size given.
     *
     * @var array<string, string>
     */
    protected $headers;
    /**
     * When the URL stops working, as an ISO 8601 timestamp.
     *
     * @var string
     */
    protected $expiresAt;
    /**
     * The upload's id, `upload_...`, which creating the asset takes.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The upload's id, `upload_...`, which creating the asset takes.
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
     * Where to send the file's bytes, as the body of a `PUT` request. The URL carries its own short-lived permission: send no Voidhash credential to it, and keep it to yourself.
     *
     * @return string
     */
    public function getUrl(): string
    {
        return $this->url;
    }
    /**
     * Where to send the file's bytes, as the body of a `PUT` request. The URL carries its own short-lived permission: send no Voidhash credential to it, and keep it to yourself.
     *
     * @param string $url
     *
     * @return self
     */
    public function setUrl(string $url): self
    {
        $this->initialized['url'] = true;
        $this->url = $url;
        return $this;
    }
    /**
     * The headers to send, exactly as they are, besides `content-length`, which must be the size given.
     *
     * @return array<string, string>
     */
    public function getHeaders(): iterable
    {
        return $this->headers;
    }
    /**
     * The headers to send, exactly as they are, besides `content-length`, which must be the size given.
     *
     * @param array<string, string> $headers
     *
     * @return self
     */
    public function setHeaders(iterable $headers): self
    {
        $this->initialized['headers'] = true;
        $this->headers = $headers;
        return $this;
    }
    /**
     * When the URL stops working, as an ISO 8601 timestamp.
     *
     * @return string
     */
    public function getExpiresAt(): string
    {
        return $this->expiresAt;
    }
    /**
     * When the URL stops working, as an ISO 8601 timestamp.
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