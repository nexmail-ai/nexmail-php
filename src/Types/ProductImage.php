<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class ProductImage extends JsonSerializableType
{
    /**
     * @var string $src
     */
    #[JsonProperty('src')]
    public string $src;

    /**
     * @var ?string $alt
     */
    #[JsonProperty('alt')]
    public ?string $alt;

    /**
     * @param array{
     *   src: string,
     *   alt?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->src = $values['src'];
        $this->alt = $values['alt'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
