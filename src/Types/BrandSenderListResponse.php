<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class BrandSenderListResponse extends JsonSerializableType
{
    /**
     * @var ?array<BrandSender> $senders The brand default first, then saved senders, most recently used first
     */
    #[JsonProperty('senders'), ArrayType([BrandSender::class])]
    public ?array $senders;

    /**
     * @param array{
     *   senders?: ?array<BrandSender>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->senders = $values['senders'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
