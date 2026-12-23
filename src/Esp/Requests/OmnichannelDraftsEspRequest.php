<?php

namespace Nexmail\Esp\Requests;

use Nexmail\Core\Json\JsonSerializableType;

class OmnichannelDraftsEspRequest extends JsonSerializableType
{
    /**
     * @var ?string $espProvider
     */
    public ?string $espProvider;

    /**
     * @param array{
     *   espProvider?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->espProvider = $values['espProvider'] ?? null;
    }
}
