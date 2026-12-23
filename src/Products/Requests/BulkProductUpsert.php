<?php

namespace Nexmail\Products\Requests;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Types\ProductInput;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class BulkProductUpsert extends JsonSerializableType
{
    /**
     * @var array<ProductInput> $products Products to upsert. Max 500 per request.
     */
    #[JsonProperty('products'), ArrayType([ProductInput::class])]
    public array $products;

    /**
     * @param array{
     *   products: array<ProductInput>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->products = $values['products'];
    }
}
