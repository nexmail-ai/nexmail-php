<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class ClickTrackingRecord extends JsonSerializableType
{
    /**
     * @var ?value-of<ClickTrackingRecordType> $type
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @var ?string $name Fully qualified host name, e.g. click.mail.brand.com
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?string $relativeName The host name without the apex, for DNS providers that want only the host part
     */
    #[JsonProperty('relativeName')]
    public ?string $relativeName;

    /**
     * @var ?string $value What the record points at
     */
    #[JsonProperty('value')]
    public ?string $value;

    /**
     * @param array{
     *   type?: ?value-of<ClickTrackingRecordType>,
     *   name?: ?string,
     *   relativeName?: ?string,
     *   value?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->type = $values['type'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->relativeName = $values['relativeName'] ?? null;
        $this->value = $values['value'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
