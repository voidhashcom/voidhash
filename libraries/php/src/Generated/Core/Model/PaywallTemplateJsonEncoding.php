<?php

namespace Voidhash\Generated\Core\Model;

class PaywallTemplateJsonEncoding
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
     * The template's id, which `paywalls.create` takes as `template`.
     *
     * @var string
     */
    protected $id;
    /**
     * The template's name.
     *
     * @var string
     */
    protected $name;
    /**
     * What the template's design holds.
     *
     * @var string
     */
    protected $description;
    /**
     * What the flow is for: `paywall`, `onboarding`, `feedback`, `reactivation` or `custom`. It labels and groups flows, and decides nothing a flow may do.
     *
     * @var string
     */
    protected $kind;
    /**
     * The slugs the design sells its products as, the keys of `templateProducts`; the same as `products`' slugs.
     *
     * @var list<string>
     */
    protected $productSlugs;
    /**
     * The products the design sells. Choose the project's product for each with `templateProducts` when creating a paywall.
     *
     * @var list<PaywallTemplateJsonEncodingProductsItem>
     */
    protected $products;
    /**
     * The links the design opens, which have no address until one is given with `templateLinks` or entered in the designer.
     *
     * @var list<PaywallTemplateJsonEncodingLinksItem>
     */
    protected $links;
    /**
     * The template's id, which `paywalls.create` takes as `template`.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The template's id, which `paywalls.create` takes as `template`.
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
     * The template's name.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * The template's name.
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
     * What the template's design holds.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * What the template's design holds.
     *
     * @param string $description
     *
     * @return self
     */
    public function setDescription(string $description): self
    {
        $this->initialized['description'] = true;
        $this->description = $description;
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
     * The slugs the design sells its products as, the keys of `templateProducts`; the same as `products`' slugs.
     *
     * @return list<string>
     */
    public function getProductSlugs(): array
    {
        return $this->productSlugs;
    }
    /**
     * The slugs the design sells its products as, the keys of `templateProducts`; the same as `products`' slugs.
     *
     * @param list<string> $productSlugs
     *
     * @return self
     */
    public function setProductSlugs(array $productSlugs): self
    {
        $this->initialized['productSlugs'] = true;
        $this->productSlugs = $productSlugs;
        return $this;
    }
    /**
     * The products the design sells. Choose the project's product for each with `templateProducts` when creating a paywall.
     *
     * @return list<PaywallTemplateJsonEncodingProductsItem>
     */
    public function getProducts(): array
    {
        return $this->products;
    }
    /**
     * The products the design sells. Choose the project's product for each with `templateProducts` when creating a paywall.
     *
     * @param list<PaywallTemplateJsonEncodingProductsItem> $products
     *
     * @return self
     */
    public function setProducts(array $products): self
    {
        $this->initialized['products'] = true;
        $this->products = $products;
        return $this;
    }
    /**
     * The links the design opens, which have no address until one is given with `templateLinks` or entered in the designer.
     *
     * @return list<PaywallTemplateJsonEncodingLinksItem>
     */
    public function getLinks(): array
    {
        return $this->links;
    }
    /**
     * The links the design opens, which have no address until one is given with `templateLinks` or entered in the designer.
     *
     * @param list<PaywallTemplateJsonEncodingLinksItem> $links
     *
     * @return self
     */
    public function setLinks(array $links): self
    {
        $this->initialized['links'] = true;
        $this->links = $links;
        return $this;
    }
}