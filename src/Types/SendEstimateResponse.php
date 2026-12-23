<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class SendEstimateResponse extends JsonSerializableType
{
    /**
     * @var ?SendEstimate $data
     */
    #[JsonProperty('data')]
    public ?SendEstimate $data;

    /**
     * @param array{
     *   data?: ?SendEstimate,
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
