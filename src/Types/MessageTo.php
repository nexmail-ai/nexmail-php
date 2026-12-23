<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class MessageTo extends JsonSerializableType
{
    /**
     * @var ?string $email The address to send to
     */
    #[JsonProperty('email')]
    public ?string $email;

    /**
     * @var ?string $userId Your own ID for this person, the one your app signs in with. With an email, the two are stored together. Alone, an email goes to the address nexmail has for them.
     */
    #[JsonProperty('userId')]
    public ?string $userId;

    /**
     * @param array{
     *   email?: ?string,
     *   userId?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->email = $values['email'] ?? null;
        $this->userId = $values['userId'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
