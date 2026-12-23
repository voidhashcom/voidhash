<?php

namespace Voidhash\Generated\Core\Model;

class SdkFeatureFlagExposure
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
     * Opaque; the same for as long as the same test gives the person the same variant. An app needs to report it once per person.
     *
     * @var string
     */
    protected $id;
    /**
     * Opaque; send it unchanged as the `exposureToken` property of a `$feature_flag_read` event, dated when the app read the flag. Sending it again, later or offline is safe: the person is counted once, at their first read. It expires 30 days after the answer.
     *
     * @var string
     */
    protected $token;
    /**
     * Opaque; the same for as long as the same test gives the person the same variant. An app needs to report it once per person.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * Opaque; the same for as long as the same test gives the person the same variant. An app needs to report it once per person.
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
     * Opaque; send it unchanged as the `exposureToken` property of a `$feature_flag_read` event, dated when the app read the flag. Sending it again, later or offline is safe: the person is counted once, at their first read. It expires 30 days after the answer.
     *
     * @return string
     */
    public function getToken(): string
    {
        return $this->token;
    }
    /**
     * Opaque; send it unchanged as the `exposureToken` property of a `$feature_flag_read` event, dated when the app read the flag. Sending it again, later or offline is safe: the person is counted once, at their first read. It expires 30 days after the answer.
     *
     * @param string $token
     *
     * @return self
     */
    public function setToken(string $token): self
    {
        $this->initialized['token'] = true;
        $this->token = $token;
        return $this;
    }
}