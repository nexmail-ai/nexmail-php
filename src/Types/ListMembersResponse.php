<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class ListMembersResponse extends JsonSerializableType
{
    /**
     * @var ?ListMembers $data
     */
    #[JsonProperty('data')]
    public ?ListMembers $data;

    /**
     * @param array{
     *   data?: ?ListMembers,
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
