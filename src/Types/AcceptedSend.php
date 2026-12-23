<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class AcceptedSend extends JsonSerializableType
{
    /**
     * @var ?string $id For GET /sends/{sendId}
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?array<AcceptedMessage> $messages One per person and channel, in the order of `to`
     */
    #[JsonProperty('messages'), ArrayType([AcceptedMessage::class])]
    public ?array $messages;

    /**
     * @param array{
     *   id?: ?string,
     *   messages?: ?array<AcceptedMessage>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->messages = $values['messages'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
