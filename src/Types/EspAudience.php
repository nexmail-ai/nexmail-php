<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class EspAudience extends JsonSerializableType
{
    /**
     * @var ?string $id Audience id, as passed to campaign creation
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $name
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?string $type 'list' or 'segment'
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @var ?float $memberCount Profiles in the audience when the ESP reports it
     */
    #[JsonProperty('memberCount')]
    public ?float $memberCount;

    /**
     * @param array{
     *   id?: ?string,
     *   name?: ?string,
     *   type?: ?string,
     *   memberCount?: ?float,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->type = $values['type'] ?? null;
        $this->memberCount = $values['memberCount'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
