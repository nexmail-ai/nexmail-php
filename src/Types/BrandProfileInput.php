<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class BrandProfileInput extends JsonSerializableType
{
    /**
     * @var ?string $brandName Public-facing brand name
     */
    #[JsonProperty('brandName')]
    public ?string $brandName;

    /**
     * @var ?string $description One-paragraph description of the brand
     */
    #[JsonProperty('description')]
    public ?string $description;

    /**
     * @var ?string $tagline Short tagline
     */
    #[JsonProperty('tagline')]
    public ?string $tagline;

    /**
     * @var ?string $industry Industry
     */
    #[JsonProperty('industry')]
    public ?string $industry;

    /**
     * @var ?string $logoUrl Absolute URL of the brand logo
     */
    #[JsonProperty('logoUrl')]
    public ?string $logoUrl;

    /**
     * @var ?string $defaultFromName Default sender name for campaigns
     */
    #[JsonProperty('defaultFromName')]
    public ?string $defaultFromName;

    /**
     * @var ?string $defaultFromEmail Default sender email for campaigns
     */
    #[JsonProperty('defaultFromEmail')]
    public ?string $defaultFromEmail;

    /**
     * @var ?string $defaultReplyTo Default reply-to address
     */
    #[JsonProperty('defaultReplyTo')]
    public ?string $defaultReplyTo;

    /**
     * @var ?string $contactEmail Contact email shown in email footers
     */
    #[JsonProperty('contactEmail')]
    public ?string $contactEmail;

    /**
     * @var ?string $locale BCP-47 locale used when generating copy for this brand
     */
    #[JsonProperty('locale')]
    public ?string $locale;

    /**
     * @var ?string $voiceSummary Summary of the brand voice. Free text, at most 2000 characters; a longer value is rejected with 400, never truncated.
     */
    #[JsonProperty('voiceSummary')]
    public ?string $voiceSummary;

    /**
     * @var ?string $contentDos Content guidelines: things the brand always says or does. Free text, at most 2000 characters; a longer value is rejected with 400, never truncated.
     */
    #[JsonProperty('contentDos')]
    public ?string $contentDos;

    /**
     * @var ?string $contentDonts Content restrictions: things the brand never says or does. Free text, at most 2000 characters; a longer value is rejected with 400, never truncated.
     */
    #[JsonProperty('contentDonts')]
    public ?string $contentDonts;

    /**
     * @var ?array<string> $coreValues Brand core values
     */
    #[JsonProperty('coreValues'), ArrayType(['string'])]
    public ?array $coreValues;

    /**
     * @var ?array<string> $personalityTraits Brand personality traits
     */
    #[JsonProperty('personalityTraits'), ArrayType(['string'])]
    public ?array $personalityTraits;

    /**
     * @var ?array<string> $visualStyleKeywords Visual style keywords
     */
    #[JsonProperty('visualStyleKeywords'), ArrayType(['string'])]
    public ?array $visualStyleKeywords;

    /**
     * @var ?array<string, string> $socialLinks Social profile URLs keyed by platform, e.g. { "instagram": "https://..." }
     */
    #[JsonProperty('socialLinks'), ArrayType(['string' => 'string'])]
    public ?array $socialLinks;

    /**
     * @var ?array<string, mixed> $writingStyleGuidelines Writing style knobs. Merged into the stored object, so keys you omit are preserved.
     */
    #[JsonProperty('writingStyleGuidelines'), ArrayType(['string' => 'mixed'])]
    public ?array $writingStyleGuidelines;

    /**
     * @param array{
     *   brandName?: ?string,
     *   description?: ?string,
     *   tagline?: ?string,
     *   industry?: ?string,
     *   logoUrl?: ?string,
     *   defaultFromName?: ?string,
     *   defaultFromEmail?: ?string,
     *   defaultReplyTo?: ?string,
     *   contactEmail?: ?string,
     *   locale?: ?string,
     *   voiceSummary?: ?string,
     *   contentDos?: ?string,
     *   contentDonts?: ?string,
     *   coreValues?: ?array<string>,
     *   personalityTraits?: ?array<string>,
     *   visualStyleKeywords?: ?array<string>,
     *   socialLinks?: ?array<string, string>,
     *   writingStyleGuidelines?: ?array<string, mixed>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->brandName = $values['brandName'] ?? null;
        $this->description = $values['description'] ?? null;
        $this->tagline = $values['tagline'] ?? null;
        $this->industry = $values['industry'] ?? null;
        $this->logoUrl = $values['logoUrl'] ?? null;
        $this->defaultFromName = $values['defaultFromName'] ?? null;
        $this->defaultFromEmail = $values['defaultFromEmail'] ?? null;
        $this->defaultReplyTo = $values['defaultReplyTo'] ?? null;
        $this->contactEmail = $values['contactEmail'] ?? null;
        $this->locale = $values['locale'] ?? null;
        $this->voiceSummary = $values['voiceSummary'] ?? null;
        $this->contentDos = $values['contentDos'] ?? null;
        $this->contentDonts = $values['contentDonts'] ?? null;
        $this->coreValues = $values['coreValues'] ?? null;
        $this->personalityTraits = $values['personalityTraits'] ?? null;
        $this->visualStyleKeywords = $values['visualStyleKeywords'] ?? null;
        $this->socialLinks = $values['socialLinks'] ?? null;
        $this->writingStyleGuidelines = $values['writingStyleGuidelines'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
