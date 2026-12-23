<?php

namespace Nexmail\Tickets\Requests;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class TicketUpdate extends JsonSerializableType
{
    /**
     * @var string $sendDate The new send date, `YYYY-MM-DD`, in the brand's time zone.
     */
    #[JsonProperty('sendDate')]
    public string $sendDate;

    /**
     * @var ?string $sendTime Local send time, `HH:mm`. Omitted keeps the current time.
     */
    #[JsonProperty('sendTime')]
    public ?string $sendTime;

    /**
     * @var ?bool $confirmRush Deprecated and ignored. A date inside the production lead time is always accepted; the field is still read so existing callers do not fail validation.
     */
    #[JsonProperty('confirmRush')]
    public ?bool $confirmRush;

    /**
     * @var ?bool $moveAtPlatform For a ticket already `scheduled` in your sending platform: `true` moves the campaign there to the new time too, `false` moves only the nexmail date. Omitted on a scheduled ticket, the request answers 409 with reason `WG_PLATFORM_MOVE_DECISION_REQUIRED`. If the platform refuses the new time, everything is left as it was (502, `WG_PLATFORM_MOVE_FAILED`).
     */
    #[JsonProperty('moveAtPlatform')]
    public ?bool $moveAtPlatform;

    /**
     * @param array{
     *   sendDate: string,
     *   sendTime?: ?string,
     *   confirmRush?: ?bool,
     *   moveAtPlatform?: ?bool,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->sendDate = $values['sendDate'];
        $this->sendTime = $values['sendTime'] ?? null;
        $this->confirmRush = $values['confirmRush'] ?? null;
        $this->moveAtPlatform = $values['moveAtPlatform'] ?? null;
    }
}
