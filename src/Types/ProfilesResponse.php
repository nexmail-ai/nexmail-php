<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class ProfilesResponse extends JsonSerializableType
{
    /**
     * @var ?Profiles $data
     */
    #[JsonProperty('data')]
    public ?Profiles $data;

    /**
     * @param array{
     *   data?: ?Profiles,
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
