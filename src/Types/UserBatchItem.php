<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class UserBatchItem extends JsonSerializableType
{
    /**
     * @var ?string $email Where their email goes when you send by userId alone. For someone who is also a customer of your connected store, the address the store has is kept.
     */
    #[JsonProperty('email')]
    public ?string $email;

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
     * @var ?array<string, mixed> $properties Custom properties, merged into the profile's existing ones; null removes a key. Values are text, numbers, booleans or lists of text. At most 100 keys per request; a profile holds at most 200 keys and 32 KB. Reserved keys (email, phone, phone_number, first_name, last_name, and $-prefixed keys) are not stored as properties: they are ignored and listed in the response's ignoredKeys. New keys join the brand's property catalog.
     */
    #[JsonProperty('properties'), ArrayType(['string' => 'mixed'])]
    public ?array $properties;

    /**
     * @var string $userId Your own ID for this person
     */
    #[JsonProperty('userId')]
    public string $userId;

    /**
     * @param array{
     *   userId: string,
     *   email?: ?string,
     *   firstName?: ?string,
     *   lastName?: ?string,
     *   properties?: ?array<string, mixed>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->email = $values['email'] ?? null;
        $this->firstName = $values['firstName'] ?? null;
        $this->lastName = $values['lastName'] ?? null;
        $this->properties = $values['properties'] ?? null;
        $this->userId = $values['userId'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
