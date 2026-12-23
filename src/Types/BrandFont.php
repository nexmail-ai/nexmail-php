<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class BrandFont extends JsonSerializableType
{
    /**
     * @var ?string $family
     */
    #[JsonProperty('family')]
    public ?string $family;

    /**
     * @var ?array<string, mixed> $role
     */
    #[JsonProperty('role'), ArrayType(['string' => 'mixed'])]
    public ?array $role;

    /**
     * @var ?array<string, mixed> $weight
     */
    #[JsonProperty('weight'), ArrayType(['string' => 'mixed'])]
    public ?array $weight;

    /**
     * @param array{
     *   family?: ?string,
     *   role?: ?array<string, mixed>,
     *   weight?: ?array<string, mixed>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->family = $values['family'] ?? null;
        $this->role = $values['role'] ?? null;
        $this->weight = $values['weight'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
