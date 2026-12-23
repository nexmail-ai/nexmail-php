<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use DateTime;
use Nexmail\Core\Types\Date;

class ListMember extends JsonSerializableType
{
    /**
     * @var ?string $profileId
     */
    #[JsonProperty('profileId')]
    public ?string $profileId;

    /**
     * @var ?string $email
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
     * @var ?value-of<MemberStatus> $status
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?DateTime $subscribedAt
     */
    #[JsonProperty('subscribedAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $subscribedAt;

    /**
     * @var ?DateTime $unsubscribedAt
     */
    #[JsonProperty('unsubscribedAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $unsubscribedAt;

    /**
     * @var ?DateTime $joinedAt When the person first joined the list
     */
    #[JsonProperty('joinedAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $joinedAt;

    /**
     * @param array{
     *   profileId?: ?string,
     *   email?: ?string,
     *   firstName?: ?string,
     *   lastName?: ?string,
     *   status?: ?value-of<MemberStatus>,
     *   subscribedAt?: ?DateTime,
     *   unsubscribedAt?: ?DateTime,
     *   joinedAt?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->profileId = $values['profileId'] ?? null;
        $this->email = $values['email'] ?? null;
        $this->firstName = $values['firstName'] ?? null;
        $this->lastName = $values['lastName'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->subscribedAt = $values['subscribedAt'] ?? null;
        $this->unsubscribedAt = $values['unsubscribedAt'] ?? null;
        $this->joinedAt = $values['joinedAt'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
