<?php

namespace Nexmail\Esp\Requests;

use Nexmail\Core\Json\JsonSerializableType;

class ExportsEspRequest extends JsonSerializableType
{
    /**
     * @var ?array<string> $templateId Repeat the parameter for each template: ?templateId=a&templateId=b
     */
    public ?array $templateId;

    /**
     * @param array{
     *   templateId?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->templateId = $values['templateId'] ?? null;
    }
}
