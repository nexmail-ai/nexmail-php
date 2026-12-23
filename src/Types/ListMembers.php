<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class ListMembers extends JsonSerializableType
{
    /**
     * @var ?array<ListMember> $members Oldest first
     */
    #[JsonProperty('members'), ArrayType([ListMember::class])]
    public ?array $members;

    /**
     * @var ?string $nextCursor Pass as cursor for the next page; null on the last
     */
    #[JsonProperty('nextCursor')]
    public ?string $nextCursor;

    /**
     * @param array{
     *   members?: ?array<ListMember>,
     *   nextCursor?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->members = $values['members'] ?? null;
        $this->nextCursor = $values['nextCursor'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
