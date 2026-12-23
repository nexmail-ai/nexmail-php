<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class SendTotalsResponse extends JsonSerializableType
{
    /**
     * @var ?SendTotals $data
     */
    #[JsonProperty('data')]
    public ?SendTotals $data;

    /**
     * @param array{
     *   data?: ?SendTotals,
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
