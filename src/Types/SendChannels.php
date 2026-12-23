<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class SendChannels extends JsonSerializableType
{
    /**
     * @var ?PushTotals $push
     */
    #[JsonProperty('push')]
    public ?PushTotals $push;

    /**
     * @var ?EmailTotals $email
     */
    #[JsonProperty('email')]
    public ?EmailTotals $email;

    /**
     * @param array{
     *   push?: ?PushTotals,
     *   email?: ?EmailTotals,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->push = $values['push'] ?? null;
        $this->email = $values['email'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
