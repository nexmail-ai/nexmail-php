<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class EspSendersResponse extends JsonSerializableType
{
    /**
     * @var ?BrandSenderListResponse $data
     */
    #[JsonProperty('data')]
    public ?BrandSenderListResponse $data;

    /**
     * @param array{
     *   data?: ?BrandSenderListResponse,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->data = $values['data'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
