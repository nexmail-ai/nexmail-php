<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use DateTime;
use Nexmail\Core\Types\Date;

class BrandExtraction extends JsonSerializableType
{
    /**
     * @var ?value-of<BrandExtractionStatus> $status
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?DateTime $extractedAt
     */
    #[JsonProperty('extractedAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $extractedAt;

    /**
     * @var ?string $sourceUrl URL the data was extracted from
     */
    #[JsonProperty('sourceUrl')]
    public ?string $sourceUrl;

    /**
     * @param array{
     *   status?: ?value-of<BrandExtractionStatus>,
     *   extractedAt?: ?DateTime,
     *   sourceUrl?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->status = $values['status'] ?? null;
        $this->extractedAt = $values['extractedAt'] ?? null;
        $this->sourceUrl = $values['sourceUrl'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
