<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class ListsResponse extends JsonSerializableType
{
    /**
     * @var ?Lists $data
     */
    #[JsonProperty('data')]
    public ?Lists $data;

    /**
     * @param array{
     *   data?: ?Lists,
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
