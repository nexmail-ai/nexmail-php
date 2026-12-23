<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class Consent extends JsonSerializableType
{
    /**
     * @var string $source Where consent was given, e.g. a form or checkout name. Stored on the consent record.
     */
    #[JsonProperty('source')]
    public string $source;

    /**
     * @var ?string $text The consent wording the person agreed to.
     */
    #[JsonProperty('text')]
    public ?string $text;

    /**
     * @var ?string $ipAddress The person's IP address
     */
    #[JsonProperty('ipAddress')]
    public ?string $ipAddress;

    /**
     * @var ?string $userAgent The person's user agent
     */
    #[JsonProperty('userAgent')]
    public ?string $userAgent;

    /**
     * @param array{
     *   source: string,
     *   text?: ?string,
     *   ipAddress?: ?string,
     *   userAgent?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->source = $values['source'];
        $this->text = $values['text'] ?? null;
        $this->ipAddress = $values['ipAddress'] ?? null;
        $this->userAgent = $values['userAgent'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
