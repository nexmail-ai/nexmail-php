<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class ProfileUnsubscribeResult extends JsonSerializableType
{
    /**
     * @var ?value-of<ProfileUnsubscribeStatus> $status already_unsubscribed: nothing changed and no consent record was written
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?float $listsLeft Lists the profile left in this call
     */
    #[JsonProperty('listsLeft')]
    public ?float $listsLeft;

    /**
     * @param array{
     *   status?: ?value-of<ProfileUnsubscribeStatus>,
     *   listsLeft?: ?float,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->status = $values['status'] ?? null;
        $this->listsLeft = $values['listsLeft'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
