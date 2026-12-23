<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class ProfileSuppressResult extends JsonSerializableType
{
    /**
     * @var ?value-of<SuppressStatus> $status already_suppressed: the address already had a weightier or equal suppression; nothing was written
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?value-of<SuppressionReason> $reason The suppression now in force for the brand
     */
    #[JsonProperty('reason')]
    public ?string $reason;

    /**
     * @param array{
     *   status?: ?value-of<SuppressStatus>,
     *   reason?: ?value-of<SuppressionReason>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->status = $values['status'] ?? null;
        $this->reason = $values['reason'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
