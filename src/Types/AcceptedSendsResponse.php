<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class AcceptedSendsResponse extends JsonSerializableType
{
    /**
     * @var ?AcceptedSends $data
     */
    #[JsonProperty('data')]
    public ?AcceptedSends $data;

    /**
     * @param array{
     *   data?: ?AcceptedSends,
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
