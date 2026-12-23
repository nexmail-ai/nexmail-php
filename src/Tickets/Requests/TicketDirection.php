<?php

namespace Nexmail\Tickets\Requests;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class TicketDirection extends JsonSerializableType
{
    /**
     * @var string $note A note for whoever is building this right now. Not a revision round -- see the endpoint description for the difference.
     */
    #[JsonProperty('note')]
    public string $note;

    /**
     * @param array{
     *   note: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->note = $values['note'];
    }
}
