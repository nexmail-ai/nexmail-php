<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class BrandColor extends JsonSerializableType
{
    /**
     * @var ?string $hex
     */
    #[JsonProperty('hex')]
    public ?string $hex;

    /**
     * @var ?array<string, mixed> $role
     */
    #[JsonProperty('role'), ArrayType(['string' => 'mixed'])]
    public ?array $role;

    /**
     * @var ?array<string, mixed> $name
     */
    #[JsonProperty('name'), ArrayType(['string' => 'mixed'])]
    public ?array $name;

    /**
     * @param array{
     *   hex?: ?string,
     *   role?: ?array<string, mixed>,
     *   name?: ?array<string, mixed>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->hex = $values['hex'] ?? null;
        $this->role = $values['role'] ?? null;
        $this->name = $values['name'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
