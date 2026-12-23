<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class BulkProductResult extends JsonSerializableType
{
    /**
     * @var ?string $externalId externalId this result refers to
     */
    #[JsonProperty('externalId')]
    public ?string $externalId;

    /**
     * @var ?value-of<BulkProductResultStatus> $status
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?string $id nexmail product id when upserted
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $error Why this item failed
     */
    #[JsonProperty('error')]
    public ?string $error;

    /**
     * @param array{
     *   externalId?: ?string,
     *   status?: ?value-of<BulkProductResultStatus>,
     *   id?: ?string,
     *   error?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->externalId = $values['externalId'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->id = $values['id'] ?? null;
        $this->error = $values['error'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
