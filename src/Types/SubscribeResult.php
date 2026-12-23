<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class SubscribeResult extends JsonSerializableType
{
    /**
     * @var ?string $profileId
     */
    #[JsonProperty('profileId')]
    public ?string $profileId;

    /**
     * @var ?value-of<SubscribeStatus> $status pending: the list uses double opt-in, and the person is subscribed only once they confirm from the email nexmail sends them.
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?bool $confirmationSent True when this call queued a double opt-in confirmation email. False for single opt-in lists, for a confirmation already sent in the last 24 hours, and for a suppressed address (never mailed).
     */
    #[JsonProperty('confirmationSent')]
    public ?bool $confirmationSent;

    /**
     * @var ?bool $suppressed True when the address still cannot be mailed (hard bounce, spam complaint, or a manual or imported suppression). The membership and consent are recorded either way.
     */
    #[JsonProperty('suppressed')]
    public ?bool $suppressed;

    /**
     * @var ?string $suppressionReason Why the address is suppressed, when it is
     */
    #[JsonProperty('suppressionReason')]
    public ?string $suppressionReason;

    /**
     * @param array{
     *   profileId?: ?string,
     *   status?: ?value-of<SubscribeStatus>,
     *   confirmationSent?: ?bool,
     *   suppressed?: ?bool,
     *   suppressionReason?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->profileId = $values['profileId'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->confirmationSent = $values['confirmationSent'] ?? null;
        $this->suppressed = $values['suppressed'] ?? null;
        $this->suppressionReason = $values['suppressionReason'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
