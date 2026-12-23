<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use DateTime;
use Nexmail\Core\Types\Date;

class ProfileConsentState extends JsonSerializableType
{
    /**
     * @var ?string $state Email marketing consent as the profile holds it: 'subscribed' or 'unsubscribed' for consent nexmail recorded; profiles synced from a store or another ESP may carry that source's own value
     */
    #[JsonProperty('state')]
    public ?string $state;

    /**
     * @var ?string $optInLevel single_opt_in or double_opt_in, when known
     */
    #[JsonProperty('optInLevel')]
    public ?string $optInLevel;

    /**
     * @var ?DateTime $updatedAt
     */
    #[JsonProperty('updatedAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $updatedAt;

    /**
     * @param array{
     *   state?: ?string,
     *   optInLevel?: ?string,
     *   updatedAt?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->state = $values['state'] ?? null;
        $this->optInLevel = $values['optInLevel'] ?? null;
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
