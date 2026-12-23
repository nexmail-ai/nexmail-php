<?php

namespace Nexmail\Webhooks\Requests;

use Nexmail\Core\Json\JsonSerializableType;

class ListDeliveriesWebhooksRequest extends JsonSerializableType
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
     * @param array{
     *   limit?: ?int,
     *   offset?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->limit = $values['limit'] ?? null;
        $this->offset = $values['offset'] ?? null;
    }
}
