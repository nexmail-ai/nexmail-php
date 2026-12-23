<?php

namespace Nexmail\Events\Requests;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Types\EventProfile;
use Nexmail\Core\Types\ArrayType;
use DateTime;
use Nexmail\Core\Types\Date;

class Event extends JsonSerializableType
{
    /**
     * @var string $metric The metric name, e.g. 'Signed Up'. Flows triggered by this metric start for the profile. A brand may send at most 200 distinct names; names nexmail writes itself (email engagement, bounces, subscribes and unsubscribes) are refused.
     */
    #[JsonProperty('metric')]
    public string $metric;

    /**
     * @var EventProfile $profile Who did it. Upserted like POST /profiles.
     */
    #[JsonProperty('profile')]
    public EventProfile $profile;

    /**
     * @var ?array<string, mixed> $properties Event payload, any JSON object up to 32768 bytes serialized. Stored with the event.
     */
    #[JsonProperty('properties'), ArrayType(['string' => 'mixed'])]
    public ?array $properties;

    /**
     * @var ?float $value Monetary value of the event, if any (stored to 2 decimals)
     */
    #[JsonProperty('value')]
    public ?float $value;

    /**
     * @var ?DateTime $time When it happened, ISO 8601. Defaults to now. At most 5 minutes in the future and 30 days in the past.
     */
    #[JsonProperty('time'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $time;

    /**
     * @var ?string $uniqueId Your id for this event. A retry with the same uniqueId is accepted, stored once, and starts no flow a second time. Without it every call is a new event.
     */
    #[JsonProperty('uniqueId')]
    public ?string $uniqueId;

    /**
     * @param array{
     *   metric: string,
     *   profile: EventProfile,
     *   properties?: ?array<string, mixed>,
     *   value?: ?float,
     *   time?: ?DateTime,
     *   uniqueId?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->metric = $values['metric'];
        $this->profile = $values['profile'];
        $this->properties = $values['properties'] ?? null;
        $this->value = $values['value'] ?? null;
        $this->time = $values['time'] ?? null;
        $this->uniqueId = $values['uniqueId'] ?? null;
    }
}
