<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class PushTotals extends JsonSerializableType
{
    /**
     * @var ?float $total
     */
    #[JsonProperty('total')]
    public ?float $total;

    /**
     * @var ?float $queued Not sent yet
     */
    #[JsonProperty('queued')]
    public ?float $queued;

    /**
     * @var ?float $sent Left nexmail. For a push, Apple or Google took it; neither says whether it reached the phone.
     */
    #[JsonProperty('sent')]
    public ?float $sent;

    /**
     * @var ?float $opened
     */
    #[JsonProperty('opened')]
    public ?float $opened;

    /**
     * @var ?float $failed
     */
    #[JsonProperty('failed')]
    public ?float $failed;

    /**
     * @var ?array<string, int> $errors Why the failed ones did
     */
    #[JsonProperty('errors'), ArrayType(['string' => 'integer'])]
    public ?array $errors;

    /**
     * @param array{
     *   total?: ?float,
     *   queued?: ?float,
     *   sent?: ?float,
     *   opened?: ?float,
     *   failed?: ?float,
     *   errors?: ?array<string, int>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->total = $values['total'] ?? null;
        $this->queued = $values['queued'] ?? null;
        $this->sent = $values['sent'] ?? null;
        $this->opened = $values['opened'] ?? null;
        $this->failed = $values['failed'] ?? null;
        $this->errors = $values['errors'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
