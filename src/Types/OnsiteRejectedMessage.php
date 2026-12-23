<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class OnsiteRejectedMessage extends JsonSerializableType
{
    /**
     * @var ?string $messageId
     */
    #[JsonProperty('messageId')]
    public ?string $messageId;

    /**
     * @var ?string $reason Why this message was not stored; 'unidentified': the browser is not known to be anyone, so the snippet keeps the event and replays it once it is
     */
    #[JsonProperty('reason')]
    public ?string $reason;

    /**
     * @param array{
     *   messageId?: ?string,
     *   reason?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->messageId = $values['messageId'] ?? null;
        $this->reason = $values['reason'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
