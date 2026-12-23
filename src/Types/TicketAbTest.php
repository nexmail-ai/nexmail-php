<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class TicketAbTest extends JsonSerializableType
{
    /**
     * @var ?value-of<TicketAbTestAxis> $axis What differs between the two versions. `subject_line` ships one design with two inbox lines; `hero` and `full_design` ship two designs.
     */
    #[JsonProperty('axis')]
    public ?string $axis;

    /**
     * @var ?string $hypothesis What the test is expected to settle, in one line.
     */
    #[JsonProperty('hypothesis')]
    public ?string $hypothesis;

    /**
     * @var ?TicketAbTestVariantB $variantB
     */
    #[JsonProperty('variantB')]
    public ?TicketAbTestVariantB $variantB;

    /**
     * @var ?TicketAbTestResult $result How the test turned out. Null until the send has gone out and your platform has figures for it.
     */
    #[JsonProperty('result')]
    public ?TicketAbTestResult $result;

    /**
     * @param array{
     *   axis?: ?value-of<TicketAbTestAxis>,
     *   hypothesis?: ?string,
     *   variantB?: ?TicketAbTestVariantB,
     *   result?: ?TicketAbTestResult,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->axis = $values['axis'] ?? null;
        $this->hypothesis = $values['hypothesis'] ?? null;
        $this->variantB = $values['variantB'] ?? null;
        $this->result = $values['result'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
