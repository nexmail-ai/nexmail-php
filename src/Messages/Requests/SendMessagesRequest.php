<?php

namespace Nexmail\Messages\Requests;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Types\SendMessage;

class SendMessagesRequest extends JsonSerializableType
{
    /**
     * @var ?string $idempotencyKey Any string of yours, up to 255 characters, unique to this request. The same key with the same body returns the first answer, with Idempotent-Replayed: true, and sends nothing. With another body it is a 409.
     */
    public ?string $idempotencyKey;

    /**
     * @var SendMessage $body
     */
    public SendMessage $body;

    /**
     * @param array{
     *   body: SendMessage,
     *   idempotencyKey?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->idempotencyKey = $values['idempotencyKey'] ?? null;
        $this->body = $values['body'];
    }
}
