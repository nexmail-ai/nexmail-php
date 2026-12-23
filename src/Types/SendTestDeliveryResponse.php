<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class SendTestDeliveryResponse extends JsonSerializableType
{
    /**
     * @var ?float $queued How many deliveries were queued
     */
    #[JsonProperty('queued')]
    public ?float $queued;

    /**
     * @param array{
     *   queued?: ?float,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->queued = $values['queued'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
