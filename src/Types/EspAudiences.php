<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class EspAudiences extends JsonSerializableType
{
    /**
     * @var ?array<EspAudience> $lists
     */
    #[JsonProperty('lists'), ArrayType([EspAudience::class])]
    public ?array $lists;

    /**
     * @var ?array<EspAudience> $segments
     */
    #[JsonProperty('segments'), ArrayType([EspAudience::class])]
    public ?array $segments;

    /**
     * @param array{
     *   lists?: ?array<EspAudience>,
     *   segments?: ?array<EspAudience>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->lists = $values['lists'] ?? null;
        $this->segments = $values['segments'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
