<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class WebhookEndpointWithSecretResponse extends JsonSerializableType
{
    /**
     * @var ?WebhookEndpointWithSecret $data
     */
    #[JsonProperty('data')]
    public ?WebhookEndpointWithSecret $data;

    /**
     * @param array{
     *   data?: ?WebhookEndpointWithSecret,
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
