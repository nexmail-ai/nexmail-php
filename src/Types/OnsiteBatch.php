<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class OnsiteBatch extends JsonSerializableType
{
    /**
     * @var ?string $k The brand's publishable key
     */
    #[JsonProperty('k')]
    public ?string $k;

    /**
     * @var ?array<OnsiteMessage> $batch
     */
    #[JsonProperty('batch'), ArrayType([OnsiteMessage::class])]
    public ?array $batch;

    /**
     * @var ?bool $consent The page withdrew tracking consent: the batch is dropped
     */
    #[JsonProperty('consent')]
    public ?bool $consent;

    /**
     * @var ?bool $wd navigator.webdriver as the page saw it
     */
    #[JsonProperty('wd')]
    public ?bool $wd;

    /**
     * @param array{
     *   k?: ?string,
     *   batch?: ?array<OnsiteMessage>,
     *   consent?: ?bool,
     *   wd?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->k = $values['k'] ?? null;
        $this->batch = $values['batch'] ?? null;
        $this->consent = $values['consent'] ?? null;
        $this->wd = $values['wd'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
