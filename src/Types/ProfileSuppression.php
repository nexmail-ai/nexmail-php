<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class ProfileSuppression extends JsonSerializableType
{
    /**
     * @var ?value-of<SuppressionReason> $reason The weightiest suppression that blocks the address
     */
    #[JsonProperty('reason')]
    public ?string $reason;

    /**
     * @var ?value-of<SuppressionScope> $scope global: a hard bounce, which blocks the address for every brand; client: this brand only
     */
    #[JsonProperty('scope')]
    public ?string $scope;

    /**
     * @param array{
     *   reason?: ?value-of<SuppressionReason>,
     *   scope?: ?value-of<SuppressionScope>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->reason = $values['reason'] ?? null;
        $this->scope = $values['scope'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
