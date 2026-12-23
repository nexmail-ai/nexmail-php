<?php

namespace Nexmail\Users\Requests;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Types\UserBatchItem;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class UsersBatchInput extends JsonSerializableType
{
    /**
     * @var array<UserBatchItem> $users
     */
    #[JsonProperty('users'), ArrayType([UserBatchItem::class])]
    public array $users;

    /**
     * @param array{
     *   users: array<UserBatchItem>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->users = $values['users'];
    }
}
