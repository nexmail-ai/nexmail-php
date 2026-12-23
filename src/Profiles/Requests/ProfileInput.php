<?php

namespace Nexmail\Profiles\Requests;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class ProfileInput extends JsonSerializableType
{
    /**
     * @var string $email
     */
    #[JsonProperty('email')]
    public string $email;

    /**
     * @var ?string $externalId Your id for this person. Profiles match on it first, then on email. Unique per brand.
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
     * @var ?array<string, mixed> $properties Custom properties, merged into the profile's existing ones; null removes a key. Values are text, numbers, booleans or lists of text. At most 100 keys per request; a profile holds at most 200 keys and 32 KB. Reserved keys (email, phone, phone_number, first_name, last_name, and $-prefixed keys) are not stored as properties: they are ignored and listed in the response's ignoredKeys. New keys join the brand's property catalog.
     */
    #[JsonProperty('properties'), ArrayType(['string' => 'mixed'])]
    public ?array $properties;

    /**
     * @param array{
     *   email: string,
     *   externalId?: ?string,
     *   firstName?: ?string,
     *   lastName?: ?string,
     *   properties?: ?array<string, mixed>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->email = $values['email'];
        $this->externalId = $values['externalId'] ?? null;
        $this->firstName = $values['firstName'] ?? null;
        $this->lastName = $values['lastName'] ?? null;
        $this->properties = $values['properties'] ?? null;
    }
}
