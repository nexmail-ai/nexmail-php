<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class OnsiteIngestResult extends JsonSerializableType
{
    /**
     * @var ?float $accepted Messages stored or applied
     */
    #[JsonProperty('accepted')]
    public ?float $accepted;

    /**
     * @var ?float $duplicates Messages whose messageId was already seen
     */
    #[JsonProperty('duplicates')]
    public ?float $duplicates;

    /**
     * @var ?value-of<OnsiteIngestResultDropped> $dropped Set when the whole batch was dropped without error
     */
    #[JsonProperty('dropped')]
    public ?string $dropped;

    /**
     * @var ?array<OnsiteRejectedMessage> $rejected
     */
    #[JsonProperty('rejected'), ArrayType([OnsiteRejectedMessage::class])]
    public ?array $rejected;

    /**
     * @var ?bool $known A browser in this batch is known to be someone (identified now, or linked for this batch's events)
     */
    #[JsonProperty('known')]
    public ?bool $known;

    /**
     * @param array{
     *   accepted?: ?float,
     *   duplicates?: ?float,
     *   dropped?: ?value-of<OnsiteIngestResultDropped>,
     *   rejected?: ?array<OnsiteRejectedMessage>,
     *   known?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->accepted = $values['accepted'] ?? null;
        $this->duplicates = $values['duplicates'] ?? null;
        $this->dropped = $values['dropped'] ?? null;
        $this->rejected = $values['rejected'] ?? null;
        $this->known = $values['known'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
