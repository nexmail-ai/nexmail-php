<?php

namespace Nexmail\Tickets\Requests;

use Nexmail\Core\Json\JsonSerializableType;

class ListTicketsRequest extends JsonSerializableType
{
    /**
     * @var ?int $limit Max 100, default 50
     */
    public ?int $limit;

    /**
     * @var ?int $offset
     */
    public ?int $offset;

    /**
     * @var ?string $externalId Only the ticket commissioned with this externalId
     */
    public ?string $externalId;

    /**
     * @param array{
     *   limit?: ?int,
     *   offset?: ?int,
     *   externalId?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->limit = $values['limit'] ?? null;
        $this->offset = $values['offset'] ?? null;
        $this->externalId = $values['externalId'] ?? null;
    }
}
