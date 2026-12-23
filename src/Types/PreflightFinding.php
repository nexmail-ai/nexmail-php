<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class PreflightFinding extends JsonSerializableType
{
    /**
     * @var ?string $code Namespaced check code, e.g. links.broken
     */
    #[JsonProperty('code')]
    public ?string $code;

    /**
     * @var ?value-of<PreflightFindingSeverity> $severity blocker means the email should not be sent as-is
     */
    #[JsonProperty('severity')]
    public ?string $severity;

    /**
     * @var ?string $message
     */
    #[JsonProperty('message')]
    public ?string $message;

    /**
     * @param array{
     *   code?: ?string,
     *   severity?: ?value-of<PreflightFindingSeverity>,
     *   message?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->code = $values['code'] ?? null;
        $this->severity = $values['severity'] ?? null;
        $this->message = $values['message'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
