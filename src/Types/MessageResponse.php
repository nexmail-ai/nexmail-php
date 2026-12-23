<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class MessageResponse extends JsonSerializableType
{
    /**
     * @var ?Message $data
     */
    #[JsonProperty('data')]
    public ?Message $data;

    /**
     * @param array{
     *   data?: ?Message,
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
