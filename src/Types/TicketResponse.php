<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class TicketResponse extends JsonSerializableType
{
    /**
     * @var ?Ticket $data
     */
    #[JsonProperty('data')]
    public ?Ticket $data;

    /**
     * @param array{
     *   data?: ?Ticket,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->data = $values['data'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
