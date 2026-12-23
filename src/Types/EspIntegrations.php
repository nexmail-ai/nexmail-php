<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class EspIntegrations extends JsonSerializableType
{
    /**
     * @var ?bool $connected Whether any ESP is connected for this brand
     */
    #[JsonProperty('connected')]
    public ?bool $connected;

    /**
     * @var ?array<EspProvider> $providers Connected providers; first is default
     */
    #[JsonProperty('providers'), ArrayType([EspProvider::class])]
    public ?array $providers;

    /**
     * @param array{
     *   connected?: ?bool,
     *   providers?: ?array<EspProvider>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->connected = $values['connected'] ?? null;
        $this->providers = $values['providers'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
