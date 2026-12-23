<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class BulkSubscribeResponse extends JsonSerializableType
{
    /**
     * @var ?BulkSubscribeResult $data
     */
    #[JsonProperty('data')]
    public ?BulkSubscribeResult $data;

    /**
     * @param array{
     *   data?: ?BulkSubscribeResult,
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
