<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class PrivacyRequestResponse extends JsonSerializableType
{
    /**
     * @var ?PrivacyRequest $data
     */
    #[JsonProperty('data')]
    public ?PrivacyRequest $data;

    /**
     * @param array{
     *   data?: ?PrivacyRequest,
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
