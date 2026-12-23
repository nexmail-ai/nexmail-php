<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class UsersBatchResponse extends JsonSerializableType
{
    /**
     * @var ?UsersBatchResult $data
     */
    #[JsonProperty('data')]
    public ?UsersBatchResult $data;

    /**
     * @param array{
     *   data?: ?UsersBatchResult,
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
