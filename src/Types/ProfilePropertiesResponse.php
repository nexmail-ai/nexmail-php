<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class ProfilePropertiesResponse extends JsonSerializableType
{
    /**
     * @var ?ProfilePropertiesResult $data
     */
    #[JsonProperty('data')]
    public ?ProfilePropertiesResult $data;

    /**
     * @param array{
     *   data?: ?ProfilePropertiesResult,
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
