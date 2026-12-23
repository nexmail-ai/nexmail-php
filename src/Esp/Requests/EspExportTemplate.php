<?php

namespace Nexmail\Esp\Requests;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Esp\Types\EspExportTemplateMode;
use Nexmail\Esp\Types\EspExportTemplateEditorType;
use Nexmail\Esp\Types\EspExportTemplateComplianceFooter;

class EspExportTemplate extends JsonSerializableType
{
    /**
     * @var string $templateId nexmail template id to export
     */
    #[JsonProperty('templateId')]
    public string $templateId;

    /**
     * @var ?string $espProvider Target provider. Omit to use the first connected ESP.
     */
    #[JsonProperty('espProvider')]
    public ?string $espProvider;

    /**
     * @var ?value-of<EspExportTemplateMode> $mode 'update' patches the previously-exported ESP template in place; 'create_new' creates a fresh one.
     */
    #[JsonProperty('mode')]
    public ?string $mode;

    /**
     * @var ?value-of<EspExportTemplateEditorType> $editorType 'code' ships static HTML; 'hybrid' makes live sections drag-and-drop editable where the ESP supports it. Defaults to 'hybrid', which Klaviyo receives as its native drag-and-drop blocks. Downgraded to 'code' only when the template has no editable region.
     */
    #[JsonProperty('editorType')]
    public ?string $editorType;

    /**
     * @var ?bool $forceExport Re-export even if already exported
     */
    #[JsonProperty('forceExport')]
    public ?bool $forceExport;

    /**
     * @var ?value-of<EspExportTemplateComplianceFooter> $complianceFooter When 'auto', a minimal unsubscribe footer is appended if the template has no working unsubscribe link, instead of rejecting the export.
     */
    #[JsonProperty('complianceFooter')]
    public ?string $complianceFooter;

    /**
     * @param array{
     *   templateId: string,
     *   espProvider?: ?string,
     *   mode?: ?value-of<EspExportTemplateMode>,
     *   editorType?: ?value-of<EspExportTemplateEditorType>,
     *   forceExport?: ?bool,
     *   complianceFooter?: ?value-of<EspExportTemplateComplianceFooter>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->templateId = $values['templateId'];
        $this->espProvider = $values['espProvider'] ?? null;
        $this->mode = $values['mode'] ?? null;
        $this->editorType = $values['editorType'] ?? null;
        $this->forceExport = $values['forceExport'] ?? null;
        $this->complianceFooter = $values['complianceFooter'] ?? null;
    }
}
