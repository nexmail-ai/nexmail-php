<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class SavedUser extends JsonSerializableType
{
    /**
     * @var ?string $userId
     */
    #[JsonProperty('userId')]
    public ?string $userId;

    /**
     * @var ?string $profileId nexmail's id for the person
     */
    #[JsonProperty('profileId')]
    public ?string $profileId;

    /**
     * @var ?array<string> $ignoredKeys Reserved property keys (email, first_name and so on) that were not stored
     */
    #[JsonProperty('ignoredKeys'), ArrayType(['string'])]
    public ?array $ignoredKeys;

    /**
     * @param array{
     *   userId?: ?string,
     *   profileId?: ?string,
     *   ignoredKeys?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->userId = $values['userId'] ?? null;
        $this->profileId = $values['profileId'] ?? null;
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
