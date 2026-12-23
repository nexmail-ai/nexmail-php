<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class EspProvider extends JsonSerializableType
{
    /**
     * @var ?string $provider Provider identifier, e.g. klaviyo, mailchimp
     */
    #[JsonProperty('provider')]
    public ?string $provider;

    /**
     * @var ?string $displayName Display name
     */
    #[JsonProperty('displayName')]
    public ?string $displayName;

    /**
     * @var ?array<string, mixed> $capabilities What this provider supports: template export, campaign creation, audiences
     */
    #[JsonProperty('capabilities'), ArrayType(['string' => 'mixed'])]
    public ?array $capabilities;

    /**
     * @param array{
     *   provider?: ?string,
     *   displayName?: ?string,
     *   capabilities?: ?array<string, mixed>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->provider = $values['provider'] ?? null;
        $this->displayName = $values['displayName'] ?? null;
        $this->capabilities = $values['capabilities'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
