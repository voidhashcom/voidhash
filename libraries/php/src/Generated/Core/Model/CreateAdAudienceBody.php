<?php

namespace Voidhash\Generated\Core\Model;

class CreateAdAudienceBody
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
     * A live cohort of this project.
     *
     * @var string
     */
    protected $cohortId;
    /**
     * The connected Meta or Google Ads account id.
     *
     * @var string
     */
    protected $adAccountId;
    /**
     * Must be true to confirm acceptance of the provider's customer list terms and permission to share these people.
     *
     * @var bool
     */
    protected $hasAcceptedTerms;
    /**
     * Single-use Google Data Manager sign-in for this person and project. Omit for Meta.
     *
     * @var string|null
     */
    protected $authorizationId;
    /**
     * A live cohort of this project.
     *
     * @return string
     */
    public function getCohortId(): string
    {
        return $this->cohortId;
    }
    /**
     * A live cohort of this project.
     *
     * @param string $cohortId
     *
     * @return self
     */
    public function setCohortId(string $cohortId): self
    {
        $this->initialized['cohortId'] = true;
        $this->cohortId = $cohortId;
        return $this;
    }
    /**
     * The connected Meta or Google Ads account id.
     *
     * @return string
     */
    public function getAdAccountId(): string
    {
        return $this->adAccountId;
    }
    /**
     * The connected Meta or Google Ads account id.
     *
     * @param string $adAccountId
     *
     * @return self
     */
    public function setAdAccountId(string $adAccountId): self
    {
        $this->initialized['adAccountId'] = true;
        $this->adAccountId = $adAccountId;
        return $this;
    }
    /**
     * Must be true to confirm acceptance of the provider's customer list terms and permission to share these people.
     *
     * @return bool
     */
    public function getHasAcceptedTerms(): bool
    {
        return $this->hasAcceptedTerms;
    }
    /**
     * Must be true to confirm acceptance of the provider's customer list terms and permission to share these people.
     *
     * @param bool $hasAcceptedTerms
     *
     * @return self
     */
    public function setHasAcceptedTerms(bool $hasAcceptedTerms): self
    {
        $this->initialized['hasAcceptedTerms'] = true;
        $this->hasAcceptedTerms = $hasAcceptedTerms;
        return $this;
    }
    /**
     * Single-use Google Data Manager sign-in for this person and project. Omit for Meta.
     *
     * @return string|null
     */
    public function getAuthorizationId(): ?string
    {
        return $this->authorizationId;
    }
    /**
     * Single-use Google Data Manager sign-in for this person and project. Omit for Meta.
     *
     * @param string|null $authorizationId
     *
     * @return self
     */
    public function setAuthorizationId(?string $authorizationId): self
    {
        $this->initialized['authorizationId'] = true;
        $this->authorizationId = $authorizationId;
        return $this;
    }
}