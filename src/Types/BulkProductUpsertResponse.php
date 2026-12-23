<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class BulkProductUpsertResponse extends JsonSerializableType
{
    /**
     * @var ?float $upserted Items that succeeded
     */
    #[JsonProperty('upserted')]
    public ?float $upserted;

    /**
     * @var ?float $failed Items that failed
     */
    #[JsonProperty('failed')]
    public ?float $failed;

    /**
     * @var ?array<BulkProductResult> $results Per-item outcome, in request order. A failing item does not roll back the rest of the batch.
     */
    #[JsonProperty('results'), ArrayType([BulkProductResult::class])]
    public ?array $results;

    /**
     * @param array{
     *   upserted?: ?float,
     *   failed?: ?float,
     *   results?: ?array<BulkProductResult>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->upserted = $values['upserted'] ?? null;
        $this->failed = $values['failed'] ?? null;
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
