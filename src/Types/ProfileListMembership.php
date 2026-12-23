<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use DateTime;
use Nexmail\Core\Types\Date;

class ProfileListMembership extends JsonSerializableType
{
    /**
     * @var ?string $listId
     */
    #[JsonProperty('listId')]
    public ?string $listId;

    /**
     * @var ?string $name
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?value-of<MemberStatus> $status pending: a double opt-in signup waiting for the person to confirm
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
     * @var ?DateTime $optInRequestedAt When the pending confirmation was asked for
     */
    #[JsonProperty('optInRequestedAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $optInRequestedAt;

    /**
     * @param array{
     *   listId?: ?string,
     *   name?: ?string,
     *   status?: ?value-of<MemberStatus>,
     *   subscribedAt?: ?DateTime,
     *   unsubscribedAt?: ?DateTime,
     *   optInRequestedAt?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->listId = $values['listId'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->subscribedAt = $values['subscribedAt'] ?? null;
        $this->unsubscribedAt = $values['unsubscribedAt'] ?? null;
        $this->optInRequestedAt = $values['optInRequestedAt'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
