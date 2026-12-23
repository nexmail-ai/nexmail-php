<?php

namespace Nexmail\Esp\Requests;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;
use Nexmail\Esp\Types\EspAddOmnichannelPathEditorType;
use Nexmail\Esp\Types\EspAddOmnichannelPathComplianceFooter;
use Nexmail\Esp\Types\EspAddOmnichannelPathMode;

class EspAddOmnichannelPath extends JsonSerializableType
{
    /**
     * @var ?string $espProvider ESP provider. If omitted, uses the first connected ESP.
     */
    #[JsonProperty('espProvider')]
    public ?string $espProvider;

    /**
     * @var string $templateId nexmail template for this email
     */
    #[JsonProperty('templateId')]
    public string $templateId;

    /**
     * @var ?string $name Path label in the ESP; defaults to the template's name
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?string $subject Defaults to the template's subject line
     */
    #[JsonProperty('subject')]
    public ?string $subject;

    /**
     * @var ?string $previewText Defaults to the template's preview text
     */
    #[JsonProperty('previewText')]
    public ?string $previewText;

    /**
     * @var array<string> $includeAudienceIds Audience IDs this email sends to
     */
    #[JsonProperty('includeAudienceIds'), ArrayType(['string'])]
    public array $includeAudienceIds;

    /**
     * @var ?array<string> $excludeAudienceIds
     */
    #[JsonProperty('excludeAudienceIds'), ArrayType(['string'])]
    public ?array $excludeAudienceIds;

    /**
     * @var ?value-of<EspAddOmnichannelPathEditorType> $editorType
     */
    #[JsonProperty('editorType')]
    public ?string $editorType;

    /**
     * @var ?value-of<EspAddOmnichannelPathComplianceFooter> $complianceFooter When 'auto', a minimal live unsubscribe footer is appended if the template has none, instead of rejecting with NO_UNSUBSCRIBE_LINK.
     */
    #[JsonProperty('complianceFooter')]
    public ?string $complianceFooter;

    /**
     * @var ?value-of<EspAddOmnichannelPathMode> $mode How the template sync treats a copy already in the ESP: 'update' (default) edits it in place, 'create_new' adds another.
     */
    #[JsonProperty('mode')]
    public ?string $mode;

    /**
     * @param array{
     *   templateId: string,
     *   includeAudienceIds: array<string>,
     *   espProvider?: ?string,
     *   name?: ?string,
     *   subject?: ?string,
     *   previewText?: ?string,
     *   excludeAudienceIds?: ?array<string>,
     *   editorType?: ?value-of<EspAddOmnichannelPathEditorType>,
     *   complianceFooter?: ?value-of<EspAddOmnichannelPathComplianceFooter>,
     *   mode?: ?value-of<EspAddOmnichannelPathMode>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->espProvider = $values['espProvider'] ?? null;
        $this->templateId = $values['templateId'];
        $this->name = $values['name'] ?? null;
        $this->subject = $values['subject'] ?? null;
        $this->previewText = $values['previewText'] ?? null;
        $this->includeAudienceIds = $values['includeAudienceIds'];
        $this->excludeAudienceIds = $values['excludeAudienceIds'] ?? null;
        $this->editorType = $values['editorType'] ?? null;
        $this->complianceFooter = $values['complianceFooter'] ?? null;
        $this->mode = $values['mode'] ?? null;
    }
}
