<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class BrandSender extends JsonSerializableType
{
    /**
     * @var ?string $id Saved sender id; null for the brand default, which lives on the brand profile
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $fromName Sender name
     */
    #[JsonProperty('fromName')]
    public ?string $fromName;

    /**
     * @var ?string $fromEmail Sender email address
     */
    #[JsonProperty('fromEmail')]
    public ?string $fromEmail;

    /**
     * @var ?string $replyTo Reply-to address
     */
    #[JsonProperty('replyTo')]
    public ?string $replyTo;

    /**
     * @var ?bool $isDefault The brand's default sender. At most one, always first.
     */
    #[JsonProperty('isDefault')]
    public ?bool $isDefault;

    /**
     * @var ?string $lastUsedAt ISO 8601 time an export last sent from it
     */
    #[JsonProperty('lastUsedAt')]
    public ?string $lastUsedAt;

    /**
     * @param array{
     *   id?: ?string,
     *   fromName?: ?string,
     *   fromEmail?: ?string,
     *   replyTo?: ?string,
     *   isDefault?: ?bool,
     *   lastUsedAt?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->fromName = $values['fromName'] ?? null;
        $this->fromEmail = $values['fromEmail'] ?? null;
        $this->replyTo = $values['replyTo'] ?? null;
        $this->isDefault = $values['isDefault'] ?? null;
        $this->lastUsedAt = $values['lastUsedAt'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
