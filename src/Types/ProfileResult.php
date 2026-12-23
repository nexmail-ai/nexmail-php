<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class ProfileResult extends JsonSerializableType
{
    /**
     * @var ?string $profileId
     */
    #[JsonProperty('profileId')]
    public ?string $profileId;

    /**
     * @var ?bool $created True when this call created the profile
     */
    #[JsonProperty('created')]
    public ?bool $created;

    /**
     * @var ?array<string> $ignoredKeys Property keys that were not stored because they are reserved profile fields (email, phone, phone_number, first_name, last_name, $-prefixed); empty when none
     */
    #[JsonProperty('ignoredKeys'), ArrayType(['string'])]
    public ?array $ignoredKeys;

    /**
     * @param array{
     *   profileId?: ?string,
     *   created?: ?bool,
     *   ignoredKeys?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->profileId = $values['profileId'] ?? null;
        $this->created = $values['created'] ?? null;
        $this->ignoredKeys = $values['ignoredKeys'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
