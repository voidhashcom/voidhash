<?php

namespace Voidhash\Generated\Core\Model;

class FlowBuildJsonEncoding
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
     * The build's id, `pw_build_...`.
     *
     * @var string
     */
    protected $id;
    /**
     * The flow the build is of, `pw_...`.
     *
     * @var string
     */
    protected $flowId;
    /**
     * The build's number, counting the flow's builds from 1.
     *
     * @var int
     */
    protected $number;
    /**
     * How far the build got: `building` while it compiles, then `ready` to deploy or `failed`.
     *
     * @var string
     */
    protected $status;
    /**
     * The version of the flow's design that was built; null for builds made before it was recorded.
     *
     * @var int|null
     */
    protected $documentVersion;
    /**
     * Whether the build was made while the flow's `isHardPaywall` was on; null for builds made before it was recorded.
     *
     * @var bool|null
     */
    protected $isHardPaywall;
    /**
     * Whether this is the flow's build deployed to production, the one end users see.
     *
     * @var bool
     */
    protected $isDeployed;
    /**
     * When the build was last deployed to production, as an ISO 8601 timestamp; null when it never was.
     *
     * @var string|null
     */
    protected $deployedAt;
    /**
     * Whether this is the build apps using a test key are shown: the one deployed to test alone, or the production build while test follows production.
     *
     * @var bool
     */
    protected $isDeployedInTest;
    /**
     * When the build last became the one apps using a test key are shown, as an ISO 8601 timestamp; null when it never was.
     *
     * @var string|null
     */
    protected $deployedToTestAt;
    /**
     * The compiled flow a ready build produced, as apps download it.
     *
     * @var FlowPackage
     */
    protected $flowPackage;
    /**
     * Each arm of a running or paused experiment that shows the flow, in each environment, with the build it keeps there; the same for every build of the flow. Deploying a build changes none of them: an arm keeps the build it started with until it is deployed another one (`experiments.deployVariant`). An arm with `keptBuildNumber` null shows the deployed build.
     *
     * @var list<FlowBuildTestArm>
     */
    protected $testArms;
    /**
     * Whether the build is permanently withdrawn in production and test. Apps receive an eligible earlier build or no flow.
     *
     * @var bool
     */
    protected $isWithdrawn;
    /**
     * When the build was withdrawn, as an ISO 8601 timestamp; null when it is not withdrawn.
     *
     * @var string|null
     */
    protected $withdrawnAt;
    /**
     * Why a build failed.
     *
     * @var FlowBuildFailure
     */
    protected $failure;
    /**
     * The languages of the design a ready build shows partly untranslated, at most 50: texts without a translation show the design's own language. Never a reason a build fails or a deploy is refused. Empty when every language is translated, while building, for a failed build, and for builds made before this was recorded.
     *
     * @var list<FlowBuildMissingTranslation>
     */
    protected $missingTranslations;
    /**
     * What a ready build warns of, though it deploys. Some are about the design as built, such as text cut at a large text size, characters a font lacks or a screen nothing leads to. The others are about the stores as they are now: `product-not-in-store`, a product it sells that has no store product in the App Store or Google Play while the project sells there; `product-one-environment`, one linked there for production or test only; `product-no-base-plan`, one whose Google Play link names no base plan; `offer-not-in-store`, an offer it shows that is not linked there; `no-store-connected`, a project with no App Store or Google Play connection turned on; and `store-connections-failing`, a project whose store connections all fail their connection check. Empty when there is nothing to warn of, while building, and for a failed build.
     *
     * @var list<FlowBuildWarning>
     */
    protected $warnings;
    /**
     * Everything the built flow does outside itself: what it sells, the links it opens, the permissions it asks for, and what it asks of the app, sends and records. Read it before deploying. Null for a build that is not ready, and for builds made before this was recorded.
     *
     * @var list<FlowBuildCapability>|null
     */
    protected $capabilities;
    /**
     * The team member who started the build, `user_...`; null when they no longer exist.
     *
     * @var string|null
     */
    protected $createdByUserId;
    /**
     * When the build was started, as an ISO 8601 timestamp.
     *
     * @var string
     */
    protected $createdAt;
    /**
     * When the build became `ready` or `failed`, as an ISO 8601 timestamp; null while it is `building`.
     *
     * @var string|null
     */
    protected $finishedAt;
    /**
     * The build's id, `pw_build_...`.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The build's id, `pw_build_...`.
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
     * The flow the build is of, `pw_...`.
     *
     * @return string
     */
    public function getFlowId(): string
    {
        return $this->flowId;
    }
    /**
     * The flow the build is of, `pw_...`.
     *
     * @param string $flowId
     *
     * @return self
     */
    public function setFlowId(string $flowId): self
    {
        $this->initialized['flowId'] = true;
        $this->flowId = $flowId;
        return $this;
    }
    /**
     * The build's number, counting the flow's builds from 1.
     *
     * @return int
     */
    public function getNumber(): int
    {
        return $this->number;
    }
    /**
     * The build's number, counting the flow's builds from 1.
     *
     * @param int $number
     *
     * @return self
     */
    public function setNumber(int $number): self
    {
        $this->initialized['number'] = true;
        $this->number = $number;
        return $this;
    }
    /**
     * How far the build got: `building` while it compiles, then `ready` to deploy or `failed`.
     *
     * @return string
     */
    public function getStatus(): string
    {
        return $this->status;
    }
    /**
     * How far the build got: `building` while it compiles, then `ready` to deploy or `failed`.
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
     * The version of the flow's design that was built; null for builds made before it was recorded.
     *
     * @return int|null
     */
    public function getDocumentVersion(): ?int
    {
        return $this->documentVersion;
    }
    /**
     * The version of the flow's design that was built; null for builds made before it was recorded.
     *
     * @param int|null $documentVersion
     *
     * @return self
     */
    public function setDocumentVersion(?int $documentVersion): self
    {
        $this->initialized['documentVersion'] = true;
        $this->documentVersion = $documentVersion;
        return $this;
    }
    /**
     * Whether the build was made while the flow's `isHardPaywall` was on; null for builds made before it was recorded.
     *
     * @return bool|null
     */
    public function getIsHardPaywall(): ?bool
    {
        return $this->isHardPaywall;
    }
    /**
     * Whether the build was made while the flow's `isHardPaywall` was on; null for builds made before it was recorded.
     *
     * @param bool|null $isHardPaywall
     *
     * @return self
     */
    public function setIsHardPaywall(?bool $isHardPaywall): self
    {
        $this->initialized['isHardPaywall'] = true;
        $this->isHardPaywall = $isHardPaywall;
        return $this;
    }
    /**
     * Whether this is the flow's build deployed to production, the one end users see.
     *
     * @return bool
     */
    public function getIsDeployed(): bool
    {
        return $this->isDeployed;
    }
    /**
     * Whether this is the flow's build deployed to production, the one end users see.
     *
     * @param bool $isDeployed
     *
     * @return self
     */
    public function setIsDeployed(bool $isDeployed): self
    {
        $this->initialized['isDeployed'] = true;
        $this->isDeployed = $isDeployed;
        return $this;
    }
    /**
     * When the build was last deployed to production, as an ISO 8601 timestamp; null when it never was.
     *
     * @return string|null
     */
    public function getDeployedAt(): ?string
    {
        return $this->deployedAt;
    }
    /**
     * When the build was last deployed to production, as an ISO 8601 timestamp; null when it never was.
     *
     * @param string|null $deployedAt
     *
     * @return self
     */
    public function setDeployedAt(?string $deployedAt): self
    {
        $this->initialized['deployedAt'] = true;
        $this->deployedAt = $deployedAt;
        return $this;
    }
    /**
     * Whether this is the build apps using a test key are shown: the one deployed to test alone, or the production build while test follows production.
     *
     * @return bool
     */
    public function getIsDeployedInTest(): bool
    {
        return $this->isDeployedInTest;
    }
    /**
     * Whether this is the build apps using a test key are shown: the one deployed to test alone, or the production build while test follows production.
     *
     * @param bool $isDeployedInTest
     *
     * @return self
     */
    public function setIsDeployedInTest(bool $isDeployedInTest): self
    {
        $this->initialized['isDeployedInTest'] = true;
        $this->isDeployedInTest = $isDeployedInTest;
        return $this;
    }
    /**
     * When the build last became the one apps using a test key are shown, as an ISO 8601 timestamp; null when it never was.
     *
     * @return string|null
     */
    public function getDeployedToTestAt(): ?string
    {
        return $this->deployedToTestAt;
    }
    /**
     * When the build last became the one apps using a test key are shown, as an ISO 8601 timestamp; null when it never was.
     *
     * @param string|null $deployedToTestAt
     *
     * @return self
     */
    public function setDeployedToTestAt(?string $deployedToTestAt): self
    {
        $this->initialized['deployedToTestAt'] = true;
        $this->deployedToTestAt = $deployedToTestAt;
        return $this;
    }
    /**
     * The compiled flow a ready build produced, as apps download it.
     *
     * @return FlowPackage
     */
    public function getFlowPackage(): FlowPackage
    {
        return $this->flowPackage;
    }
    /**
     * The compiled flow a ready build produced, as apps download it.
     *
     * @param FlowPackage $flowPackage
     *
     * @return self
     */
    public function setFlowPackage(FlowPackage $flowPackage): self
    {
        $this->initialized['flowPackage'] = true;
        $this->flowPackage = $flowPackage;
        return $this;
    }
    /**
     * Each arm of a running or paused experiment that shows the flow, in each environment, with the build it keeps there; the same for every build of the flow. Deploying a build changes none of them: an arm keeps the build it started with until it is deployed another one (`experiments.deployVariant`). An arm with `keptBuildNumber` null shows the deployed build.
     *
     * @return list<FlowBuildTestArm>
     */
    public function getTestArms(): array
    {
        return $this->testArms;
    }
    /**
     * Each arm of a running or paused experiment that shows the flow, in each environment, with the build it keeps there; the same for every build of the flow. Deploying a build changes none of them: an arm keeps the build it started with until it is deployed another one (`experiments.deployVariant`). An arm with `keptBuildNumber` null shows the deployed build.
     *
     * @param list<FlowBuildTestArm> $testArms
     *
     * @return self
     */
    public function setTestArms(array $testArms): self
    {
        $this->initialized['testArms'] = true;
        $this->testArms = $testArms;
        return $this;
    }
    /**
     * Whether the build is permanently withdrawn in production and test. Apps receive an eligible earlier build or no flow.
     *
     * @return bool
     */
    public function getIsWithdrawn(): bool
    {
        return $this->isWithdrawn;
    }
    /**
     * Whether the build is permanently withdrawn in production and test. Apps receive an eligible earlier build or no flow.
     *
     * @param bool $isWithdrawn
     *
     * @return self
     */
    public function setIsWithdrawn(bool $isWithdrawn): self
    {
        $this->initialized['isWithdrawn'] = true;
        $this->isWithdrawn = $isWithdrawn;
        return $this;
    }
    /**
     * When the build was withdrawn, as an ISO 8601 timestamp; null when it is not withdrawn.
     *
     * @return string|null
     */
    public function getWithdrawnAt(): ?string
    {
        return $this->withdrawnAt;
    }
    /**
     * When the build was withdrawn, as an ISO 8601 timestamp; null when it is not withdrawn.
     *
     * @param string|null $withdrawnAt
     *
     * @return self
     */
    public function setWithdrawnAt(?string $withdrawnAt): self
    {
        $this->initialized['withdrawnAt'] = true;
        $this->withdrawnAt = $withdrawnAt;
        return $this;
    }
    /**
     * Why a build failed.
     *
     * @return FlowBuildFailure
     */
    public function getFailure(): FlowBuildFailure
    {
        return $this->failure;
    }
    /**
     * Why a build failed.
     *
     * @param FlowBuildFailure $failure
     *
     * @return self
     */
    public function setFailure(FlowBuildFailure $failure): self
    {
        $this->initialized['failure'] = true;
        $this->failure = $failure;
        return $this;
    }
    /**
     * The languages of the design a ready build shows partly untranslated, at most 50: texts without a translation show the design's own language. Never a reason a build fails or a deploy is refused. Empty when every language is translated, while building, for a failed build, and for builds made before this was recorded.
     *
     * @return list<FlowBuildMissingTranslation>
     */
    public function getMissingTranslations(): array
    {
        return $this->missingTranslations;
    }
    /**
     * The languages of the design a ready build shows partly untranslated, at most 50: texts without a translation show the design's own language. Never a reason a build fails or a deploy is refused. Empty when every language is translated, while building, for a failed build, and for builds made before this was recorded.
     *
     * @param list<FlowBuildMissingTranslation> $missingTranslations
     *
     * @return self
     */
    public function setMissingTranslations(array $missingTranslations): self
    {
        $this->initialized['missingTranslations'] = true;
        $this->missingTranslations = $missingTranslations;
        return $this;
    }
    /**
     * What a ready build warns of, though it deploys. Some are about the design as built, such as text cut at a large text size, characters a font lacks or a screen nothing leads to. The others are about the stores as they are now: `product-not-in-store`, a product it sells that has no store product in the App Store or Google Play while the project sells there; `product-one-environment`, one linked there for production or test only; `product-no-base-plan`, one whose Google Play link names no base plan; `offer-not-in-store`, an offer it shows that is not linked there; `no-store-connected`, a project with no App Store or Google Play connection turned on; and `store-connections-failing`, a project whose store connections all fail their connection check. Empty when there is nothing to warn of, while building, and for a failed build.
     *
     * @return list<FlowBuildWarning>
     */
    public function getWarnings(): array
    {
        return $this->warnings;
    }
    /**
     * What a ready build warns of, though it deploys. Some are about the design as built, such as text cut at a large text size, characters a font lacks or a screen nothing leads to. The others are about the stores as they are now: `product-not-in-store`, a product it sells that has no store product in the App Store or Google Play while the project sells there; `product-one-environment`, one linked there for production or test only; `product-no-base-plan`, one whose Google Play link names no base plan; `offer-not-in-store`, an offer it shows that is not linked there; `no-store-connected`, a project with no App Store or Google Play connection turned on; and `store-connections-failing`, a project whose store connections all fail their connection check. Empty when there is nothing to warn of, while building, and for a failed build.
     *
     * @param list<FlowBuildWarning> $warnings
     *
     * @return self
     */
    public function setWarnings(array $warnings): self
    {
        $this->initialized['warnings'] = true;
        $this->warnings = $warnings;
        return $this;
    }
    /**
     * Everything the built flow does outside itself: what it sells, the links it opens, the permissions it asks for, and what it asks of the app, sends and records. Read it before deploying. Null for a build that is not ready, and for builds made before this was recorded.
     *
     * @return list<FlowBuildCapability>|null
     */
    public function getCapabilities(): ?array
    {
        return $this->capabilities;
    }
    /**
     * Everything the built flow does outside itself: what it sells, the links it opens, the permissions it asks for, and what it asks of the app, sends and records. Read it before deploying. Null for a build that is not ready, and for builds made before this was recorded.
     *
     * @param list<FlowBuildCapability>|null $capabilities
     *
     * @return self
     */
    public function setCapabilities(?array $capabilities): self
    {
        $this->initialized['capabilities'] = true;
        $this->capabilities = $capabilities;
        return $this;
    }
    /**
     * The team member who started the build, `user_...`; null when they no longer exist.
     *
     * @return string|null
     */
    public function getCreatedByUserId(): ?string
    {
        return $this->createdByUserId;
    }
    /**
     * The team member who started the build, `user_...`; null when they no longer exist.
     *
     * @param string|null $createdByUserId
     *
     * @return self
     */
    public function setCreatedByUserId(?string $createdByUserId): self
    {
        $this->initialized['createdByUserId'] = true;
        $this->createdByUserId = $createdByUserId;
        return $this;
    }
    /**
     * When the build was started, as an ISO 8601 timestamp.
     *
     * @return string
     */
    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }
    /**
     * When the build was started, as an ISO 8601 timestamp.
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
     * When the build became `ready` or `failed`, as an ISO 8601 timestamp; null while it is `building`.
     *
     * @return string|null
     */
    public function getFinishedAt(): ?string
    {
        return $this->finishedAt;
    }
    /**
     * When the build became `ready` or `failed`, as an ISO 8601 timestamp; null while it is `building`.
     *
     * @param string|null $finishedAt
     *
     * @return self
     */
    public function setFinishedAt(?string $finishedAt): self
    {
        $this->initialized['finishedAt'] = true;
        $this->finishedAt = $finishedAt;
        return $this;
    }
}