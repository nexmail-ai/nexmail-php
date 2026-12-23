<?php

namespace Nexmail\Brands\Requests;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class TriggerExtraction extends JsonSerializableType
{
    /**
     * @var ?string $websiteUrl Website to extract from. Defaults to the brand website already on file.
     */
    #[JsonProperty('websiteUrl')]
    public ?string $websiteUrl;

    /**
     * @param array{
     *   websiteUrl?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->websiteUrl = $values['websiteUrl'] ?? null;
    }
}
