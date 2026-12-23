<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class ProductVariantInput extends JsonSerializableType
{
    /**
     * @var string $externalId Your identifier for this variant. Upserts match on it.
     */
    #[JsonProperty('externalId')]
    public string $externalId;

    /**
     * @var string $title
     */
    #[JsonProperty('title')]
    public string $title;

    /**
     * @var ?float $price Price in major units
     */
    #[JsonProperty('price')]
    public ?float $price;

    /**
     * @var ?string $currencyCode
     */
    #[JsonProperty('currencyCode')]
    public ?string $currencyCode;

    /**
     * @var ?string $sku
     */
    #[JsonProperty('sku')]
    public ?string $sku;

    /**
     * @var ?bool $available Whether the variant is purchasable
     */
    #[JsonProperty('available')]
    public ?bool $available;

    /**
     * @var ?string $imageUrl Image URL for this specific variant
     */
    #[JsonProperty('imageUrl')]
    public ?string $imageUrl;

    /**
     * @param array{
     *   externalId: string,
     *   title: string,
     *   price?: ?float,
     *   currencyCode?: ?string,
     *   sku?: ?string,
     *   available?: ?bool,
     *   imageUrl?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->externalId = $values['externalId'];
        $this->title = $values['title'];
        $this->price = $values['price'] ?? null;
        $this->currencyCode = $values['currencyCode'] ?? null;
        $this->sku = $values['sku'] ?? null;
        $this->available = $values['available'] ?? null;
        $this->imageUrl = $values['imageUrl'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
