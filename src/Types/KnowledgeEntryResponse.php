<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class KnowledgeEntryResponse extends JsonSerializableType
{
    /**
     * @var ?KnowledgeEntry $data
     */
    #[JsonProperty('data')]
    public ?KnowledgeEntry $data;

    /**
     * @param array{
     *   data?: ?KnowledgeEntry,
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
