<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class WebhookEndpointWithSecret extends JsonSerializableType
{
    /**
     * @var ?string $id
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $url Destination URL. Must be https.
     */
    #[JsonProperty('url')]
    public ?string $url;

    /**
     * @var ?string $description
     */
    #[JsonProperty('description')]
    public ?string $description;

    /**
     * @var ?array<value-of<WebhookEndpointWithSecretEnabledEventsItem>> $enabledEvents Event types delivered to this endpoint
     */
    #[JsonProperty('enabledEvents'), ArrayType(['string'])]
    public ?array $enabledEvents;

    /**
     * @var ?string $clientId Restricts delivery to one brand. Null means every brand in the organization.
     */
    #[JsonProperty('clientId')]
    public ?string $clientId;

    /**
     * @var ?value-of<WebhookEndpointWithSecretStatus> $status Automatically set to disabled after sustained delivery failures, or when the endpoint returns 410 Gone. PATCH it back to active to resume.
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?float $consecutiveFailures Consecutive failed deliveries; resets on any success.
     */
    #[JsonProperty('consecutiveFailures')]
    public ?float $consecutiveFailures;

    /**
     * @var ?string $lastSuccessAt
     */
    #[JsonProperty('lastSuccessAt')]
    public ?string $lastSuccessAt;

    /**
     * @var ?string $lastFailureAt
     */
    #[JsonProperty('lastFailureAt')]
    public ?string $lastFailureAt;

    /**
     * @var ?string $createdAt
     */
    #[JsonProperty('createdAt')]
    public ?string $createdAt;

    /**
     * @var ?string $secret Signing secret, shown once. Verify each delivery by computing HMAC-SHA256 over "<timestamp>.<rawBody>" using this value and comparing against the v1 field of the NexMail-Signature header.
     */
    #[JsonProperty('secret')]
    public ?string $secret;

    /**
     * @param array{
     *   id?: ?string,
     *   url?: ?string,
     *   description?: ?string,
     *   enabledEvents?: ?array<value-of<WebhookEndpointWithSecretEnabledEventsItem>>,
     *   clientId?: ?string,
     *   status?: ?value-of<WebhookEndpointWithSecretStatus>,
     *   consecutiveFailures?: ?float,
     *   lastSuccessAt?: ?string,
     *   lastFailureAt?: ?string,
     *   createdAt?: ?string,
     *   secret?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->url = $values['url'] ?? null;
        $this->description = $values['description'] ?? null;
        $this->enabledEvents = $values['enabledEvents'] ?? null;
        $this->clientId = $values['clientId'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->consecutiveFailures = $values['consecutiveFailures'] ?? null;
        $this->lastSuccessAt = $values['lastSuccessAt'] ?? null;
        $this->lastFailureAt = $values['lastFailureAt'] ?? null;
        $this->createdAt = $values['createdAt'] ?? null;
        $this->secret = $values['secret'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
