<?php

namespace Voidhash\Generated\Core\Model;

class CreatePaywallBodyJsonEncoding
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
     * The paywall's name, shown in the dashboard.
     *
     * @var string
     */
    protected $name;
    /**
     * The paywall's slug, unique in the project; it cannot change afterwards, and analytics refer to the paywall by it.
     *
     * @var string
     */
    protected $slug;
    /**
     * What the flow is for: `paywall`, `onboarding`, `feedback`, `reactivation` or `custom`. It labels and groups flows, and decides nothing a flow may do.
     *
     * @var string
     */
    protected $kind;
    /**
     * The id of a template the design starts as, one `paywall_templates.list` lists for the flow's purpose, such as `plan-picker`; without it the design starts as one empty screen.
     *
     * @var string|null
     */
    protected $template;
    /**
     * With `template`, the project's products the design sells: by the slug the template sells each product as (its `products`), the id or slug of the project's product to sell instead. A template product left out keeps its slug, and a build fails on it unless the project has a product of that slug.
     *
     * @var array<string, string>|null
     */
    protected $templateProducts;
    /**
     * With `template`, the web address each of its links opens, by link id (its `links`), such as your Terms of Use page. A link left out has no address, and a build fails on it until one is entered in the designer.
     *
     * @var array<string, string>|null
     */
    protected $templateLinks;
    /**
     * The paywall's name, shown in the dashboard.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * The paywall's name, shown in the dashboard.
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
     * The paywall's slug, unique in the project; it cannot change afterwards, and analytics refer to the paywall by it.
     *
     * @return string
     */
    public function getSlug(): string
    {
        return $this->slug;
    }
    /**
     * The paywall's slug, unique in the project; it cannot change afterwards, and analytics refer to the paywall by it.
     *
     * @param string $slug
     *
     * @return self
     */
    public function setSlug(string $slug): self
    {
        $this->initialized['slug'] = true;
        $this->slug = $slug;
        return $this;
    }
    /**
     * What the flow is for: `paywall`, `onboarding`, `feedback`, `reactivation` or `custom`. It labels and groups flows, and decides nothing a flow may do.
     *
     * @return string
     */
    public function getKind(): string
    {
        return $this->kind;
    }
    /**
     * What the flow is for: `paywall`, `onboarding`, `feedback`, `reactivation` or `custom`. It labels and groups flows, and decides nothing a flow may do.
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
     * The id of a template the design starts as, one `paywall_templates.list` lists for the flow's purpose, such as `plan-picker`; without it the design starts as one empty screen.
     *
     * @return string|null
     */
    public function getTemplate(): ?string
    {
        return $this->template;
    }
    /**
     * The id of a template the design starts as, one `paywall_templates.list` lists for the flow's purpose, such as `plan-picker`; without it the design starts as one empty screen.
     *
     * @param string|null $template
     *
     * @return self
     */
    public function setTemplate(?string $template): self
    {
        $this->initialized['template'] = true;
        $this->template = $template;
        return $this;
    }
    /**
     * With `template`, the project's products the design sells: by the slug the template sells each product as (its `products`), the id or slug of the project's product to sell instead. A template product left out keeps its slug, and a build fails on it unless the project has a product of that slug.
     *
     * @return array<string, string>|null
     */
    public function getTemplateProducts(): ?iterable
    {
        return $this->templateProducts;
    }
    /**
     * With `template`, the project's products the design sells: by the slug the template sells each product as (its `products`), the id or slug of the project's product to sell instead. A template product left out keeps its slug, and a build fails on it unless the project has a product of that slug.
     *
     * @param array<string, string>|null $templateProducts
     *
     * @return self
     */
    public function setTemplateProducts(?iterable $templateProducts): self
    {
        $this->initialized['templateProducts'] = true;
        $this->templateProducts = $templateProducts;
        return $this;
    }
    /**
     * With `template`, the web address each of its links opens, by link id (its `links`), such as your Terms of Use page. A link left out has no address, and a build fails on it until one is entered in the designer.
     *
     * @return array<string, string>|null
     */
    public function getTemplateLinks(): ?iterable
    {
        return $this->templateLinks;
    }
    /**
     * With `template`, the web address each of its links opens, by link id (its `links`), such as your Terms of Use page. A link left out has no address, and a build fails on it until one is entered in the designer.
     *
     * @param array<string, string>|null $templateLinks
     *
     * @return self
     */
    public function setTemplateLinks(?iterable $templateLinks): self
    {
        $this->initialized['templateLinks'] = true;
        $this->templateLinks = $templateLinks;
        return $this;
    }
}