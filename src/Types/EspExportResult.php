<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use DateTime;
use Nexmail\Core\Types\Date;

class EspExportResult extends JsonSerializableType
{
    /**
     * @var ?bool $success
     */
    #[JsonProperty('success')]
    public ?bool $success;

    /**
     * @var ?string $espTemplateId
     */
    #[JsonProperty('espTemplateId')]
    public ?string $espTemplateId;

    /**
     * @var ?string $espProvider
     */
    #[JsonProperty('espProvider')]
    public ?string $espProvider;

    /**
     * @var ?DateTime $exportedAt
     */
    #[JsonProperty('exportedAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $exportedAt;

    /**
     * @var ?string $editUrl
     */
    #[JsonProperty('editUrl')]
    public ?string $editUrl;

    /**
     * @var ?bool $wasUpdate True when an existing ESP template was patched
     */
    #[JsonProperty('wasUpdate')]
    public ?bool $wasUpdate;

    /**
     * @var ?string $editorType Editor type actually used
     */
    #[JsonProperty('editorType')]
    public ?string $editorType;

    /**
     * @param array{
     *   success?: ?bool,
     *   espTemplateId?: ?string,
     *   espProvider?: ?string,
     *   exportedAt?: ?DateTime,
     *   editUrl?: ?string,
     *   wasUpdate?: ?bool,
     *   editorType?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->success = $values['success'] ?? null;
        $this->espTemplateId = $values['espTemplateId'] ?? null;
        $this->espProvider = $values['espProvider'] ?? null;
        $this->exportedAt = $values['exportedAt'] ?? null;
        $this->editUrl = $values['editUrl'] ?? null;
        $this->wasUpdate = $values['wasUpdate'] ?? null;
        $this->editorType = $values['editorType'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
