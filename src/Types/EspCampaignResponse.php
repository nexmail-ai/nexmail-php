<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class EspCampaignResponse extends JsonSerializableType
{
    /**
     * @var ?EspCampaignResult $data
     */
    #[JsonProperty('data')]
    public ?EspCampaignResult $data;

    /**
     * @param array{
     *   data?: ?EspCampaignResult,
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
