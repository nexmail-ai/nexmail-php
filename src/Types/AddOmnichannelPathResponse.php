<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class AddOmnichannelPathResponse extends JsonSerializableType
{
    /**
     * @var ?bool $success
     */
    #[JsonProperty('success')]
    public ?bool $success;

    /**
     * @var ?string $espCampaignId The omnichannel campaign id
     */
    #[JsonProperty('espCampaignId')]
    public ?string $espCampaignId;

    /**
     * @var ?string $espMessageId The new email's message id
     */
    #[JsonProperty('espMessageId')]
    public ?string $espMessageId;

    /**
     * @var ?string $editUrl
     */
    #[JsonProperty('editUrl')]
    public ?string $editUrl;

    /**
     * @param array{
     *   success?: ?bool,
     *   espCampaignId?: ?string,
     *   espMessageId?: ?string,
     *   editUrl?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->success = $values['success'] ?? null;
        $this->espCampaignId = $values['espCampaignId'] ?? null;
        $this->espMessageId = $values['espMessageId'] ?? null;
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
