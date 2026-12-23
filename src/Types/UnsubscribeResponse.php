<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class UnsubscribeResponse extends JsonSerializableType
{
    /**
     * @var ?UnsubscribeResult $data
     */
    #[JsonProperty('data')]
    public ?UnsubscribeResult $data;

    /**
     * @param array{
     *   data?: ?UnsubscribeResult,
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
