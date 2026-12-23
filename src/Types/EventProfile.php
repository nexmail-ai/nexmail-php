<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class EventProfile extends JsonSerializableType
{
    /**
     * @var ?string $email Required unless userId or externalId is given
     */
    #[JsonProperty('email')]
    public ?string $email;

    /**
     * @var ?string $userId Your own ID for this person, as in PUT /users/{userId} and in your app. Wins over externalId
     */
    #[JsonProperty('userId')]
    public ?string $userId;

    /**
     * @var ?string $externalId The externalId of POST /profiles
     */
    #[JsonProperty('externalId')]
    public ?string $externalId;

    /**
     * @var ?string $firstName
     */
    #[JsonProperty('firstName')]
    public ?string $firstName;

    /**
     * @var ?string $lastName
     */
    #[JsonProperty('lastName')]
    public ?string $lastName;

    /**
     * @param array{
     *   email?: ?string,
     *   userId?: ?string,
     *   externalId?: ?string,
     *   firstName?: ?string,
     *   lastName?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->email = $values['email'] ?? null;
        $this->userId = $values['userId'] ?? null;
        $this->externalId = $values['externalId'] ?? null;
        $this->firstName = $values['firstName'] ?? null;
        $this->lastName = $values['lastName'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
