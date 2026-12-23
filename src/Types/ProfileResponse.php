<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class ProfileResponse extends JsonSerializableType
{
    /**
     * @var ?ProfileResult $data
     */
    #[JsonProperty('data')]
    public ?ProfileResult $data;

    /**
     * @param array{
     *   data?: ?ProfileResult,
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
