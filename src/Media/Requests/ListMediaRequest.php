<?php

namespace Nexmail\Media\Requests;

use Nexmail\Core\Json\JsonSerializableType;

class ListMediaRequest extends JsonSerializableType
{
    /**
     * @var ?string $category e.g. product, lifestyle, logo
     */
    public ?string $category;

    /**
     * @var ?int $limit Max 200, default 60
     */
    public ?int $limit;

    /**
     * @var ?int $offset
     */
    public ?int $offset;

    /**
     * @param array{
     *   category?: ?string,
     *   limit?: ?int,
     *   offset?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->category = $values['category'] ?? null;
        $this->limit = $values['limit'] ?? null;
        $this->offset = $values['offset'] ?? null;
    }
}
