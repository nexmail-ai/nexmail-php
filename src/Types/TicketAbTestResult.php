<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use DateTime;
use Nexmail\Core\Types\Date;
use Nexmail\Core\Types\ArrayType;

class TicketAbTestResult extends JsonSerializableType
{
    /**
     * @var ?value-of<TicketAbTestResultStatus> $status Where the test is.
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?DateTime $decidedAt
     */
    #[JsonProperty('decidedAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $decidedAt;

    /**
     * @var ?value-of<TicketAbTestResultDecidedBy> $decidedBy What settled it: our own significance math, your platform reporting its own pick, or the window closing. Null while pending.
     */
    #[JsonProperty('decidedBy')]
    public ?string $decidedBy;

    /**
     * @var ?string $criteria The metric the test is judged on.
     */
    #[JsonProperty('criteria')]
    public ?string $criteria;

    /**
     * @var ?TicketAbTestWinner $winner
     */
    #[JsonProperty('winner')]
    public ?TicketAbTestWinner $winner;

    /**
     * @var ?array<TicketAbTestResultArm> $arms Every version that went out, in slot order.
     */
    #[JsonProperty('arms'), ArrayType([TicketAbTestResultArm::class])]
    public ?array $arms;

    /**
     * @param array{
     *   status?: ?value-of<TicketAbTestResultStatus>,
     *   decidedAt?: ?DateTime,
     *   decidedBy?: ?value-of<TicketAbTestResultDecidedBy>,
     *   criteria?: ?string,
     *   winner?: ?TicketAbTestWinner,
     *   arms?: ?array<TicketAbTestResultArm>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->status = $values['status'] ?? null;
        $this->decidedAt = $values['decidedAt'] ?? null;
        $this->decidedBy = $values['decidedBy'] ?? null;
        $this->criteria = $values['criteria'] ?? null;
        $this->winner = $values['winner'] ?? null;
        $this->arms = $values['arms'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
