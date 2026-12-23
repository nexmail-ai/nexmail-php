<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class EspExportResponse extends JsonSerializableType
{
    /**
     * @var ?EspExportResult $data
     */
    #[JsonProperty('data')]
    public ?EspExportResult $data;

    /**
     * @param array{
     *   data?: ?EspExportResult,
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
