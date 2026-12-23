<?php

namespace Nexmail\Messages\Requests;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Types\SendMessage;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class SendMessageBatch extends JsonSerializableType
{
    /**
     * @var ?string $idempotencyKey Any string of yours, up to 255 characters, unique to this request. The same key with the same body returns the first answer, with Idempotent-Replayed: true, and sends nothing. With another body it is a 409.
     */
    public ?string $idempotencyKey;

    /**
     * @var array<SendMessage> $sends Up to 100 sends, and 1,000 people in all of them together
     */
    #[JsonProperty('sends'), ArrayType([SendMessage::class])]
    public array $sends;

    /**
     * @param array{
     *   sends: array<SendMessage>,
     *   idempotencyKey?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->idempotencyKey = $values['idempotencyKey'] ?? null;
        $this->sends = $values['sends'];
    }
}
