<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class CreateBrandResponse extends JsonSerializableType
{
    /**
     * @var ?Brand $data
     */
    #[JsonProperty('data')]
    public ?Brand $data;

    /**
     * @var ?value-of<BrandPlan> $plan The plan the brand was created on, as requested.
     */
    #[JsonProperty('plan')]
    public ?string $plan;

    /**
     * @var ?string $whiteGloveTrialEngagementId With plan white_glove_trial: the trial engagement opened for the brand. Null otherwise, and null if the brand was created but its trial could not be opened.
     */
    #[JsonProperty('whiteGloveTrialEngagementId')]
    public ?string $whiteGloveTrialEngagementId;

    /**
     * @param array{
     *   data?: ?Brand,
     *   plan?: ?value-of<BrandPlan>,
     *   whiteGloveTrialEngagementId?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->data = $values['data'] ?? null;
        $this->plan = $values['plan'] ?? null;
        $this->whiteGloveTrialEngagementId = $values['whiteGloveTrialEngagementId'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
