<?php

namespace Nexmail\Webhooks\Requests;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Webhooks\Types\UpdateWebhookEnabledEventsItem;
use Nexmail\Core\Types\ArrayType;
use Nexmail\Webhooks\Types\UpdateWebhookStatus;

class UpdateWebhook extends JsonSerializableType
{
    /**
     * @var ?string $url Destination URL. Must be https.
     */
    #[JsonProperty('url')]
    public ?string $url;

    /**
     * @var ?array<value-of<UpdateWebhookEnabledEventsItem>> $enabledEvents
     */
    #[JsonProperty('enabledEvents'), ArrayType(['string'])]
    public ?array $enabledEvents;

    /**
     * @var ?string $description Free-text label
     */
    #[JsonProperty('description')]
    public ?string $description;

    /**
     * @var ?value-of<UpdateWebhookStatus> $status Set to active to resume delivery on an auto-disabled endpoint.
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @param array{
     *   url?: ?string,
     *   enabledEvents?: ?array<value-of<UpdateWebhookEnabledEventsItem>>,
     *   description?: ?string,
     *   status?: ?value-of<UpdateWebhookStatus>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->url = $values['url'] ?? null;
        $this->enabledEvents = $values['enabledEvents'] ?? null;
        $this->description = $values['description'] ?? null;
        $this->status = $values['status'] ?? null;
    }
}
