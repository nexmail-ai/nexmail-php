<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class SubscribeResponse extends JsonSerializableType
{
    /**
     * @var ?SubscribeResult $data
     */
    #[JsonProperty('data')]
    public ?SubscribeResult $data;

    /**
     * @param array{
     *   data?: ?SubscribeResult,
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
