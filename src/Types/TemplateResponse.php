<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class TemplateResponse extends JsonSerializableType
{
    /**
     * @var ?Template $data
     */
    #[JsonProperty('data')]
    public ?Template $data;

    /**
     * @param array{
     *   data?: ?Template,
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
