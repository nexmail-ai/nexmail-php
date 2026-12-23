<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class EventResult extends JsonSerializableType
{
    /**
     * @var ?bool $accepted Always true: the event was stored
     */
    #[JsonProperty('accepted')]
    public ?bool $accepted;

    /**
     * @var ?string $eventId The stored event id. With a uniqueId it is the same on every retry.
     */
    #[JsonProperty('eventId')]
    public ?string $eventId;

    /**
     * @param array{
     *   accepted?: ?bool,
     *   eventId?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->accepted = $values['accepted'] ?? null;
        $this->eventId = $values['eventId'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
