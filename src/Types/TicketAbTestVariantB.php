<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class TicketAbTestVariantB extends JsonSerializableType
{
    /**
     * @var ?string $subjectLine B's subject line. Set only on a `subject_line` test.
     */
    #[JsonProperty('subjectLine')]
    public ?string $subjectLine;

    /**
     * @var ?string $previewText B's preview text. Set only on a `subject_line` test, and null when B keeps A's.
     */
    #[JsonProperty('previewText')]
    public ?string $previewText;

    /**
     * @var ?string $designDirection How B differs, on a `hero` or `full_design` test. Null on an inbox test.
     */
    #[JsonProperty('designDirection')]
    public ?string $designDirection;

    /**
     * @param array{
     *   subjectLine?: ?string,
     *   previewText?: ?string,
     *   designDirection?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->subjectLine = $values['subjectLine'] ?? null;
        $this->previewText = $values['previewText'] ?? null;
        $this->designDirection = $values['designDirection'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
