<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class SendingDomainResponse extends JsonSerializableType
{
    /**
     * @var ?SendingDomainState $data
     */
    #[JsonProperty('data')]
    public ?SendingDomainState $data;

    /**
     * @param array{
     *   data?: ?SendingDomainState,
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
