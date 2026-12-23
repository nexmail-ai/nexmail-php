<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class UsersBatchResult extends JsonSerializableType
{
    /**
     * @var ?array<UserBatchResult> $users One per user, in your order
     */
    #[JsonProperty('users'), ArrayType([UserBatchResult::class])]
    public ?array $users;

    /**
     * @param array{
     *   users?: ?array<UserBatchResult>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->users = $values['users'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
