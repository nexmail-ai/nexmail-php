<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class WebhookDelivery extends JsonSerializableType
{
    /**
     * @var ?string $id
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $eventId Stable across retries. Use it to deduplicate on your side.
     */
    #[JsonProperty('eventId')]
    public ?string $eventId;

    /**
     * @var ?string $eventType
     */
    #[JsonProperty('eventType')]
    public ?string $eventType;

    /**
     * @var ?value-of<WebhookDeliveryStatus> $status
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?float $attempts
     */
    #[JsonProperty('attempts')]
    public ?float $attempts;

    /**
     * @var ?float $responseStatus
     */
    #[JsonProperty('responseStatus')]
    public ?float $responseStatus;

    /**
     * @var ?string $errorMessage
     */
    #[JsonProperty('errorMessage')]
    public ?string $errorMessage;

    /**
     * @var ?string $nextAttemptAt
     */
    #[JsonProperty('nextAttemptAt')]
    public ?string $nextAttemptAt;

    /**
     * @var ?string $deliveredAt
     */
    #[JsonProperty('deliveredAt')]
    public ?string $deliveredAt;

    /**
     * @var ?string $createdAt
     */
    #[JsonProperty('createdAt')]
    public ?string $createdAt;

    /**
     * @param array{
     *   id?: ?string,
     *   eventId?: ?string,
     *   eventType?: ?string,
     *   status?: ?value-of<WebhookDeliveryStatus>,
     *   attempts?: ?float,
     *   responseStatus?: ?float,
     *   errorMessage?: ?string,
     *   nextAttemptAt?: ?string,
     *   deliveredAt?: ?string,
     *   createdAt?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->eventId = $values['eventId'] ?? null;
        $this->eventType = $values['eventType'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->attempts = $values['attempts'] ?? null;
        $this->responseStatus = $values['responseStatus'] ?? null;
        $this->errorMessage = $values['errorMessage'] ?? null;
        $this->nextAttemptAt = $values['nextAttemptAt'] ?? null;
        $this->deliveredAt = $values['deliveredAt'] ?? null;
        $this->createdAt = $values['createdAt'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
