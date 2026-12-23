<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use DateTime;
use Nexmail\Core\Types\Date;

class TicketAbTestResultArm extends JsonSerializableType
{
    /**
     * @var ?string $templateId Fetch it through GET /templates/{templateId}. Null while the design behind this version is still with our team.
     */
    #[JsonProperty('templateId')]
    public ?string $templateId;

    /**
     * @var ?float $position 0-based slot. 0 is the original.
     */
    #[JsonProperty('position')]
    public ?float $position;

    /**
     * @var ?string $letter The letter the slot is known by: A or B.
     */
    #[JsonProperty('letter')]
    public ?string $letter;

    /**
     * @var ?float $recipients How many people this version was sent to.
     */
    #[JsonProperty('recipients')]
    public ?float $recipients;

    /**
     * @var ?float $uniqueOpens Unique opens.
     */
    #[JsonProperty('uniqueOpens')]
    public ?float $uniqueOpens;

    /**
     * @var ?float $uniqueClicks Unique clicks.
     */
    #[JsonProperty('uniqueClicks')]
    public ?float $uniqueClicks;

    /**
     * @var ?float $orders Orders attributed to this version.
     */
    #[JsonProperty('orders')]
    public ?float $orders;

    /**
     * @var ?float $revenue Revenue attributed to this version.
     */
    #[JsonProperty('revenue')]
    public ?float $revenue;

    /**
     * @var ?DateTime $statsSyncedAt When these figures were last read back from your sending platform.
     */
    #[JsonProperty('statsSyncedAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $statsSyncedAt;

    /**
     * @param array{
     *   templateId?: ?string,
     *   position?: ?float,
     *   letter?: ?string,
     *   recipients?: ?float,
     *   uniqueOpens?: ?float,
     *   uniqueClicks?: ?float,
     *   orders?: ?float,
     *   revenue?: ?float,
     *   statsSyncedAt?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->templateId = $values['templateId'] ?? null;
        $this->position = $values['position'] ?? null;
        $this->letter = $values['letter'] ?? null;
        $this->recipients = $values['recipients'] ?? null;
        $this->uniqueOpens = $values['uniqueOpens'] ?? null;
        $this->uniqueClicks = $values['uniqueClicks'] ?? null;
        $this->orders = $values['orders'] ?? null;
        $this->revenue = $values['revenue'] ?? null;
        $this->statsSyncedAt = $values['statsSyncedAt'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
