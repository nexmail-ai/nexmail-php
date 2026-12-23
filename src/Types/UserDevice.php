<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use DateTime;
use Nexmail\Core\Types\Date;

class UserDevice extends JsonSerializableType
{
    /**
     * @var ?value-of<UserDevicePlatform> $platform
     */
    #[JsonProperty('platform')]
    public ?string $platform;

    /**
     * @var ?string $deviceModel
     */
    #[JsonProperty('deviceModel')]
    public ?string $deviceModel;

    /**
     * @var ?string $osVersion
     */
    #[JsonProperty('osVersion')]
    public ?string $osVersion;

    /**
     * @var ?string $appVersion
     */
    #[JsonProperty('appVersion')]
    public ?string $appVersion;

    /**
     * @var ?value-of<UserDevicePermission> $permission
     */
    #[JsonProperty('permission')]
    public ?string $permission;

    /**
     * @var ?bool $reachable Whether a push would show on it
     */
    #[JsonProperty('reachable')]
    public ?bool $reachable;

    /**
     * @var ?DateTime $lastSeenAt
     */
    #[JsonProperty('lastSeenAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $lastSeenAt;

    /**
     * @param array{
     *   platform?: ?value-of<UserDevicePlatform>,
     *   deviceModel?: ?string,
     *   osVersion?: ?string,
     *   appVersion?: ?string,
     *   permission?: ?value-of<UserDevicePermission>,
     *   reachable?: ?bool,
     *   lastSeenAt?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->platform = $values['platform'] ?? null;
        $this->deviceModel = $values['deviceModel'] ?? null;
        $this->osVersion = $values['osVersion'] ?? null;
        $this->appVersion = $values['appVersion'] ?? null;
        $this->permission = $values['permission'] ?? null;
        $this->reachable = $values['reachable'] ?? null;
        $this->lastSeenAt = $values['lastSeenAt'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
