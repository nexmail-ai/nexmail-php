<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class MediaResponse extends JsonSerializableType
{
    /**
     * @var ?MediaAsset $data
     */
    #[JsonProperty('data')]
    public ?MediaAsset $data;

    /**
     * @param array{
     *   data?: ?MediaAsset,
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
