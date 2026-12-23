<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class EspIntegrationsResponse extends JsonSerializableType
{
    /**
     * @var ?EspIntegrations $data
     */
    #[JsonProperty('data')]
    public ?EspIntegrations $data;

    /**
     * @param array{
     *   data?: ?EspIntegrations,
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
