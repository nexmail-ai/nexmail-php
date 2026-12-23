<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class EspAudiencesResponse extends JsonSerializableType
{
    /**
     * @var ?EspAudiences $data
     */
    #[JsonProperty('data')]
    public ?EspAudiences $data;

    /**
     * @param array{
     *   data?: ?EspAudiences,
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
