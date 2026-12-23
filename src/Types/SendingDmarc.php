<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class SendingDmarc extends JsonSerializableType
{
    /**
     * @var ?value-of<SendingDmarcStatus> $status found: _dmarc.<domain> has a DMARC record. inherited: it has none, and the organizational domain's record covers it. missing: neither has one (optional; add the recommended record). not_checked: no lookup yet
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?string $parentDomain The organizational domain looked up after the domain itself
     */
    #[JsonProperty('parentDomain')]
    public ?string $parentDomain;

    /**
     * @var ?string $checkedAt ISO time of the last DMARC lookup
     */
    #[JsonProperty('checkedAt')]
    public ?string $checkedAt;

    /**
     * @param array{
     *   status?: ?value-of<SendingDmarcStatus>,
     *   parentDomain?: ?string,
     *   checkedAt?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->status = $values['status'] ?? null;
        $this->parentDomain = $values['parentDomain'] ?? null;
        $this->checkedAt = $values['checkedAt'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
