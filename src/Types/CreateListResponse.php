<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class CreateListResponse extends JsonSerializableType
{
    /**
     * @var ?CreateListResult $data
     */
    #[JsonProperty('data')]
    public ?CreateListResult $data;

    /**
     * @param array{
     *   data?: ?CreateListResult,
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
