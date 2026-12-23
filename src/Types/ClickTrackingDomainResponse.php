<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class ClickTrackingDomainResponse extends JsonSerializableType
{
    /**
     * @var ?ClickTrackingDomainResult $data
     */
    #[JsonProperty('data')]
    public ?ClickTrackingDomainResult $data;

    /**
     * @param array{
     *   data?: ?ClickTrackingDomainResult,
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
