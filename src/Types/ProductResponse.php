<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class ProductResponse extends JsonSerializableType
{
    /**
     * @var ?Product $data
     */
    #[JsonProperty('data')]
    public ?Product $data;

    /**
     * @param array{
     *   data?: ?Product,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->data = $values['data'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
