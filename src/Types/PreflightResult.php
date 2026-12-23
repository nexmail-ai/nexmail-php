<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class PreflightResult extends JsonSerializableType
{
    /**
     * @var ?bool $passed False when any blocker was raised
     */
    #[JsonProperty('passed')]
    public ?bool $passed;

    /**
     * @var ?value-of<PreflightResultStatus> $status
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?PreflightSummary $summary
     */
    #[JsonProperty('summary')]
    public ?PreflightSummary $summary;

    /**
     * @var ?array<PreflightFinding> $findings
     */
    #[JsonProperty('findings'), ArrayType([PreflightFinding::class])]
    public ?array $findings;

    /**
     * @param array{
     *   passed?: ?bool,
     *   status?: ?value-of<PreflightResultStatus>,
     *   summary?: ?PreflightSummary,
     *   findings?: ?array<PreflightFinding>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->passed = $values['passed'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->summary = $values['summary'] ?? null;
        $this->findings = $values['findings'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
