<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use DateTime;
use Nexmail\Core\Types\Date;

class EspCampaignResult extends JsonSerializableType
{
    /**
     * @var ?bool $success
     */
    #[JsonProperty('success')]
    public ?bool $success;

    /**
     * @var ?string $espCampaignId
     */
    #[JsonProperty('espCampaignId')]
    public ?string $espCampaignId;

    /**
     * @var ?string $espProvider
     */
    #[JsonProperty('espProvider')]
    public ?string $espProvider;

    /**
     * @var ?string $status ESP-side status, e.g. 'draft', 'scheduled'
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?DateTime $createdAt
     */
    #[JsonProperty('createdAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $createdAt;

    /**
     * @var ?string $editUrl Deep link to the campaign in the ESP
     */
    #[JsonProperty('editUrl')]
    public ?string $editUrl;

    /**
     * @param array{
     *   success?: ?bool,
     *   espCampaignId?: ?string,
     *   espProvider?: ?string,
     *   status?: ?string,
     *   createdAt?: ?DateTime,
     *   editUrl?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->success = $values['success'] ?? null;
        $this->espCampaignId = $values['espCampaignId'] ?? null;
        $this->espProvider = $values['espProvider'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->createdAt = $values['createdAt'] ?? null;
        $this->editUrl = $values['editUrl'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
