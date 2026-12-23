<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class UserBatchResult extends JsonSerializableType
{
    /**
     * @var ?string $userId
     */
    #[JsonProperty('userId')]
    public ?string $userId;

    /**
     * @var ?string $profileId Null with an error
     */
    #[JsonProperty('profileId')]
    public ?string $profileId;

    /**
     * @var ?array<string> $ignoredKeys
     */
    #[JsonProperty('ignoredKeys'), ArrayType(['string'])]
    public ?array $ignoredKeys;

    /**
     * @var ?UserProblem $error
     */
    #[JsonProperty('error')]
    public ?UserProblem $error;

    /**
     * @param array{
     *   userId?: ?string,
     *   profileId?: ?string,
     *   ignoredKeys?: ?array<string>,
     *   error?: ?UserProblem,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->userId = $values['userId'] ?? null;
        $this->profileId = $values['profileId'] ?? null;
        $this->ignoredKeys = $values['ignoredKeys'] ?? null;
        $this->error = $values['error'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
