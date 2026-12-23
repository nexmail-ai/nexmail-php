<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class PreflightResponse extends JsonSerializableType
{
    /**
     * @var ?PreflightResult $data
     */
    #[JsonProperty('data')]
    public ?PreflightResult $data;

    /**
     * @param array{
     *   data?: ?PreflightResult,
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
