<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class BulkSubscribeResultItem extends JsonSerializableType
{
    /**
     * @var ?float $index Position in the request
     */
    #[JsonProperty('index')]
    public ?float $index;

    /**
     * @var ?string $email The address as given, lowercased
     */
    #[JsonProperty('email')]
    public ?string $email;

    /**
     * @var ?string $profileId Null when status is failed
     */
    #[JsonProperty('profileId')]
    public ?string $profileId;

    /**
     * @var ?value-of<BulkSubscribeStatus> $status As POST /lists/{listId}/subscribe, per person: the list's opt-in setting decides subscribed or pending. failed: nothing was written for this person; see error.
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?bool $confirmationSent True when this call queued a double opt-in confirmation email
     */
    #[JsonProperty('confirmationSent')]
    public ?bool $confirmationSent;

    /**
     * @var ?bool $suppressed True when the address still cannot be mailed
     */
    #[JsonProperty('suppressed')]
    public ?bool $suppressed;

    /**
     * @var ?string $suppressionReason
     */
    #[JsonProperty('suppressionReason')]
    public ?string $suppressionReason;

    /**
     * @var ?array<string> $ignoredKeys Reserved property keys that were not stored
     */
    #[JsonProperty('ignoredKeys'), ArrayType(['string'])]
    public ?array $ignoredKeys;

    /**
     * @var ?BulkSubscribeError $error
     */
    #[JsonProperty('error')]
    public ?BulkSubscribeError $error;

    /**
     * @param array{
     *   index?: ?float,
     *   email?: ?string,
     *   profileId?: ?string,
     *   status?: ?value-of<BulkSubscribeStatus>,
     *   confirmationSent?: ?bool,
     *   suppressed?: ?bool,
     *   suppressionReason?: ?string,
     *   ignoredKeys?: ?array<string>,
     *   error?: ?BulkSubscribeError,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->index = $values['index'] ?? null;
        $this->email = $values['email'] ?? null;
        $this->profileId = $values['profileId'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->confirmationSent = $values['confirmationSent'] ?? null;
        $this->suppressed = $values['suppressed'] ?? null;
        $this->suppressionReason = $values['suppressionReason'] ?? null;
        $this->ignoredKeys = $values['ignoredKeys'] ?? null;
        $this->error = $values['error'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
