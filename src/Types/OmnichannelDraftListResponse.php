<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class OmnichannelDraftListResponse extends JsonSerializableType
{
    /**
     * @var ?array<OmnichannelDraft> $drafts
     */
    #[JsonProperty('drafts'), ArrayType([OmnichannelDraft::class])]
    public ?array $drafts;

    /**
     * @param array{
     *   drafts?: ?array<OmnichannelDraft>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->drafts = $values['drafts'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
