<?php

namespace Nexmail\Esp\Requests;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;
use Nexmail\Esp\Types\EspCreateCampaignSendTimeOption;
use Nexmail\Esp\Types\EspCreateCampaignEditorType;
use Nexmail\Esp\Types\EspCreateCampaignComplianceFooter;
use Nexmail\Esp\Types\EspCreateCampaignCampaignFormat;
use Nexmail\Types\CampaignAudiencePath;

class EspCreateCampaign extends JsonSerializableType
{
    /**
     * @var string $templateId nexmail template id to build the campaign from
     */
    #[JsonProperty('templateId')]
    public string $templateId;

    /**
     * @var ?string $espProvider Target provider. Omit to use the first connected ESP.
     */
    #[JsonProperty('espProvider')]
    public ?string $espProvider;

    /**
     * @var string $subject Subject line
     */
    #[JsonProperty('subject')]
    public string $subject;

    /**
     * @var ?string $previewText Inbox preview text
     */
    #[JsonProperty('previewText')]
    public ?string $previewText;

    /**
     * @var string $fromName Sender name shown to recipients
     */
    #[JsonProperty('fromName')]
    public string $fromName;

    /**
     * @var string $fromEmail Sender address; must be verified in the ESP
     */
    #[JsonProperty('fromEmail')]
    public string $fromEmail;

    /**
     * @var ?string $replyTo Reply-to address, defaults to fromEmail
     */
    #[JsonProperty('replyTo')]
    public ?string $replyTo;

    /**
     * @var array<string> $includeAudienceIds Audience ids to send to
     */
    #[JsonProperty('includeAudienceIds'), ArrayType(['string'])]
    public array $includeAudienceIds;

    /**
     * @var ?array<string> $excludeAudienceIds Audience ids to exclude
     */
    #[JsonProperty('excludeAudienceIds'), ArrayType(['string'])]
    public ?array $excludeAudienceIds;

    /**
     * @var value-of<EspCreateCampaignSendTimeOption> $sendTimeOption Rejected when the provider does not advertise the option.
     */
    #[JsonProperty('sendTimeOption')]
    public string $sendTimeOption;

    /**
     * @var ?string $scheduledAt ISO 8601; required for 'scheduled' and 'throttled'
     */
    #[JsonProperty('scheduledAt')]
    public ?string $scheduledAt;

    /**
     * @var ?float $throttlePercentage Recipients released per hour for 'throttled'
     */
    #[JsonProperty('throttlePercentage')]
    public ?float $throttlePercentage;

    /**
     * @var ?string $campaignName Campaign name in the ESP, defaults to the subject
     */
    #[JsonProperty('campaignName')]
    public ?string $campaignName;

    /**
     * @var ?bool $publishAfterCreate Release the campaign. Requires the esp:send scope. With sendTimeOption 'send_now' this delivers to the audience immediately and cannot be undone. Leave false to create a draft.
     */
    #[JsonProperty('publishAfterCreate')]
    public ?bool $publishAfterCreate;

    /**
     * @var ?bool $useSmartSending Skip recipients emailed within the ESP smart-sending window
     */
    #[JsonProperty('useSmartSending')]
    public ?bool $useSmartSending;

    /**
     * @var ?value-of<EspCreateCampaignEditorType> $editorType How the campaign's template opens in the ESP. Defaults to 'hybrid', which Klaviyo receives as its native drag-and-drop blocks. Downgraded to 'code' only when the template has no editable region.
     */
    #[JsonProperty('editorType')]
    public ?string $editorType;

    /**
     * @var ?value-of<EspCreateCampaignComplianceFooter> $complianceFooter When 'auto', appends a minimal unsubscribe footer if the template has none
     */
    #[JsonProperty('complianceFooter')]
    public ?string $complianceFooter;

    /**
     * @var ?value-of<EspCreateCampaignCampaignFormat> $campaignFormat 'omnichannel' creates a multi-channel campaign (Klaviyo omnichannel) the brand can add SMS or push messages to in the ESP. Only for providers whose capabilities.campaign.supportsOmnichannel is true (else 400 OMNICHANNEL_UNSUPPORTED). Always creates a new campaign, left as a draft unless publishAfterCreate is set.
     */
    #[JsonProperty('campaignFormat')]
    public ?string $campaignFormat;

    /**
     * @var ?array<CampaignAudiencePath> $audiencePaths Omnichannel only, at most 10. Each path is its own audience and gets its own copy of the email; includeAudienceIds may then be empty. When absent, one path is built from includeAudienceIds / excludeAudienceIds. Not combinable with an A/B test (400 OMNICHANNEL_AB_UNSUPPORTED).
     */
    #[JsonProperty('audiencePaths'), ArrayType([CampaignAudiencePath::class])]
    public ?array $audiencePaths;

    /**
     * @param array{
     *   templateId: string,
     *   subject: string,
     *   fromName: string,
     *   fromEmail: string,
     *   includeAudienceIds: array<string>,
     *   sendTimeOption: value-of<EspCreateCampaignSendTimeOption>,
     *   espProvider?: ?string,
     *   previewText?: ?string,
     *   replyTo?: ?string,
     *   excludeAudienceIds?: ?array<string>,
     *   scheduledAt?: ?string,
     *   throttlePercentage?: ?float,
     *   campaignName?: ?string,
     *   publishAfterCreate?: ?bool,
     *   useSmartSending?: ?bool,
     *   editorType?: ?value-of<EspCreateCampaignEditorType>,
     *   complianceFooter?: ?value-of<EspCreateCampaignComplianceFooter>,
     *   campaignFormat?: ?value-of<EspCreateCampaignCampaignFormat>,
     *   audiencePaths?: ?array<CampaignAudiencePath>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->templateId = $values['templateId'];
        $this->espProvider = $values['espProvider'] ?? null;
        $this->subject = $values['subject'];
        $this->previewText = $values['previewText'] ?? null;
        $this->fromName = $values['fromName'];
        $this->fromEmail = $values['fromEmail'];
        $this->replyTo = $values['replyTo'] ?? null;
        $this->includeAudienceIds = $values['includeAudienceIds'];
        $this->excludeAudienceIds = $values['excludeAudienceIds'] ?? null;
        $this->sendTimeOption = $values['sendTimeOption'];
        $this->scheduledAt = $values['scheduledAt'] ?? null;
        $this->throttlePercentage = $values['throttlePercentage'] ?? null;
        $this->campaignName = $values['campaignName'] ?? null;
        $this->publishAfterCreate = $values['publishAfterCreate'] ?? null;
        $this->useSmartSending = $values['useSmartSending'] ?? null;
        $this->editorType = $values['editorType'] ?? null;
        $this->complianceFooter = $values['complianceFooter'] ?? null;
        $this->campaignFormat = $values['campaignFormat'] ?? null;
        $this->audiencePaths = $values['audiencePaths'] ?? null;
    }
}
