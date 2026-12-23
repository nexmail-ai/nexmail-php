<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class SavedUserResponse extends JsonSerializableType
{
    /**
     * @var ?SavedUser $data
     */
    #[JsonProperty('data')]
    public ?SavedUser $data;

    /**
     * @param array{
     *   data?: ?SavedUser,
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
