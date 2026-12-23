<?php

namespace Nexmail\Knowledge\Requests;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Knowledge\Types\ListKnowledgeRequestStatus;
use Nexmail\Knowledge\Types\ListKnowledgeRequestType;

class ListKnowledgeRequest extends JsonSerializableType
{
    /**
     * @var ?value-of<ListKnowledgeRequestStatus> $status
     */
    public ?string $status;

    /**
     * @var ?value-of<ListKnowledgeRequestType> $type
     */
    public ?string $type;

    /**
     * @var ?string $search Matches the statement text
     */
    public ?string $search;

    /**
     * @var ?int $limit Max 200, default 50
     */
    public ?int $limit;

    /**
     * @var ?int $offset
     */
    public ?int $offset;

    /**
     * @param array{
     *   status?: ?value-of<ListKnowledgeRequestStatus>,
     *   type?: ?value-of<ListKnowledgeRequestType>,
     *   search?: ?string,
     *   limit?: ?int,
     *   offset?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->status = $values['status'] ?? null;
        $this->type = $values['type'] ?? null;
        $this->search = $values['search'] ?? null;
        $this->limit = $values['limit'] ?? null;
        $this->offset = $values['offset'] ?? null;
    }
}
