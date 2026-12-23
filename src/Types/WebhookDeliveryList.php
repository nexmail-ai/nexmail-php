<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class WebhookDeliveryList extends JsonSerializableType
{
    /**
     * @var ?array<WebhookDelivery> $data
     */
    #[JsonProperty('data'), ArrayType([WebhookDelivery::class])]
    public ?array $data;

    /**
     * @var ?float $total Total deliveries recorded for this endpoint
     */
    #[JsonProperty('total')]
    public ?float $total;

    /**
     * @var ?bool $hasMore
     */
    #[JsonProperty('hasMore')]
    public ?bool $hasMore;

    /**
     * @param array{
     *   data?: ?array<WebhookDelivery>,
     *   total?: ?float,
     *   hasMore?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->data = $values['data'] ?? null;
        $this->total = $values['total'] ?? null;
        $this->hasMore = $values['hasMore'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
