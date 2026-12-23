<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class ProfileConsentChange extends JsonSerializableType
{
    /**
     * @var ?string $source Where the request came from, stored on the consent record. Default 'api'.
     */
    #[JsonProperty('source')]
    public ?string $source;

    /**
     * @var ?string $ipAddress The person's IP address, when they asked themselves
     */
    #[JsonProperty('ipAddress')]
    public ?string $ipAddress;

    /**
     * @var ?string $userAgent The person's user agent
     */
    #[JsonProperty('userAgent')]
    public ?string $userAgent;

    /**
     * @param array{
     *   source?: ?string,
     *   ipAddress?: ?string,
     *   userAgent?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->source = $values['source'] ?? null;
        $this->ipAddress = $values['ipAddress'] ?? null;
        $this->userAgent = $values['userAgent'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
