<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class CampaignAudiencePath extends JsonSerializableType
{
    /**
     * @var ?string $name Label for this path in the ESP (defaults to 'Audience N')
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var array<string> $includeAudienceIds Audience IDs this path sends to
     */
    #[JsonProperty('includeAudienceIds'), ArrayType(['string'])]
    public array $includeAudienceIds;

    /**
     * @var ?array<string> $excludeAudienceIds Audience IDs excluded from this path
     */
    #[JsonProperty('excludeAudienceIds'), ArrayType(['string'])]
    public ?array $excludeAudienceIds;

    /**
     * @var ?string $templateId nexmail template this path's email is built from. Defaults to the request's templateId. Must belong to the same brand.
     */
    #[JsonProperty('templateId')]
    public ?string $templateId;

    /**
     * @var ?string $subject Subject line for this path's email. Defaults to the path template's subject line, else the request's subject.
     */
    #[JsonProperty('subject')]
    public ?string $subject;

    /**
     * @var ?string $previewText Preview text for this path's email. Defaults to the path template's preview text, else the request's previewText.
     */
    #[JsonProperty('previewText')]
    public ?string $previewText;

    /**
     * @param array{
     *   includeAudienceIds: array<string>,
     *   name?: ?string,
     *   excludeAudienceIds?: ?array<string>,
     *   templateId?: ?string,
     *   subject?: ?string,
     *   previewText?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->name = $values['name'] ?? null;
        $this->includeAudienceIds = $values['includeAudienceIds'];
        $this->excludeAudienceIds = $values['excludeAudienceIds'] ?? null;
        $this->templateId = $values['templateId'] ?? null;
        $this->subject = $values['subject'] ?? null;
        $this->previewText = $values['previewText'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
