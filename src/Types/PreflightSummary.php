<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class PreflightSummary extends JsonSerializableType
{
    /**
     * @var ?float $blockers
     */
    #[JsonProperty('blockers')]
    public ?float $blockers;

    /**
     * @var ?float $warnings
     */
    #[JsonProperty('warnings')]
    public ?float $warnings;

    /**
     * @var ?float $infos
     */
    #[JsonProperty('infos')]
    public ?float $infos;

    /**
     * @param array{
     *   blockers?: ?float,
     *   warnings?: ?float,
     *   infos?: ?float,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->blockers = $values['blockers'] ?? null;
        $this->warnings = $values['warnings'] ?? null;
        $this->infos = $values['infos'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
