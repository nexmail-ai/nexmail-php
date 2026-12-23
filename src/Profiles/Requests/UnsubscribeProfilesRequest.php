<?php

namespace Nexmail\Profiles\Requests;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Types\ProfileConsentChange;

class UnsubscribeProfilesRequest extends JsonSerializableType
{
    /**
     * @var ProfileConsentChange $body
     */
    public ProfileConsentChange $body;

    /**
     * @param array{
     *   body: ProfileConsentChange,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->body = $values['body'];
    }
}
