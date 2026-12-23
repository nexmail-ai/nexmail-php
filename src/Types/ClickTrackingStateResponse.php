<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class ClickTrackingStateResponse extends JsonSerializableType
{
    /**
     * @var ?ClickTrackingState $data
     */
    #[JsonProperty('data')]
    public ?ClickTrackingState $data;

    /**
     * @param array{
     *   data?: ?ClickTrackingState,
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
