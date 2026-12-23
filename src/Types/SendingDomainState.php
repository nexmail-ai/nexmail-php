<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class SendingDomainState extends JsonSerializableType
{
    /**
     * @var ?SendingDomain $sendingDomain Null until a sending domain is set up
     */
    #[JsonProperty('sendingDomain')]
    public ?SendingDomain $sendingDomain;

    /**
     * @param array{
     *   sendingDomain?: ?SendingDomain,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->sendingDomain = $values['sendingDomain'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
