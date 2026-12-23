<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class WebhookEndpointList extends JsonSerializableType
{
    /**
     * @var ?array<WebhookEndpoint> $data
     */
    #[JsonProperty('data'), ArrayType([WebhookEndpoint::class])]
    public ?array $data;

    /**
     * @var ?float $total
     */
    #[JsonProperty('total')]
    public ?float $total;

    /**
     * @param array{
     *   data?: ?array<WebhookEndpoint>,
     *   total?: ?float,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->data = $values['data'] ?? null;
        $this->total = $values['total'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
