<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;
use Nexmail\Core\Types\Union;
use DateTime;
use Nexmail\Core\Types\Date;

class Brand extends JsonSerializableType
{
    /**
     * @var ?string $id Brand identifier, used as {clientId} in other endpoints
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
     * @var ?string $description
     */
    #[JsonProperty('description')]
    public ?string $description;

    /**
     * @var ?string $tagline
     */
    #[JsonProperty('tagline')]
    public ?string $tagline;

    /**
     * @var ?string $industry
     */
    #[JsonProperty('industry')]
    public ?string $industry;

    /**
     * @var ?string $logoUrl
     */
    #[JsonProperty('logoUrl')]
    public ?string $logoUrl;

    /**
     * @var ?string $locale
     */
    #[JsonProperty('locale')]
    public ?string $locale;

    /**
     * @var ?string $voiceSummary
     */
    #[JsonProperty('voiceSummary')]
    public ?string $voiceSummary;

    /**
     * @var ?string $contentDos
     */
    #[JsonProperty('contentDos')]
    public ?string $contentDos;

    /**
     * @var ?string $contentDonts
     */
    #[JsonProperty('contentDonts')]
    public ?string $contentDonts;

    /**
     * @var ?string $currencyCode ISO 4217 code for the brand's currency, taken from the connected store, and USD when none is set. Prices in designs are written in it.
     */
    #[JsonProperty('currencyCode')]
    public ?string $currencyCode;

    /**
     * @var ?string $defaultFromName
     */
    #[JsonProperty('defaultFromName')]
    public ?string $defaultFromName;

    /**
     * @var ?string $defaultFromEmail
     */
    #[JsonProperty('defaultFromEmail')]
    public ?string $defaultFromEmail;

    /**
     * @var ?string $defaultReplyTo
     */
    #[JsonProperty('defaultReplyTo')]
    public ?string $defaultReplyTo;

    /**
     * @var ?array<string> $coreValues
     */
    #[JsonProperty('coreValues'), ArrayType(['string'])]
    public ?array $coreValues;

    /**
     * @var ?array<string> $personalityTraits
     */
    #[JsonProperty('personalityTraits'), ArrayType(['string'])]
    public ?array $personalityTraits;

    /**
     * @var ?array<string> $visualStyleKeywords
     */
    #[JsonProperty('visualStyleKeywords'), ArrayType(['string'])]
    public ?array $visualStyleKeywords;

    /**
     * @var ?array<string, ?string> $socialLinks
     */
    #[JsonProperty('socialLinks'), ArrayType(['string' => new Union('string', 'null')])]
    public ?array $socialLinks;

    /**
     * @var ?array<string, mixed> $writingStyleGuidelines
     */
    #[JsonProperty('writingStyleGuidelines'), ArrayType(['string' => 'mixed'])]
    public ?array $writingStyleGuidelines;

    /**
     * @var ?array<BrandColor> $colors
     */
    #[JsonProperty('colors'), ArrayType([BrandColor::class])]
    public ?array $colors;

    /**
     * @var ?array<BrandFont> $fonts
     */
    #[JsonProperty('fonts'), ArrayType([BrandFont::class])]
    public ?array $fonts;

    /**
     * @var ?array<BrandNavLink> $navLinks
     */
    #[JsonProperty('navLinks'), ArrayType([BrandNavLink::class])]
    public ?array $navLinks;

    /**
     * @var ?value-of<BrandExtractionStatus> $extractionStatus Website extraction state
     */
    #[JsonProperty('extractionStatus')]
    public ?string $extractionStatus;

    /**
     * @var ?DateTime $extractedAt
     */
    #[JsonProperty('extractedAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $extractedAt;

    /**
     * @param array{
     *   id?: ?string,
     *   name?: ?string,
     *   website?: ?string,
     *   description?: ?string,
     *   tagline?: ?string,
     *   industry?: ?string,
     *   logoUrl?: ?string,
     *   locale?: ?string,
     *   voiceSummary?: ?string,
     *   contentDos?: ?string,
     *   contentDonts?: ?string,
     *   currencyCode?: ?string,
     *   defaultFromName?: ?string,
     *   defaultFromEmail?: ?string,
     *   defaultReplyTo?: ?string,
     *   coreValues?: ?array<string>,
     *   personalityTraits?: ?array<string>,
     *   visualStyleKeywords?: ?array<string>,
     *   socialLinks?: ?array<string, ?string>,
     *   writingStyleGuidelines?: ?array<string, mixed>,
     *   colors?: ?array<BrandColor>,
     *   fonts?: ?array<BrandFont>,
     *   navLinks?: ?array<BrandNavLink>,
     *   extractionStatus?: ?value-of<BrandExtractionStatus>,
     *   extractedAt?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->website = $values['website'] ?? null;
        $this->description = $values['description'] ?? null;
        $this->tagline = $values['tagline'] ?? null;
        $this->industry = $values['industry'] ?? null;
        $this->logoUrl = $values['logoUrl'] ?? null;
        $this->locale = $values['locale'] ?? null;
        $this->voiceSummary = $values['voiceSummary'] ?? null;
        $this->contentDos = $values['contentDos'] ?? null;
        $this->contentDonts = $values['contentDonts'] ?? null;
        $this->currencyCode = $values['currencyCode'] ?? null;
        $this->defaultFromName = $values['defaultFromName'] ?? null;
        $this->defaultFromEmail = $values['defaultFromEmail'] ?? null;
        $this->defaultReplyTo = $values['defaultReplyTo'] ?? null;
        $this->coreValues = $values['coreValues'] ?? null;
        $this->personalityTraits = $values['personalityTraits'] ?? null;
        $this->visualStyleKeywords = $values['visualStyleKeywords'] ?? null;
        $this->socialLinks = $values['socialLinks'] ?? null;
        $this->writingStyleGuidelines = $values['writingStyleGuidelines'] ?? null;
        $this->colors = $values['colors'] ?? null;
        $this->fonts = $values['fonts'] ?? null;
        $this->navLinks = $values['navLinks'] ?? null;
        $this->extractionStatus = $values['extractionStatus'] ?? null;
        $this->extractedAt = $values['extractedAt'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
