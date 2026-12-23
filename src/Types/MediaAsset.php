<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class MediaAsset extends JsonSerializableType
{
    /**
     * @var ?string $id
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $url Publicly reachable URL for this asset
     */
    #[JsonProperty('url')]
    public ?string $url;

    /**
     * @var ?string $title
     */
    #[JsonProperty('title')]
    public ?string $title;

    /**
     * @var ?string $altText
     */
    #[JsonProperty('altText')]
    public ?string $altText;

    /**
     * @var ?string $category e.g. product, lifestyle, logo
     */
    #[JsonProperty('category')]
    public ?string $category;

    /**
     * @var ?string $source How the asset entered the library
     */
    #[JsonProperty('source')]
    public ?string $source;

    /**
     * @var ?float $width
     */
    #[JsonProperty('width')]
    public ?float $width;

    /**
     * @var ?float $height
     */
    #[JsonProperty('height')]
    public ?float $height;

    /**
     * @var ?string $mimeType
     */
    #[JsonProperty('mimeType')]
    public ?string $mimeType;

    /**
     * @param array{
     *   id?: ?string,
     *   url?: ?string,
     *   title?: ?string,
     *   altText?: ?string,
     *   category?: ?string,
     *   source?: ?string,
     *   width?: ?float,
     *   height?: ?float,
     *   mimeType?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->url = $values['url'] ?? null;
        $this->title = $values['title'] ?? null;
        $this->altText = $values['altText'] ?? null;
        $this->category = $values['category'] ?? null;
        $this->source = $values['source'] ?? null;
        $this->width = $values['width'] ?? null;
        $this->height = $values['height'] ?? null;
        $this->mimeType = $values['mimeType'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
