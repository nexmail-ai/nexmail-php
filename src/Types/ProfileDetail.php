<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;
use DateTime;
use Nexmail\Core\Types\Date;

class ProfileDetail extends JsonSerializableType
{
    /**
     * @var ?string $profileId
     */
    #[JsonProperty('profileId')]
    public ?string $profileId;

    /**
     * @var ?string $email Lowercased
     */
    #[JsonProperty('email')]
    public ?string $email;

    /**
     * @var ?string $externalId Your id for this person, when set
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
     * @var ?string $phone
     */
    #[JsonProperty('phone')]
    public ?string $phone;

    /**
     * @var ?string $source Where the profile came from: 'nexmail', 'klaviyo', or the store's domain
     */
    #[JsonProperty('source')]
    public ?string $source;

    /**
     * @var ?array<string, mixed> $properties Custom properties
     */
    #[JsonProperty('properties'), ArrayType(['string' => 'mixed'])]
    public ?array $properties;

    /**
     * @var ?ProfileConsentState $consent Null when the profile has never had email consent recorded
     */
    #[JsonProperty('consent')]
    public ?ProfileConsentState $consent;

    /**
     * @var ?ProfileSuppression $suppression Set when the address cannot be mailed by this brand
     */
    #[JsonProperty('suppression')]
    public ?ProfileSuppression $suppression;

    /**
     * @var ?array<ProfileListMembership> $lists Memberships of the brand's lists
     */
    #[JsonProperty('lists'), ArrayType([ProfileListMembership::class])]
    public ?array $lists;

    /**
     * @var ?DateTime $createdAt
     */
    #[JsonProperty('createdAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $createdAt;

    /**
     * @var ?DateTime $updatedAt
     */
    #[JsonProperty('updatedAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $updatedAt;

    /**
     * @param array{
     *   profileId?: ?string,
     *   email?: ?string,
     *   externalId?: ?string,
     *   firstName?: ?string,
     *   lastName?: ?string,
     *   phone?: ?string,
     *   source?: ?string,
     *   properties?: ?array<string, mixed>,
     *   consent?: ?ProfileConsentState,
     *   suppression?: ?ProfileSuppression,
     *   lists?: ?array<ProfileListMembership>,
     *   createdAt?: ?DateTime,
     *   updatedAt?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->profileId = $values['profileId'] ?? null;
        $this->email = $values['email'] ?? null;
        $this->externalId = $values['externalId'] ?? null;
        $this->firstName = $values['firstName'] ?? null;
        $this->lastName = $values['lastName'] ?? null;
        $this->phone = $values['phone'] ?? null;
        $this->source = $values['source'] ?? null;
        $this->properties = $values['properties'] ?? null;
        $this->consent = $values['consent'] ?? null;
        $this->suppression = $values['suppression'] ?? null;
        $this->lists = $values['lists'] ?? null;
        $this->createdAt = $values['createdAt'] ?? null;
        $this->updatedAt = $values['updatedAt'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
