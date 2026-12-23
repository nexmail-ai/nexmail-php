<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class ClickTrackingState extends JsonSerializableType
{
    /**
     * @var ?bool $available False where custom click tracking domains are not offered: nothing can be set up, and the writes answer 503
     */
    #[JsonProperty('available')]
    public ?bool $available;

    /**
     * @var ?string $cnameTarget What the CNAME points at
     */
    #[JsonProperty('cnameTarget')]
    public ?string $cnameTarget;

    /**
     * @var ?string $sendingDomain The brand's sending domain, if any
     */
    #[JsonProperty('sendingDomain')]
    public ?string $sendingDomain;

    /**
     * @var ?bool $sendingDomainVerified Setup needs a verified sending domain
     */
    #[JsonProperty('sendingDomainVerified')]
    public ?bool $sendingDomainVerified;

    /**
     * @var ?string $suggestedHostname click.<sending domain>
     */
    #[JsonProperty('suggestedHostname')]
    public ?string $suggestedHostname;

    /**
     * @var ?string $trackingDomainInUse The host links and opens use right now; null means the default tracking domain
     */
    #[JsonProperty('trackingDomainInUse')]
    public ?string $trackingDomainInUse;

    /**
     * @var ?ClickTrackingDomain $domain
     */
    #[JsonProperty('domain')]
    public ?ClickTrackingDomain $domain;

    /**
     * @param array{
     *   available?: ?bool,
     *   cnameTarget?: ?string,
     *   sendingDomain?: ?string,
     *   sendingDomainVerified?: ?bool,
     *   suggestedHostname?: ?string,
     *   trackingDomainInUse?: ?string,
     *   domain?: ?ClickTrackingDomain,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->available = $values['available'] ?? null;
        $this->cnameTarget = $values['cnameTarget'] ?? null;
        $this->sendingDomain = $values['sendingDomain'] ?? null;
        $this->sendingDomainVerified = $values['sendingDomainVerified'] ?? null;
        $this->suggestedHostname = $values['suggestedHostname'] ?? null;
        $this->trackingDomainInUse = $values['trackingDomainInUse'] ?? null;
        $this->domain = $values['domain'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
