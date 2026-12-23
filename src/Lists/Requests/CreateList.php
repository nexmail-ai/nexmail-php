<?php

namespace Nexmail\Lists\Requests;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class CreateList extends JsonSerializableType
{
    /**
     * @var string $name Unique per brand, case-insensitive. A live list with this name is returned as it is.
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var ?bool $doubleOptIn Confirm signups by email (double opt-in). Default false. Only applied when the list is created.
     */
    #[JsonProperty('doubleOptIn')]
    public ?bool $doubleOptIn;

    /**
     * @var ?bool $openToForms Let browser signup with the publishable key add people to the list. Default true. Only applied when the list is created.
     */
    #[JsonProperty('openToForms')]
    public ?bool $openToForms;

    /**
     * @param array{
     *   name: string,
     *   doubleOptIn?: ?bool,
     *   openToForms?: ?bool,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->name = $values['name'];
        $this->doubleOptIn = $values['doubleOptIn'] ?? null;
        $this->openToForms = $values['openToForms'] ?? null;
    }
}
