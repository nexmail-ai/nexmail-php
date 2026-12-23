<?php

namespace Nexmail\Webhooks\Requests;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Webhooks\Types\SendTestDeliveryEventType;
use Nexmail\Core\Json\JsonProperty;

class SendTestDelivery extends JsonSerializableType
{
    /**
     * @var ?value-of<SendTestDeliveryEventType> $eventType Event type to send. Defaults to ping. Sending a real type delivers a payload with placeholder data, so use it to exercise your routing rather than your business logic.
     */
    #[JsonProperty('eventType')]
    public ?string $eventType;

    /**
     * @param array{
     *   eventType?: ?value-of<SendTestDeliveryEventType>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->eventType = $values['eventType'] ?? null;
    }
}
