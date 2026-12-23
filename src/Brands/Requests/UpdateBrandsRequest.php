<?php

namespace Nexmail\Brands\Requests;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Types\BrandProfileInput;

class UpdateBrandsRequest extends JsonSerializableType
{
    /**
     * @var BrandProfileInput $body
     */
    public BrandProfileInput $body;

    /**
     * @param array{
     *   body: BrandProfileInput,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->body = $values['body'];
    }
}
