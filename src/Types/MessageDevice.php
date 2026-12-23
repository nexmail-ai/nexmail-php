<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class MessageDevice extends JsonSerializableType
{
    /**
     * @var ?value-of<MessageDevicePlatform> $platform
     */
    #[JsonProperty('platform')]
    public ?string $platform;

    /**
     * @var ?value-of<MessageDeviceStatus> $status
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?string $errorCode Apple's or Google's own code
     */
    #[JsonProperty('errorCode')]
    public ?string $errorCode;

    /**
     * @param array{
     *   platform?: ?value-of<MessageDevicePlatform>,
     *   status?: ?value-of<MessageDeviceStatus>,
     *   errorCode?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->platform = $values['platform'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->errorCode = $values['errorCode'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
