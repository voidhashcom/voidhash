<?php

namespace Voidhash\Generated\Core\Model;

class FlowBuildWithdrawalJsonEncoding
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
     * @var FlowBuildJsonEncoding
     */
    protected $build;
    /**
     * Each place serving the build, in each environment, with what it serves instead while the build is withdrawn; empty when nothing serves it. Builds served only to apps that cannot show the deployed one are not listed.
     *
     * @var list<FlowBuildWithdrawalPlacement>
     */
    protected $placements;
    /**
     * Whether A/B test arms are left out of `placements` because the credential cannot read experiments.
     *
     * @var bool
     */
    protected $isTestArmsHidden;
    /**
     * @return FlowBuildJsonEncoding
     */
    public function getBuild(): FlowBuildJsonEncoding
    {
        return $this->build;
    }
    /**
     * @param FlowBuildJsonEncoding $build
     *
     * @return self
     */
    public function setBuild(FlowBuildJsonEncoding $build): self
    {
        $this->initialized['build'] = true;
        $this->build = $build;
        return $this;
    }
    /**
     * Each place serving the build, in each environment, with what it serves instead while the build is withdrawn; empty when nothing serves it. Builds served only to apps that cannot show the deployed one are not listed.
     *
     * @return list<FlowBuildWithdrawalPlacement>
     */
    public function getPlacements(): array
    {
        return $this->placements;
    }
    /**
     * Each place serving the build, in each environment, with what it serves instead while the build is withdrawn; empty when nothing serves it. Builds served only to apps that cannot show the deployed one are not listed.
     *
     * @param list<FlowBuildWithdrawalPlacement> $placements
     *
     * @return self
     */
    public function setPlacements(array $placements): self
    {
        $this->initialized['placements'] = true;
        $this->placements = $placements;
        return $this;
    }
    /**
     * Whether A/B test arms are left out of `placements` because the credential cannot read experiments.
     *
     * @return bool
     */
    public function getIsTestArmsHidden(): bool
    {
        return $this->isTestArmsHidden;
    }
    /**
     * Whether A/B test arms are left out of `placements` because the credential cannot read experiments.
     *
     * @param bool $isTestArmsHidden
     *
     * @return self
     */
    public function setIsTestArmsHidden(bool $isTestArmsHidden): self
    {
        $this->initialized['isTestArmsHidden'] = true;
        $this->isTestArmsHidden = $isTestArmsHidden;
        return $this;
    }
}