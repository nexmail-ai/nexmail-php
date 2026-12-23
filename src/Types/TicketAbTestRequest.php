<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class TicketAbTestRequest extends JsonSerializableType
{
    /**
     * @var ?value-of<TicketAbTestRequestAxis> $axis What to vary between the two versions. `subject_line` covers the subject and the preview text and ships one design; `hero` changes the top of the email and leaves everything below it identical; `full_design` changes the whole email. Omit it and nexmail chooses the axis from the brief.
     */
    #[JsonProperty('axis')]
    public ?string $axis;

    /**
     * @var ?string $instructions What the test should settle, in your own words. Used to choose the axis when you did not name one, and to write the second version.
     */
    #[JsonProperty('instructions')]
    public ?string $instructions;

    /**
     * @param array{
     *   axis?: ?value-of<TicketAbTestRequestAxis>,
     *   instructions?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->axis = $values['axis'] ?? null;
        $this->instructions = $values['instructions'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
