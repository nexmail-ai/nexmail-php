<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use DateTime;
use Nexmail\Core\Types\Date;

class WebhookTicketEventData extends JsonSerializableType
{
    /**
     * @var ?string $ticketId The commission this event is about
     */
    #[JsonProperty('ticketId')]
    public ?string $ticketId;

    /**
     * @var ?value-of<WebhookTicketEventDataType> $type What the ticket produces
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @var ?value-of<WebhookTicketEventDataStatus> $status Where the work is, as the tickets resource reports it. Read from the same projection, so a webhook and a subsequent GET cannot disagree about one ticket.
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?value-of<WebhookTicketEventDataPreviousStatus> $previousStatus What the status was immediately before this event, on the events where it moved. Absent where it did not: an approval and a block hand the ball over without changing what stage the work is at, so nothing here means the stage is unchanged rather than meaning nothing.
     */
    #[JsonProperty('previousStatus')]
    public ?string $previousStatus;

    /**
     * @var ?string $templateId The design, once it is yours. Null until a lead publishes it -- and until then the template is not fetchable either, so a non-null value here is the signal that GET /templates/{templateId} will answer. Production attaches a document long before that, so most events on a ticket still being built carry null: the id is being withheld, not missing.
     */
    #[JsonProperty('templateId')]
    public ?string $templateId;

    /**
     * @var ?float $roundNumber Which revision round this belongs to, on the events that have one.
     */
    #[JsonProperty('roundNumber')]
    public ?float $roundNumber;

    /**
     * @var ?string $reason What production is waiting on. Only on ticket.blocked -- every other event's reason is an internal note that was not written to be read by you.
     */
    #[JsonProperty('reason')]
    public ?string $reason;

    /**
     * @var ?DateTime $sendAt When the email is due to go out, where the ticket is tied to a send.
     */
    #[JsonProperty('sendAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $sendAt;

    /**
     * @var ?DateTime $sentAt When your ESP confirmed it went out.
     */
    #[JsonProperty('sentAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $sentAt;

    /**
     * @param array{
     *   ticketId?: ?string,
     *   type?: ?value-of<WebhookTicketEventDataType>,
     *   status?: ?value-of<WebhookTicketEventDataStatus>,
     *   previousStatus?: ?value-of<WebhookTicketEventDataPreviousStatus>,
     *   templateId?: ?string,
     *   roundNumber?: ?float,
     *   reason?: ?string,
     *   sendAt?: ?DateTime,
     *   sentAt?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->ticketId = $values['ticketId'] ?? null;
        $this->type = $values['type'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->previousStatus = $values['previousStatus'] ?? null;
        $this->templateId = $values['templateId'] ?? null;
        $this->roundNumber = $values['roundNumber'] ?? null;
        $this->reason = $values['reason'] ?? null;
        $this->sendAt = $values['sendAt'] ?? null;
        $this->sentAt = $values['sentAt'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
