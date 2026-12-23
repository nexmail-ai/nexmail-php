<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class SendEstimate extends JsonSerializableType
{
    /**
     * @var ?float $people People in `to`, each counted once
     */
    #[JsonProperty('people')]
    public ?float $people;

    /**
     * @var ?float $reachable Those at least one channel would reach
     */
    #[JsonProperty('reachable')]
    public ?float $reachable;

    /**
     * @var ?EstimateChannels $channels The channels you asked about
     */
    #[JsonProperty('channels')]
    public ?EstimateChannels $channels;

    /**
     * @param array{
     *   people?: ?float,
     *   reachable?: ?float,
     *   channels?: ?EstimateChannels,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->people = $values['people'] ?? null;
        $this->reachable = $values['reachable'] ?? null;
        $this->channels = $values['channels'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
