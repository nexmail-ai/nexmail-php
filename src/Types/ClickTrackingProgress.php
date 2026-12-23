<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class ClickTrackingProgress extends JsonSerializableType
{
    /**
     * @var ?bool $dns The CNAME points at the tracking target
     */
    #[JsonProperty('dns')]
    public ?bool $dns;

    /**
     * @var ?bool $certificate The certificate is issued and live
     */
    #[JsonProperty('certificate')]
    public ?bool $certificate;

    /**
     * @var ?bool $https The HTTPS check passed and links use the domain
     */
    #[JsonProperty('https')]
    public ?bool $https;

    /**
     * @param array{
     *   dns?: ?bool,
     *   certificate?: ?bool,
     *   https?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->dns = $values['dns'] ?? null;
        $this->certificate = $values['certificate'] ?? null;
        $this->https = $values['https'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
