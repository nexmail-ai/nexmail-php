<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class OmnichannelDraftPath extends JsonSerializableType
{
    /**
     * @var ?string $espMessageId The path's email message id in the ESP
     */
    #[JsonProperty('espMessageId')]
    public ?string $espMessageId;

    /**
     * @var ?string $name Message name in the ESP
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?string $nexmailTemplateId nexmail template the email was built from
     */
    #[JsonProperty('nexmailTemplateId')]
    public ?string $nexmailTemplateId;

    /**
     * @var ?array<string> $includeAudienceIds
     */
    #[JsonProperty('includeAudienceIds'), ArrayType(['string'])]
    public ?array $includeAudienceIds;

    /**
     * @var ?array<string> $excludeAudienceIds
     */
    #[JsonProperty('excludeAudienceIds'), ArrayType(['string'])]
    public ?array $excludeAudienceIds;

    /**
     * @param array{
     *   espMessageId?: ?string,
     *   name?: ?string,
     *   nexmailTemplateId?: ?string,
     *   includeAudienceIds?: ?array<string>,
     *   excludeAudienceIds?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->espMessageId = $values['espMessageId'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->nexmailTemplateId = $values['nexmailTemplateId'] ?? null;
        $this->includeAudienceIds = $values['includeAudienceIds'] ?? null;
        $this->excludeAudienceIds = $values['excludeAudienceIds'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
