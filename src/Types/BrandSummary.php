<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class BrandSummary extends JsonSerializableType
{
    /**
     * @var ?string $id
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $name
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?string $website
     */
    #[JsonProperty('website')]
    public ?string $website;

    /**
     * @var ?value-of<BrandSummaryExtractionStatus> $extractionStatus
     */
    #[JsonProperty('extractionStatus')]
    public ?string $extractionStatus;

    /**
     * @param array{
     *   id?: ?string,
     *   name?: ?string,
     *   website?: ?string,
     *   extractionStatus?: ?value-of<BrandSummaryExtractionStatus>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->website = $values['website'] ?? null;
        $this->extractionStatus = $values['extractionStatus'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
