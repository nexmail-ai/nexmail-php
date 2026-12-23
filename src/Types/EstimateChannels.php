<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class EstimateChannels extends JsonSerializableType
{
    /**
     * @var ?PushEstimate $push
     */
    #[JsonProperty('push')]
    public ?PushEstimate $push;

    /**
     * @var ?EmailEstimate $email
     */
    #[JsonProperty('email')]
    public ?EmailEstimate $email;

    /**
     * @param array{
     *   push?: ?PushEstimate,
     *   email?: ?EmailEstimate,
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
