<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class BrandResponse extends JsonSerializableType
{
    /**
     * @var ?Brand $data
     */
    #[JsonProperty('data')]
    public ?Brand $data;

    /**
     * @param array{
     *   data?: ?Brand,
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
