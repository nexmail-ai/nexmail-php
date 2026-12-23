<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class Lists extends JsonSerializableType
{
    /**
     * @var ?array<SubscriberList> $lists
     */
    #[JsonProperty('lists'), ArrayType([SubscriberList::class])]
    public ?array $lists;

    /**
     * @param array{
     *   lists?: ?array<SubscriberList>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->lists = $values['lists'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
