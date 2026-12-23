<?php

namespace Nexmail\Tickets\Requests;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class TicketCancel extends JsonSerializableType
{
    /**
     * @var ?string $reason Why it is being called off. Recorded on the ticket for our team.
     */
    #[JsonProperty('reason')]
    public ?string $reason;

    /**
     * @var ?bool $archiveTemplate Archive the design out of My Emails. Unset archives it when it has never been exported or used elsewhere and keeps it otherwise; true answers 400 if it cannot be archived; false keeps it.
     */
    #[JsonProperty('archiveTemplate')]
    public ?bool $archiveTemplate;

    /**
     * @param array{
     *   reason?: ?string,
     *   archiveTemplate?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->reason = $values['reason'] ?? null;
        $this->archiveTemplate = $values['archiveTemplate'] ?? null;
    }
}
