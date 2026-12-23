<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class EspAddOmnichannelPathResponse extends JsonSerializableType
{
    /**
     * @var ?AddOmnichannelPathResponse $data
     */
    #[JsonProperty('data')]
    public ?AddOmnichannelPathResponse $data;

    /**
     * @param array{
     *   data?: ?AddOmnichannelPathResponse,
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
