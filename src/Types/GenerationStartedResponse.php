<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class GenerationStartedResponse extends JsonSerializableType
{
    /**
     * @var ?GenerationStarted $data
     */
    #[JsonProperty('data')]
    public ?GenerationStarted $data;

    /**
     * @param array{
     *   data?: ?GenerationStarted,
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
