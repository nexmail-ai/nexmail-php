<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use DateTime;
use Nexmail\Core\Types\Date;

class PrivacyRequest extends JsonSerializableType
{
    /**
     * @var ?string $requestId
     */
    #[JsonProperty('requestId')]
    public ?string $requestId;

    /**
     * @var ?value-of<PrivacyRequestStatus> $status processing: the profile data is already gone; the person's events are deleted within about 20 minutes. completed: everything is deleted. failed: the event deletion kept failing after repeated attempts (the profile data is still gone); contact support with the request id.
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?float $profilesDeleted Profile rows of the person that were deleted
     */
    #[JsonProperty('profilesDeleted')]
    public ?float $profilesDeleted;

    /**
     * @var ?DateTime $createdAt
     */
    #[JsonProperty('createdAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $createdAt;

    /**
     * @var ?DateTime $eventsDeletedAt When the events were deleted
     */
    #[JsonProperty('eventsDeletedAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $eventsDeletedAt;

    /**
     * @var ?DateTime $completedAt
     */
    #[JsonProperty('completedAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $completedAt;

    /**
     * @param array{
     *   requestId?: ?string,
     *   status?: ?value-of<PrivacyRequestStatus>,
     *   profilesDeleted?: ?float,
     *   createdAt?: ?DateTime,
     *   eventsDeletedAt?: ?DateTime,
     *   completedAt?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->requestId = $values['requestId'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->profilesDeleted = $values['profilesDeleted'] ?? null;
        $this->createdAt = $values['createdAt'] ?? null;
        $this->eventsDeletedAt = $values['eventsDeletedAt'] ?? null;
        $this->completedAt = $values['completedAt'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
