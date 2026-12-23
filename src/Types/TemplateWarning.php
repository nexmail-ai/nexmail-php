<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class TemplateWarning extends JsonSerializableType
{
    /**
     * @var ?value-of<TemplateWarningCode> $code Stable machine-readable kind, safe to branch on.
     */
    #[JsonProperty('code')]
    public ?string $code;

    /**
     * @var ?string $detail Which specific thing was affected, and what was done about it.
     */
    #[JsonProperty('detail')]
    public ?string $detail;

    /**
     * @param array{
     *   code?: ?value-of<TemplateWarningCode>,
     *   detail?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->code = $values['code'] ?? null;
        $this->detail = $values['detail'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
