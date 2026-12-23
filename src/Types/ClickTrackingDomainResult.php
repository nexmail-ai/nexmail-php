<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class ClickTrackingDomainResult extends JsonSerializableType
{
    /**
     * @var ?ClickTrackingDomain $domain
     */
    #[JsonProperty('domain')]
    public ?ClickTrackingDomain $domain;

    /**
     * @param array{
     *   domain?: ?ClickTrackingDomain,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->domain = $values['domain'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
