<?php

namespace Nexmail\Esp\Requests;

use Nexmail\Core\Json\JsonSerializableType;

class AudiencesEspRequest extends JsonSerializableType
{
    /**
     * @var ?string $espProvider
     */
    public ?string $espProvider;

    /**
     * @var ?string $search Filter audiences by name. Matches across the whole account, not just one page.
     */
    public ?string $search;

    /**
     * @var ?int $limit Maximum audiences to return (default 200, max 500).
     */
    public ?int $limit;

    /**
     * @param array{
     *   espProvider?: ?string,
     *   search?: ?string,
     *   limit?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->espProvider = $values['espProvider'] ?? null;
        $this->search = $values['search'] ?? null;
        $this->limit = $values['limit'] ?? null;
    }
}
