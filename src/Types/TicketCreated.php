<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use DateTime;
use Nexmail\Core\Types\Date;

class TicketCreated extends JsonSerializableType
{
    /**
     * @var ?string $ticketId Use this to poll the ticket or match the ticket.* webhooks
     */
    #[JsonProperty('ticketId')]
    public ?string $ticketId;

    /**
     * @var ?value-of<TicketCreatedType> $type
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @var ?value-of<TicketCreatedStatus> $status
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?string $templateId Always null on creation. Present here so the shape matches the ticket resource.
     */
    #[JsonProperty('templateId')]
    public ?string $templateId;

    /**
     * @var ?DateTime $dueAt
     */
    #[JsonProperty('dueAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $dueAt;

    /**
     * @param array{
     *   ticketId?: ?string,
     *   type?: ?value-of<TicketCreatedType>,
     *   status?: ?value-of<TicketCreatedStatus>,
     *   templateId?: ?string,
     *   dueAt?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->ticketId = $values['ticketId'] ?? null;
        $this->type = $values['type'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->templateId = $values['templateId'] ?? null;
        $this->dueAt = $values['dueAt'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
