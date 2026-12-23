<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class TicketCreatedResponse extends JsonSerializableType
{
    /**
     * @var ?TicketCreated $data
     */
    #[JsonProperty('data')]
    public ?TicketCreated $data;

    /**
     * @param array{
     *   data?: ?TicketCreated,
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
