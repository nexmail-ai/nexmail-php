<?php

namespace Nexmail\SendingDomains\Requests;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class SetupSendingDomain extends JsonSerializableType
{
    /**
     * @var string $domain A domain or subdomain the brand controls, e.g. mail.yourbrand.com. A subdomain keeps the root domain's mail untouched
     */
    #[JsonProperty('domain')]
    public string $domain;

    /**
     * @var string $fromAddress The From address; must end in @<domain>
     */
    #[JsonProperty('fromAddress')]
    public string $fromAddress;

    /**
     * @var string $fromName The From display name
     */
    #[JsonProperty('fromName')]
    public string $fromName;

    /**
     * @var ?string $replyTo Reply-To, any domain
     */
    #[JsonProperty('replyTo')]
    public ?string $replyTo;

    /**
     * @param array{
     *   domain: string,
     *   fromAddress: string,
     *   fromName: string,
     *   replyTo?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->domain = $values['domain'];
        $this->fromAddress = $values['fromAddress'];
        $this->fromName = $values['fromName'];
        $this->replyTo = $values['replyTo'] ?? null;
    }
}
