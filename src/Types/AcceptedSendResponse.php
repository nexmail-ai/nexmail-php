<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class AcceptedSendResponse extends JsonSerializableType
{
    /**
     * @var ?AcceptedSend $data
     */
    #[JsonProperty('data')]
    public ?AcceptedSend $data;

    /**
     * @param array{
     *   data?: ?AcceptedSend,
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
