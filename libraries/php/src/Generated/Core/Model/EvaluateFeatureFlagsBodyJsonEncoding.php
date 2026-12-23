<?php

namespace Voidhash\Generated\Core\Model;

class EvaluateFeatureFlagsBodyJsonEncoding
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
     * The keys of the flags to evaluate; absent or empty evaluates every flag of the project. Unknown keys are left out of the answer.
     *
     * @var list<string>|null
     */
    protected $flagKeys;
    /**
     * What the app knows of the person that Voidhash may not have stored yet, such as an answer they just gave. It decides which rules of flags and which audiences of A/B tests match in this evaluation, and nothing else.
     *
     * @var EvaluateFeatureFlagsBodyJsonEncodingContext|null
     */
    protected $context;
    /**
     * Whether the SDK reports reading a flag that an A/B test sets, by sending the flag's `exposure.token` as the `exposureToken` property of a `$feature_flag_read` event when the app reads that flag. When true, a test that counts people as they read its flags records nothing for this request and answers an `exposure` with each of them. When absent or false, and for every other test, the person is counted by this request.
     *
     * @var bool|null
     */
    protected $reportsExposure;
    /**
     * The device's attribution for targeting until the person's stored traits are available.
     *
     * @var SdkAttributionInput
     */
    protected $attribution;
    /**
     * The keys of the flags to evaluate; absent or empty evaluates every flag of the project. Unknown keys are left out of the answer.
     *
     * @return list<string>|null
     */
    public function getFlagKeys(): ?array
    {
        return $this->flagKeys;
    }
    /**
     * The keys of the flags to evaluate; absent or empty evaluates every flag of the project. Unknown keys are left out of the answer.
     *
     * @param list<string>|null $flagKeys
     *
     * @return self
     */
    public function setFlagKeys(?array $flagKeys): self
    {
        $this->initialized['flagKeys'] = true;
        $this->flagKeys = $flagKeys;
        return $this;
    }
    /**
     * What the app knows of the person that Voidhash may not have stored yet, such as an answer they just gave. It decides which rules of flags and which audiences of A/B tests match in this evaluation, and nothing else.
     *
     * @return EvaluateFeatureFlagsBodyJsonEncodingContext|null
     */
    public function getContext(): ?EvaluateFeatureFlagsBodyJsonEncodingContext
    {
        return $this->context;
    }
    /**
     * What the app knows of the person that Voidhash may not have stored yet, such as an answer they just gave. It decides which rules of flags and which audiences of A/B tests match in this evaluation, and nothing else.
     *
     * @param EvaluateFeatureFlagsBodyJsonEncodingContext|null $context
     *
     * @return self
     */
    public function setContext(?EvaluateFeatureFlagsBodyJsonEncodingContext $context): self
    {
        $this->initialized['context'] = true;
        $this->context = $context;
        return $this;
    }
    /**
     * Whether the SDK reports reading a flag that an A/B test sets, by sending the flag's `exposure.token` as the `exposureToken` property of a `$feature_flag_read` event when the app reads that flag. When true, a test that counts people as they read its flags records nothing for this request and answers an `exposure` with each of them. When absent or false, and for every other test, the person is counted by this request.
     *
     * @return bool|null
     */
    public function getReportsExposure(): ?bool
    {
        return $this->reportsExposure;
    }
    /**
     * Whether the SDK reports reading a flag that an A/B test sets, by sending the flag's `exposure.token` as the `exposureToken` property of a `$feature_flag_read` event when the app reads that flag. When true, a test that counts people as they read its flags records nothing for this request and answers an `exposure` with each of them. When absent or false, and for every other test, the person is counted by this request.
     *
     * @param bool|null $reportsExposure
     *
     * @return self
     */
    public function setReportsExposure(?bool $reportsExposure): self
    {
        $this->initialized['reportsExposure'] = true;
        $this->reportsExposure = $reportsExposure;
        return $this;
    }
    /**
     * The device's attribution for targeting until the person's stored traits are available.
     *
     * @return SdkAttributionInput
     */
    public function getAttribution(): SdkAttributionInput
    {
        return $this->attribution;
    }
    /**
     * The device's attribution for targeting until the person's stored traits are available.
     *
     * @param SdkAttributionInput $attribution
     *
     * @return self
     */
    public function setAttribution(SdkAttributionInput $attribution): self
    {
        $this->initialized['attribution'] = true;
        $this->attribution = $attribution;
        return $this;
    }
}