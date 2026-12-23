<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class Product extends JsonSerializableType
{
    /**
     * @var ?string $id
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $externalId
     */
    #[JsonProperty('externalId')]
    public ?string $externalId;

    /**
     * @var ?string $title
     */
    #[JsonProperty('title')]
    public ?string $title;

    /**
     * @var ?string $handle
     */
    #[JsonProperty('handle')]
    public ?string $handle;

    /**
     * @var ?string $url
     */
    #[JsonProperty('url')]
    public ?string $url;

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
     * @var ?bool $isActive
     */
    #[JsonProperty('isActive')]
    public ?bool $isActive;

    /**
     * @var ?array<ProductVariant> $variants
     */
    #[JsonProperty('variants'), ArrayType([ProductVariant::class])]
    public ?array $variants;

    /**
     * @param array{
     *   id?: ?string,
     *   externalId?: ?string,
     *   title?: ?string,
     *   handle?: ?string,
     *   url?: ?string,
     *   vendor?: ?string,
     *   productType?: ?string,
     *   tags?: ?array<string>,
     *   images?: ?array<ProductImage>,
     *   isActive?: ?bool,
     *   variants?: ?array<ProductVariant>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->externalId = $values['externalId'] ?? null;
        $this->title = $values['title'] ?? null;
        $this->handle = $values['handle'] ?? null;
        $this->url = $values['url'] ?? null;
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
