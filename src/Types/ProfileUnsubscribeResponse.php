<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class ProfileUnsubscribeResponse extends JsonSerializableType
{
    /**
     * @var ?ProfileUnsubscribeResult $data
     */
    #[JsonProperty('data')]
    public ?ProfileUnsubscribeResult $data;

    /**
     * @param array{
     *   data?: ?ProfileUnsubscribeResult,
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
