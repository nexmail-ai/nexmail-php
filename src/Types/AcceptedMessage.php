<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class AcceptedMessage extends JsonSerializableType
{
    /**
     * @var ?string $id
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?value-of<AcceptedMessageChannel> $channel
     */
    #[JsonProperty('channel')]
    public ?string $channel;

    /**
     * @var ?value-of<AcceptedMessageStatus> $status queued, or failed when this person cannot be reached on this channel. A replay shows the status now.
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?string $to The address, or for a push the userId. Empty when there is no address to send to
     */
    #[JsonProperty('to')]
    public ?string $to;

    /**
     * @var ?string $userId
     */
    #[JsonProperty('userId')]
    public ?string $userId;

    /**
     * @var ?MessageError $error
     */
    #[JsonProperty('error')]
    public ?MessageError $error;

    /**
     * @param array{
     *   id?: ?string,
     *   channel?: ?value-of<AcceptedMessageChannel>,
     *   status?: ?value-of<AcceptedMessageStatus>,
     *   to?: ?string,
     *   userId?: ?string,
     *   error?: ?MessageError,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->channel = $values['channel'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->to = $values['to'] ?? null;
        $this->userId = $values['userId'] ?? null;
        $this->error = $values['error'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
