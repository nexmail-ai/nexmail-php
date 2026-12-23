<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class ProductInput extends JsonSerializableType
{
    /**
     * @var string $externalId Your identifier for this product. This is the upsert key: writing the same externalId twice updates rather than duplicates.
     */
    #[JsonProperty('externalId')]
    public string $externalId;

    /**
     * @var string $title
     */
    #[JsonProperty('title')]
    public string $title;

    /**
     * @var ?string $bodyHtml Product description; HTML is accepted
     */
    #[JsonProperty('bodyHtml')]
    public ?string $bodyHtml;

    /**
     * @var ?string $url Product page URL
     */
    #[JsonProperty('url')]
    public ?string $url;

    /**
     * @var ?string $handle
     */
    #[JsonProperty('handle')]
    public ?string $handle;

    /**
     * @var ?string $vendor
     */
    #[JsonProperty('vendor')]
    public ?string $vendor;

    /**
     * @var ?string $productType
     */
    #[JsonProperty('productType')]
    public ?string $productType;

    /**
     * @var ?array<string> $tags
     */
    #[JsonProperty('tags'), ArrayType(['string'])]
    public ?array $tags;

    /**
     * @var ?array<ProductImage> $images
     */
    #[JsonProperty('images'), ArrayType([ProductImage::class])]
    public ?array $images;

    /**
     * @var ?bool $isActive Whether the product is active
     */
    #[JsonProperty('isActive')]
    public ?bool $isActive;

    /**
     * @var ?array<ProductVariantInput> $variants
     */
    #[JsonProperty('variants'), ArrayType([ProductVariantInput::class])]
    public ?array $variants;

    /**
     * @param array{
     *   externalId: string,
     *   title: string,
     *   bodyHtml?: ?string,
     *   url?: ?string,
     *   handle?: ?string,
     *   vendor?: ?string,
     *   productType?: ?string,
     *   tags?: ?array<string>,
     *   images?: ?array<ProductImage>,
     *   isActive?: ?bool,
     *   variants?: ?array<ProductVariantInput>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->externalId = $values['externalId'];
        $this->title = $values['title'];
        $this->bodyHtml = $values['bodyHtml'] ?? null;
        $this->url = $values['url'] ?? null;
        $this->handle = $values['handle'] ?? null;
        $this->vendor = $values['vendor'] ?? null;
        $this->productType = $values['productType'] ?? null;
        $this->tags = $values['tags'] ?? null;
        $this->images = $values['images'] ?? null;
        $this->isActive = $values['isActive'] ?? null;
        $this->variants = $values['variants'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
