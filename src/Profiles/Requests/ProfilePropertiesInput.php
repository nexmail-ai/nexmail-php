<?php

namespace Nexmail\Profiles\Requests;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class ProfilePropertiesInput extends JsonSerializableType
{
    /**
     * @var array<string, mixed> $properties Properties to set (null removes a key), at most 100. A key the brand's property catalog has must fit its type, leniently: "42" is a number, "yes" / "no" a boolean, an ISO 8601 date or an epoch number a date, comma separated text a list; a value that does not fit is refused with 422 (details name each key). An unknown key is accepted and joins the catalog with the type its value suggests. Reserved keys (email, phone, phone_number, first_name, last_name, $-prefixed) are ignored and listed in ignoredKeys; keys holding ] or | are refused with 422.
     */
    #[JsonProperty('properties'), ArrayType(['string' => 'mixed'])]
    public array $properties;

    /**
     * @param array{
     *   properties: array<string, mixed>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->properties = $values['properties'];
    }
}
