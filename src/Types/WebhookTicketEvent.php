<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use DateTime;
use Nexmail\Core\Types\Date;

class WebhookTicketEvent extends JsonSerializableType
{
    /**
     * @var ?string $id Stable across retries. Your dedup key.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?value-of<WebhookTicketEventType> $type Which moment this is. Every change to a ticket's public status is announced: the named types cover the moments worth a name, and anything else that moves the status arrives as ticket.status_changed.
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @var ?DateTime $createdAt
     */
    #[JsonProperty('createdAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $createdAt;

    /**
     * @var ?string $organizationId
     */
    #[JsonProperty('organizationId')]
    public ?string $organizationId;

    /**
     * @var ?string $clientId The brand. Never null on a ticket event, which is always brand-scoped.
     */
    #[JsonProperty('clientId')]
    public ?string $clientId;

    /**
     * @var ?WebhookTicketEventData $data
     */
    #[JsonProperty('data')]
    public ?WebhookTicketEventData $data;

    /**
     * @param array{
     *   id?: ?string,
     *   type?: ?value-of<WebhookTicketEventType>,
     *   createdAt?: ?DateTime,
     *   organizationId?: ?string,
     *   clientId?: ?string,
     *   data?: ?WebhookTicketEventData,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->type = $values['type'] ?? null;
        $this->createdAt = $values['createdAt'] ?? null;
        $this->organizationId = $values['organizationId'] ?? null;
        $this->clientId = $values['clientId'] ?? null;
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
