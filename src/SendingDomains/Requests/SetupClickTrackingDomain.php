<?php

namespace Nexmail\SendingDomains\Requests;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class SetupClickTrackingDomain extends JsonSerializableType
{
    /**
     * @var ?string $subdomain Subdomain label under the sending domain (default "click"); a full host under the sending domain is accepted too. "send" is taken by the bounce records
     */
    #[JsonProperty('subdomain')]
    public ?string $subdomain;

    /**
     * @param array{
     *   subdomain?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->subdomain = $values['subdomain'] ?? null;
    }
}
