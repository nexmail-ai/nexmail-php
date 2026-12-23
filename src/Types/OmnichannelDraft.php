<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class OmnichannelDraft extends JsonSerializableType
{
    /**
     * @var ?string $espCampaignId The omnichannel campaign id in the ESP
     */
    #[JsonProperty('espCampaignId')]
    public ?string $espCampaignId;

    /**
     * @var ?string $name Display name (the campaign's first email subject)
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?string $createdAt ISO 8601
     */
    #[JsonProperty('createdAt')]
    public ?string $createdAt;

    /**
     * @var ?string $editUrl
     */
    #[JsonProperty('editUrl')]
    public ?string $editUrl;

    /**
     * @var ?array<OmnichannelDraftPath> $paths
     */
    #[JsonProperty('paths'), ArrayType([OmnichannelDraftPath::class])]
    public ?array $paths;

    /**
     * @param array{
     *   espCampaignId?: ?string,
     *   name?: ?string,
     *   createdAt?: ?string,
     *   editUrl?: ?string,
     *   paths?: ?array<OmnichannelDraftPath>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->espCampaignId = $values['espCampaignId'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->createdAt = $values['createdAt'] ?? null;
        $this->editUrl = $values['editUrl'] ?? null;
        $this->paths = $values['paths'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
