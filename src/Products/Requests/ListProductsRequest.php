<?php

namespace Nexmail\Products\Requests;

use Nexmail\Core\Json\JsonSerializableType;

class ListProductsRequest extends JsonSerializableType
{
    /**
     * @var ?string $q Search query. Omit to list the whole catalog.
     */
    public ?string $q;

    /**
     * @var ?int $limit Max 250, default 50
     */
    public ?int $limit;

    /**
     * @var ?int $offset Ignored when q is present
     */
    public ?int $offset;

    /**
     * @param array{
     *   q?: ?string,
     *   limit?: ?int,
     *   offset?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->q = $values['q'] ?? null;
        $this->limit = $values['limit'] ?? null;
        $this->offset = $values['offset'] ?? null;
    }
}
