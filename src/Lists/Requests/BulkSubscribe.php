<?php

namespace Nexmail\Lists\Requests;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Types\BulkSubscribeProfile;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;
use Nexmail\Types\Consent;

class BulkSubscribe extends JsonSerializableType
{
    /**
     * @var array<BulkSubscribeProfile> $profiles 1 to 100 people. An address given twice is handled once and reported for each.
     */
    #[JsonProperty('profiles'), ArrayType([BulkSubscribeProfile::class])]
    public array $profiles;

    /**
     * @var Consent $consent Consent proof for everyone in the call who has none of their own
     */
    #[JsonProperty('consent')]
    public Consent $consent;

    /**
     * @param array{
     *   profiles: array<BulkSubscribeProfile>,
     *   consent: Consent,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->profiles = $values['profiles'];
        $this->consent = $values['consent'];
    }
}
