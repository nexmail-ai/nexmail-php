<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class TicketAbTestWinner extends JsonSerializableType
{
    /**
     * @var ?string $templateId Fetch it through GET /templates/{templateId}. Null while that design is still with our team.
     */
    #[JsonProperty('templateId')]
    public ?string $templateId;

    /**
     * @var ?float $position 0-based slot. 0 is the original.
     */
    #[JsonProperty('position')]
    public ?float $position;

    /**
     * @var ?string $letter The letter the slot is known by: A or B.
     */
    #[JsonProperty('letter')]
    public ?string $letter;

    /**
     * @param array{
     *   templateId?: ?string,
     *   position?: ?float,
     *   letter?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->templateId = $values['templateId'] ?? null;
        $this->position = $values['position'] ?? null;
        $this->letter = $values['letter'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
