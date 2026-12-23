<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class ProfileSuppressResponse extends JsonSerializableType
{
    /**
     * @var ?ProfileSuppressResult $data
     */
    #[JsonProperty('data')]
    public ?ProfileSuppressResult $data;

    /**
     * @param array{
     *   data?: ?ProfileSuppressResult,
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
