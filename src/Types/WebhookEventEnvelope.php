<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use DateTime;
use Nexmail\Core\Types\Date;
use Nexmail\Core\Types\ArrayType;

class WebhookEventEnvelope extends JsonSerializableType
{
    /**
     * @var ?string $id Stable across retries AND across every endpoint receiving this event. It is the dedup key: a delivery that arrives twice carries the same id both times, so record it and ignore a repeat rather than acting on the work twice.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?value-of<WebhookEventEnvelopeType> $type Which event this is
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @var ?DateTime $createdAt When the event was raised, not when it was sent
     */
    #[JsonProperty('createdAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $createdAt;

    /**
     * @var ?string $organizationId The organization the event belongs to
     */
    #[JsonProperty('organizationId')]
    public ?string $organizationId;

    /**
     * @var ?string $clientId The brand, or null for an event that is not brand-scoped
     */
    #[JsonProperty('clientId')]
    public ?string $clientId;

    /**
     * @var ?array<string, mixed> $data The event body. Its shape is decided by `type` -- see PublicWebhookTicketEventDto for every ticket.* event, PublicWebhookMessageEventDto for every message.* event, and the Webhooks section of this document for the rest.
     */
    #[JsonProperty('data'), ArrayType(['string' => 'mixed'])]
    public ?array $data;

    /**
     * @param array{
     *   id?: ?string,
     *   type?: ?value-of<WebhookEventEnvelopeType>,
     *   createdAt?: ?DateTime,
     *   organizationId?: ?string,
     *   clientId?: ?string,
     *   data?: ?array<string, mixed>,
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
