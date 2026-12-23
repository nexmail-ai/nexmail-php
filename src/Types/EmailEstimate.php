<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class EmailEstimate extends JsonSerializableType
{
    /**
     * @var ?float $reachable People the email would go to
     */
    #[JsonProperty('reachable')]
    public ?float $reachable;

    /**
     * @var ?array<string, int> $unreachable The rest, by reason
     */
    #[JsonProperty('unreachable'), ArrayType(['string' => 'integer'])]
    public ?array $unreachable;

    /**
     * @param array{
     *   reachable?: ?float,
     *   unreachable?: ?array<string, int>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->reachable = $values['reachable'] ?? null;
        $this->unreachable = $values['unreachable'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
