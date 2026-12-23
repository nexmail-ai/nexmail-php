<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class EspOmnichannelDraftsResponse extends JsonSerializableType
{
    /**
     * @var ?OmnichannelDraftListResponse $data
     */
    #[JsonProperty('data')]
    public ?OmnichannelDraftListResponse $data;

    /**
     * @param array{
     *   data?: ?OmnichannelDraftListResponse,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->data = $values['data'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
