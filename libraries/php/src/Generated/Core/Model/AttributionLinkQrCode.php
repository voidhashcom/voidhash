<?php

namespace Voidhash\Generated\Core\Model;

class AttributionLinkQrCode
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
     * The QR code as an SVG document, ready to save as a file.
     *
     * @var string
     */
    protected $svg;
    /**
     * The QR code as an SVG document, ready to save as a file.
     *
     * @return string
     */
    public function getSvg(): string
    {
        return $this->svg;
    }
    /**
     * The QR code as an SVG document, ready to save as a file.
     *
     * @param string $svg
     *
     * @return self
     */
    public function setSvg(string $svg): self
    {
        $this->initialized['svg'] = true;
        $this->svg = $svg;
        return $this;
    }
}