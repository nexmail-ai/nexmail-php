<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class WebhookEndpointResponse extends JsonSerializableType
{
    /**
     * @var ?WebhookEndpoint $data
     */
    #[JsonProperty('data')]
    public ?WebhookEndpoint $data;

    /**
     * @param array{
     *   data?: ?WebhookEndpoint,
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
