<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class EmailTotals extends JsonSerializableType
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
     * @var ?float $delivered
     */
    #[JsonProperty('delivered')]
    public ?float $delivered;

    /**
     * @var ?float $clicked
     */
    #[JsonProperty('clicked')]
    public ?float $clicked;

    /**
     * @var ?float $bounced
     */
    #[JsonProperty('bounced')]
    public ?float $bounced;

    /**
     * @var ?float $complained
     */
    #[JsonProperty('complained')]
    public ?float $complained;

    /**
     * @param array{
     *   total?: ?float,
     *   queued?: ?float,
     *   sent?: ?float,
     *   opened?: ?float,
     *   failed?: ?float,
     *   errors?: ?array<string, int>,
     *   delivered?: ?float,
     *   clicked?: ?float,
     *   bounced?: ?float,
     *   complained?: ?float,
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
        $this->delivered = $values['delivered'] ?? null;
        $this->clicked = $values['clicked'] ?? null;
        $this->bounced = $values['bounced'] ?? null;
        $this->complained = $values['complained'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
