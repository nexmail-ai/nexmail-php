<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class SubscriberList extends JsonSerializableType
{
    /**
     * @var ?string $id
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $name
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?float $memberCount Subscribed members
     */
    #[JsonProperty('memberCount')]
    public ?float $memberCount;

    /**
     * @var ?bool $doubleOptIn True when the list confirms signups by email (double opt-in); set in the list settings
     */
    #[JsonProperty('doubleOptIn')]
    public ?bool $doubleOptIn;

    /**
     * @var ?bool $openToForms True when browser signup with the publishable key (POST /v1/public/onsite/subscribe) may add people to the list
     */
    #[JsonProperty('openToForms')]
    public ?bool $openToForms;

    /**
     * @param array{
     *   id?: ?string,
     *   name?: ?string,
     *   memberCount?: ?float,
     *   doubleOptIn?: ?bool,
     *   openToForms?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->memberCount = $values['memberCount'] ?? null;
        $this->doubleOptIn = $values['doubleOptIn'] ?? null;
        $this->openToForms = $values['openToForms'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
