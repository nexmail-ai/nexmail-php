<?php

namespace Nexmail\Brands\Requests;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Types\BrandPlan;
use Nexmail\Types\BrandProfileInput;

class CreateBrand extends JsonSerializableType
{
    /**
     * @var string $name Brand name
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var value-of<BrandPlan> $plan What the brand is created on. Required. white_glove_trial: not billed, on a timed Base trial (the whole service, no card, for the organization's trial length; refused for a Shopify-billed organization). white_glove: the Base plan, the managed service, billed on its add-on. figma_only: the Figma plugin add-on. An add-on plan is charged to the payment method on file; with none on file the brand waits on the billing page in the app until one is added.
     */
    #[JsonProperty('plan')]
    public string $plan;

    /**
     * @var ?string $trialBrief Accepted for older clients and ignored: what the trial works on is set in the brand setup.
     */
    #[JsonProperty('trialBrief')]
    public ?string $trialBrief;

    /**
     * @var ?string $websiteUrl Brand website. Required if scrapeWebsite is true.
     */
    #[JsonProperty('websiteUrl')]
    public ?string $websiteUrl;

    /**
     * @var ?bool $scrapeWebsite Run AI brand extraction against websiteUrl (colors, fonts, logo, voice, nav links). Runs asynchronously; poll GET /brands/{clientId}/extraction for progress. Defaults to true when websiteUrl is supplied.
     */
    #[JsonProperty('scrapeWebsite')]
    public ?bool $scrapeWebsite;

    /**
     * @var ?BrandProfileInput $profile Brand profile fields to set immediately. Applied after creation, so anything you supply here wins over a concurrent extraction only if extraction has not finished yet -- supply these with scrapeWebsite false for deterministic results.
     */
    #[JsonProperty('profile')]
    public ?BrandProfileInput $profile;

    /**
     * @param array{
     *   name: string,
     *   plan: value-of<BrandPlan>,
     *   trialBrief?: ?string,
     *   websiteUrl?: ?string,
     *   scrapeWebsite?: ?bool,
     *   profile?: ?BrandProfileInput,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->name = $values['name'];
        $this->plan = $values['plan'];
        $this->trialBrief = $values['trialBrief'] ?? null;
        $this->websiteUrl = $values['websiteUrl'] ?? null;
        $this->scrapeWebsite = $values['scrapeWebsite'] ?? null;
        $this->profile = $values['profile'] ?? null;
    }
}
