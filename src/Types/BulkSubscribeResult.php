<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class BulkSubscribeResult extends JsonSerializableType
{
    /**
     * @var ?array<BulkSubscribeResultItem> $results One per person, in request order
     */
    #[JsonProperty('results'), ArrayType([BulkSubscribeResultItem::class])]
    public ?array $results;

    /**
     * @param array{
     *   results?: ?array<BulkSubscribeResultItem>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->results = $values['results'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
