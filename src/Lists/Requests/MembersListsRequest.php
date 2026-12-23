<?php

namespace Nexmail\Lists\Requests;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Types\MemberStatus;

class MembersListsRequest extends JsonSerializableType
{
    /**
     * @var ?value-of<MemberStatus> $status Only members in this status; default all
     */
    public ?string $status;

    /**
     * @var ?string $cursor nextCursor from the previous page
     */
    public ?string $cursor;

    /**
     * @var ?int $limit
     */
    public ?int $limit;

    /**
     * @param array{
     *   status?: ?value-of<MemberStatus>,
     *   cursor?: ?string,
     *   limit?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->status = $values['status'] ?? null;
        $this->cursor = $values['cursor'] ?? null;
        $this->limit = $values['limit'] ?? null;
    }
}
