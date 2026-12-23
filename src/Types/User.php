<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class User extends JsonSerializableType
{
    /**
     * @var ?string $userId
     */
    #[JsonProperty('userId')]
    public ?string $userId;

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
     * @var ?array<UserDevice> $devices The phones they are signed in on, seen last first; at most 50
     */
    #[JsonProperty('devices'), ArrayType([UserDevice::class])]
    public ?array $devices;

    /**
     * @param array{
     *   userId?: ?string,
     *   profileId?: ?string,
     *   email?: ?string,
     *   devices?: ?array<UserDevice>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->userId = $values['userId'] ?? null;
        $this->profileId = $values['profileId'] ?? null;
        $this->email = $values['email'] ?? null;
        $this->devices = $values['devices'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
