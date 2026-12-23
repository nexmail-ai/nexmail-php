<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class AcceptedSends extends JsonSerializableType
{
    /**
     * @var ?array<AcceptedSend> $sends One per send, in your order
     */
    #[JsonProperty('sends'), ArrayType([AcceptedSend::class])]
    public ?array $sends;

    /**
     * @param array{
     *   sends?: ?array<AcceptedSend>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->sends = $values['sends'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
