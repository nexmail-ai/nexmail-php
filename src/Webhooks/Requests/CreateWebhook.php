<?php

namespace Nexmail\Webhooks\Requests;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Webhooks\Types\CreateWebhookEnabledEventsItem;
use Nexmail\Core\Types\ArrayType;

class CreateWebhook extends JsonSerializableType
{
    /**
     * @var string $url Destination URL. Must be https.
     */
    #[JsonProperty('url')]
    public string $url;

    /**
     * @var array<value-of<CreateWebhookEnabledEventsItem>> $enabledEvents Event types to deliver. At least one.
     */
    #[JsonProperty('enabledEvents'), ArrayType(['string'])]
    public array $enabledEvents;

    /**
     * @var ?string $clientId Restrict delivery to a single brand. Omit to receive events for every brand.
     */
    #[JsonProperty('clientId')]
    public ?string $clientId;

    /**
     * @var ?string $description Free-text label to help you tell endpoints apart
     */
    #[JsonProperty('description')]
    public ?string $description;

    /**
     * @param array{
     *   url: string,
     *   enabledEvents: array<value-of<CreateWebhookEnabledEventsItem>>,
     *   clientId?: ?string,
     *   description?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->url = $values['url'];
        $this->enabledEvents = $values['enabledEvents'];
        $this->clientId = $values['clientId'] ?? null;
        $this->description = $values['description'] ?? null;
    }
}
