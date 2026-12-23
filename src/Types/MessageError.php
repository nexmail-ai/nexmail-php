<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class MessageError extends JsonSerializableType
{
    /**
     * @var ?string $code recipient_not_found, send_failed or provider_rejected. Email: recipient_suppressed, domain_not_ready, template_not_found, template_invalid, subject_missing, content_missing, bounced or complained. Push: no_device, device_unregistered, expired, provider_timeout, credentials_missing or credentials_refused. More may be added.
     */
    #[JsonProperty('code')]
    public ?string $code;

    /**
     * @var ?string $message
     */
    #[JsonProperty('message')]
    public ?string $message;

    /**
     * @param array{
     *   code?: ?string,
     *   message?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->code = $values['code'] ?? null;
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
