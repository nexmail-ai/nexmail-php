<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class Profiles extends JsonSerializableType
{
    /**
     * @var ?array<ProfileDetail> $profiles Every profile of the brand with this address, oldest first (a brand can hold one person as a store, an ESP and a nexmail row); empty when none
     */
    #[JsonProperty('profiles'), ArrayType([ProfileDetail::class])]
    public ?array $profiles;

    /**
     * @param array{
     *   profiles?: ?array<ProfileDetail>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->profiles = $values['profiles'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
