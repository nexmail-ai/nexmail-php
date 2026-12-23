<?php

namespace Nexmail\Tickets\Requests;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class TicketRevision extends JsonSerializableType
{
    /**
     * @var string $prompt What should change about the design you were shown, in plain language. Name the target explicitly ("the hero headline", "the second product block").
     */
    #[JsonProperty('prompt')]
    public string $prompt;

    /**
     * @param array{
     *   prompt: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->prompt = $values['prompt'];
    }
}
