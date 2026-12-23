<?php

namespace Nexmail\Products\Requests;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Types\ProductInput;

class UpsertProductsRequest extends JsonSerializableType
{
    /**
     * @var ProductInput $body
     */
    public ProductInput $body;

    /**
     * @param array{
     *   body: ProductInput,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->body = $values['body'];
    }
}
