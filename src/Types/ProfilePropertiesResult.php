<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class ProfilePropertiesResult extends JsonSerializableType
{
    /**
     * @var ?string $profileId
     */
    #[JsonProperty('profileId')]
    public ?string $profileId;

    /**
     * @var ?array<string> $changed Keys whose value changed
     */
    #[JsonProperty('changed'), ArrayType(['string'])]
    public ?array $changed;

    /**
     * @var ?array<string, mixed> $properties The profile's custom properties after the update
     */
    #[JsonProperty('properties'), ArrayType(['string' => 'mixed'])]
    public ?array $properties;

    /**
     * @var ?array<string> $ignoredKeys Property keys that were not stored because they are reserved profile fields (email, phone, phone_number, first_name, last_name, $-prefixed); empty when none
     */
    #[JsonProperty('ignoredKeys'), ArrayType(['string'])]
    public ?array $ignoredKeys;

    /**
     * @param array{
     *   profileId?: ?string,
     *   changed?: ?array<string>,
     *   properties?: ?array<string, mixed>,
     *   ignoredKeys?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->profileId = $values['profileId'] ?? null;
        $this->changed = $values['changed'] ?? null;
        $this->properties = $values['properties'] ?? null;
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
