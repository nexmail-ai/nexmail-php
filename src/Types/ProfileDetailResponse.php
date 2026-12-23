<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class ProfileDetailResponse extends JsonSerializableType
{
    /**
     * @var ?ProfileDetail $data
     */
    #[JsonProperty('data')]
    public ?ProfileDetail $data;

    /**
     * @param array{
     *   data?: ?ProfileDetail,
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
