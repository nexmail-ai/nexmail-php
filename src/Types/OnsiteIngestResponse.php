<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class OnsiteIngestResponse extends JsonSerializableType
{
    /**
     * @var ?OnsiteIngestResult $data
     */
    #[JsonProperty('data')]
    public ?OnsiteIngestResult $data;

    /**
     * @param array{
     *   data?: ?OnsiteIngestResult,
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
