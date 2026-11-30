<?php

namespace Voidhash\Generated\Core\Model;

class AdCreativeInput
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
     * `new` makes a creative from the fields below, `existing` shows the creative `creativeId`, and `page_post` the post `postId` of a Page.
     *
     * @var string
     */
    protected $kind;
    /**
     * For `existing`: a synced creative of the same ad account, by the platform's id.
     *
     * @var string|null
     */
    protected $creativeId;
    /**
     * For `page_post`: the post, as `{page id}_{post id}`.
     *
     * @var string|null
     */
    protected $postId;
    /**
     * For `new`: the creative's name; the ad's unless given.
     *
     * @var string|null
     */
    protected $name;
    /**
     * For `new`, required: the image shown, by the `id` that registering it answered. With `videoId`, the video's thumbnail.
     *
     * @var string|null
     */
    protected $imageHash;
    /**
     * For `new`: a video already in the ad account, by the platform's id, shown instead of the image, which is then its thumbnail.
     *
     * @var string|null
     */
    protected $videoId;
    /**
     * For `new`, required: 1 to 5 primary texts, different ones; the platform shows the combinations that perform best.
     *
     * @var list<string>|null
     */
    protected $primaryTexts;
    /**
     * For `new`, required: 1 to 5 headlines, different ones; the platform shows the combinations that perform best.
     *
     * @var list<string>|null
     */
    protected $headlines;
    /**
     * For `new`: up to 5 descriptions, different ones; the platform shows the combinations that perform best.
     *
     * @var list<string>|null
     */
    protected $descriptions;
    /**
     * The button an ad shows.
     *
     * @var string
     */
    protected $callToAction;
    /**
     * For `new`, required: the full web address the ad sends people to.
     *
     * @var string|null
     */
    protected $linkUrl;
    /**
     * For `new`: the link shown instead of the landing page's domain.
     *
     * @var string|null
     */
    protected $displayLink;
    /**
     * For `new`: the URL parameters added to the link; the account's defaults unless given. Without `campaign_id`, `adset_id` and `ad_id`, Voidhash cannot tie people to the ad.
     *
     * @var string|null
     */
    protected $urlParameters;
    /**
     * For `new`: the Facebook Page the ad runs as; the account's default unless given.
     *
     * @var string|null
     */
    protected $pageId;
    /**
     * For `new`: the Instagram account the ad runs as; the account's default unless given.
     *
     * @var string|null
     */
    protected $instagramAccountId;
    /**
     * For `new`: whether the platform may change the creative on its own (Meta's Advantage+ creative). False unless given.
     *
     * @var bool|null
     */
    protected $hasEnhancements;
    /**
     * `new` makes a creative from the fields below, `existing` shows the creative `creativeId`, and `page_post` the post `postId` of a Page.
     *
     * @return string
     */
    public function getKind(): string
    {
        return $this->kind;
    }
    /**
     * `new` makes a creative from the fields below, `existing` shows the creative `creativeId`, and `page_post` the post `postId` of a Page.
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
     * For `existing`: a synced creative of the same ad account, by the platform's id.
     *
     * @return string|null
     */
    public function getCreativeId(): ?string
    {
        return $this->creativeId;
    }
    /**
     * For `existing`: a synced creative of the same ad account, by the platform's id.
     *
     * @param string|null $creativeId
     *
     * @return self
     */
    public function setCreativeId(?string $creativeId): self
    {
        $this->initialized['creativeId'] = true;
        $this->creativeId = $creativeId;
        return $this;
    }
    /**
     * For `page_post`: the post, as `{page id}_{post id}`.
     *
     * @return string|null
     */
    public function getPostId(): ?string
    {
        return $this->postId;
    }
    /**
     * For `page_post`: the post, as `{page id}_{post id}`.
     *
     * @param string|null $postId
     *
     * @return self
     */
    public function setPostId(?string $postId): self
    {
        $this->initialized['postId'] = true;
        $this->postId = $postId;
        return $this;
    }
    /**
     * For `new`: the creative's name; the ad's unless given.
     *
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }
    /**
     * For `new`: the creative's name; the ad's unless given.
     *
     * @param string|null $name
     *
     * @return self
     */
    public function setName(?string $name): self
    {
        $this->initialized['name'] = true;
        $this->name = $name;
        return $this;
    }
    /**
     * For `new`, required: the image shown, by the `id` that registering it answered. With `videoId`, the video's thumbnail.
     *
     * @return string|null
     */
    public function getImageHash(): ?string
    {
        return $this->imageHash;
    }
    /**
     * For `new`, required: the image shown, by the `id` that registering it answered. With `videoId`, the video's thumbnail.
     *
     * @param string|null $imageHash
     *
     * @return self
     */
    public function setImageHash(?string $imageHash): self
    {
        $this->initialized['imageHash'] = true;
        $this->imageHash = $imageHash;
        return $this;
    }
    /**
     * For `new`: a video already in the ad account, by the platform's id, shown instead of the image, which is then its thumbnail.
     *
     * @return string|null
     */
    public function getVideoId(): ?string
    {
        return $this->videoId;
    }
    /**
     * For `new`: a video already in the ad account, by the platform's id, shown instead of the image, which is then its thumbnail.
     *
     * @param string|null $videoId
     *
     * @return self
     */
    public function setVideoId(?string $videoId): self
    {
        $this->initialized['videoId'] = true;
        $this->videoId = $videoId;
        return $this;
    }
    /**
     * For `new`, required: 1 to 5 primary texts, different ones; the platform shows the combinations that perform best.
     *
     * @return list<string>|null
     */
    public function getPrimaryTexts(): ?array
    {
        return $this->primaryTexts;
    }
    /**
     * For `new`, required: 1 to 5 primary texts, different ones; the platform shows the combinations that perform best.
     *
     * @param list<string>|null $primaryTexts
     *
     * @return self
     */
    public function setPrimaryTexts(?array $primaryTexts): self
    {
        $this->initialized['primaryTexts'] = true;
        $this->primaryTexts = $primaryTexts;
        return $this;
    }
    /**
     * For `new`, required: 1 to 5 headlines, different ones; the platform shows the combinations that perform best.
     *
     * @return list<string>|null
     */
    public function getHeadlines(): ?array
    {
        return $this->headlines;
    }
    /**
     * For `new`, required: 1 to 5 headlines, different ones; the platform shows the combinations that perform best.
     *
     * @param list<string>|null $headlines
     *
     * @return self
     */
    public function setHeadlines(?array $headlines): self
    {
        $this->initialized['headlines'] = true;
        $this->headlines = $headlines;
        return $this;
    }
    /**
     * For `new`: up to 5 descriptions, different ones; the platform shows the combinations that perform best.
     *
     * @return list<string>|null
     */
    public function getDescriptions(): ?array
    {
        return $this->descriptions;
    }
    /**
     * For `new`: up to 5 descriptions, different ones; the platform shows the combinations that perform best.
     *
     * @param list<string>|null $descriptions
     *
     * @return self
     */
    public function setDescriptions(?array $descriptions): self
    {
        $this->initialized['descriptions'] = true;
        $this->descriptions = $descriptions;
        return $this;
    }
    /**
     * The button an ad shows.
     *
     * @return string
     */
    public function getCallToAction(): string
    {
        return $this->callToAction;
    }
    /**
     * The button an ad shows.
     *
     * @param string $callToAction
     *
     * @return self
     */
    public function setCallToAction(string $callToAction): self
    {
        $this->initialized['callToAction'] = true;
        $this->callToAction = $callToAction;
        return $this;
    }
    /**
     * For `new`, required: the full web address the ad sends people to.
     *
     * @return string|null
     */
    public function getLinkUrl(): ?string
    {
        return $this->linkUrl;
    }
    /**
     * For `new`, required: the full web address the ad sends people to.
     *
     * @param string|null $linkUrl
     *
     * @return self
     */
    public function setLinkUrl(?string $linkUrl): self
    {
        $this->initialized['linkUrl'] = true;
        $this->linkUrl = $linkUrl;
        return $this;
    }
    /**
     * For `new`: the link shown instead of the landing page's domain.
     *
     * @return string|null
     */
    public function getDisplayLink(): ?string
    {
        return $this->displayLink;
    }
    /**
     * For `new`: the link shown instead of the landing page's domain.
     *
     * @param string|null $displayLink
     *
     * @return self
     */
    public function setDisplayLink(?string $displayLink): self
    {
        $this->initialized['displayLink'] = true;
        $this->displayLink = $displayLink;
        return $this;
    }
    /**
     * For `new`: the URL parameters added to the link; the account's defaults unless given. Without `campaign_id`, `adset_id` and `ad_id`, Voidhash cannot tie people to the ad.
     *
     * @return string|null
     */
    public function getUrlParameters(): ?string
    {
        return $this->urlParameters;
    }
    /**
     * For `new`: the URL parameters added to the link; the account's defaults unless given. Without `campaign_id`, `adset_id` and `ad_id`, Voidhash cannot tie people to the ad.
     *
     * @param string|null $urlParameters
     *
     * @return self
     */
    public function setUrlParameters(?string $urlParameters): self
    {
        $this->initialized['urlParameters'] = true;
        $this->urlParameters = $urlParameters;
        return $this;
    }
    /**
     * For `new`: the Facebook Page the ad runs as; the account's default unless given.
     *
     * @return string|null
     */
    public function getPageId(): ?string
    {
        return $this->pageId;
    }
    /**
     * For `new`: the Facebook Page the ad runs as; the account's default unless given.
     *
     * @param string|null $pageId
     *
     * @return self
     */
    public function setPageId(?string $pageId): self
    {
        $this->initialized['pageId'] = true;
        $this->pageId = $pageId;
        return $this;
    }
    /**
     * For `new`: the Instagram account the ad runs as; the account's default unless given.
     *
     * @return string|null
     */
    public function getInstagramAccountId(): ?string
    {
        return $this->instagramAccountId;
    }
    /**
     * For `new`: the Instagram account the ad runs as; the account's default unless given.
     *
     * @param string|null $instagramAccountId
     *
     * @return self
     */
    public function setInstagramAccountId(?string $instagramAccountId): self
    {
        $this->initialized['instagramAccountId'] = true;
        $this->instagramAccountId = $instagramAccountId;
        return $this;
    }
    /**
     * For `new`: whether the platform may change the creative on its own (Meta's Advantage+ creative). False unless given.
     *
     * @return bool|null
     */
    public function getHasEnhancements(): ?bool
    {
        return $this->hasEnhancements;
    }
    /**
     * For `new`: whether the platform may change the creative on its own (Meta's Advantage+ creative). False unless given.
     *
     * @param bool|null $hasEnhancements
     *
     * @return self
     */
    public function setHasEnhancements(?bool $hasEnhancements): self
    {
        $this->initialized['hasEnhancements'] = true;
        $this->hasEnhancements = $hasEnhancements;
        return $this;
    }
}