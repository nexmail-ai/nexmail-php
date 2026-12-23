<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class EventResponse extends JsonSerializableType
{
    /**
     * @var ?EventResult $data
     */
    #[JsonProperty('data')]
    public ?EventResult $data;

    /**
     * @param array{
     *   data?: ?EventResult,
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
