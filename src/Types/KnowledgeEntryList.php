<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class KnowledgeEntryList extends JsonSerializableType
{
    /**
     * @var ?array<KnowledgeEntry> $data
     */
    #[JsonProperty('data'), ArrayType([KnowledgeEntry::class])]
    public ?array $data;

    /**
     * @var ?float $total Total matching records, not the size of this page
     */
    #[JsonProperty('total')]
    public ?float $total;

    /**
     * @var ?bool $hasMore True when more records exist past this page.
     */
    #[JsonProperty('hasMore')]
    public ?bool $hasMore;

    /**
     * @param array{
     *   data?: ?array<KnowledgeEntry>,
     *   total?: ?float,
     *   hasMore?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->data = $values['data'] ?? null;
        $this->total = $values['total'] ?? null;
        $this->hasMore = $values['hasMore'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
