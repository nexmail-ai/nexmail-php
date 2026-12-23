<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class CreateListResult extends JsonSerializableType
{
    /**
     * @var ?SubscriberList $list
     */
    #[JsonProperty('list')]
    public ?SubscriberList $list;

    /**
     * @var ?bool $created False when a live list of that name already existed; its settings were left as they are
     */
    #[JsonProperty('created')]
    public ?bool $created;

    /**
     * @param array{
     *   list?: ?SubscriberList,
     *   created?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->list = $values['list'] ?? null;
        $this->created = $values['created'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
