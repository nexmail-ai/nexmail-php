<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class EspExportList extends JsonSerializableType
{
    /**
     * @var ?array<EspExportRecord> $data
     */
    #[JsonProperty('data'), ArrayType([EspExportRecord::class])]
    public ?array $data;

    /**
     * @var ?float $total Number of export records returned
     */
    #[JsonProperty('total')]
    public ?float $total;

    /**
     * @param array{
     *   data?: ?array<EspExportRecord>,
     *   total?: ?float,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->data = $values['data'] ?? null;
        $this->total = $values['total'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
