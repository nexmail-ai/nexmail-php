<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class EspExportRecord extends JsonSerializableType
{
    /**
     * @var ?string $templateId
     */
    #[JsonProperty('templateId')]
    public ?string $templateId;

    /**
     * @var ?string $espProvider
     */
    #[JsonProperty('espProvider')]
    public ?string $espProvider;

    /**
     * @var ?string $espTemplateId
     */
    #[JsonProperty('espTemplateId')]
    public ?string $espTemplateId;

    /**
     * @var ?string $editorType 'code' or 'hybrid'
     */
    #[JsonProperty('editorType')]
    public ?string $editorType;

    /**
     * @var ?string $editUrl Edit URL in the ESP
     */
    #[JsonProperty('editUrl')]
    public ?string $editUrl;

    /**
     * @var ?string $updatedAt ISO 8601
     */
    #[JsonProperty('updatedAt')]
    public ?string $updatedAt;

    /**
     * @param array{
     *   templateId?: ?string,
     *   espProvider?: ?string,
     *   espTemplateId?: ?string,
     *   editorType?: ?string,
     *   editUrl?: ?string,
     *   updatedAt?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->templateId = $values['templateId'] ?? null;
        $this->espProvider = $values['espProvider'] ?? null;
        $this->espTemplateId = $values['espTemplateId'] ?? null;
        $this->editorType = $values['editorType'] ?? null;
        $this->editUrl = $values['editUrl'] ?? null;
        $this->updatedAt = $values['updatedAt'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
