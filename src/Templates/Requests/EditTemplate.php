<?php

namespace Nexmail\Templates\Requests;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;
use Nexmail\Templates\Types\EditTemplateOnUnresolved;

class EditTemplate extends JsonSerializableType
{
    /**
     * @var string $prompt What should change about the design, in plain language. Name the target explicitly ("the hero headline", "the second product block"). This is the whole instruction: it opens a revision round on the commission the design came from, so anything you want changed belongs in this text rather than in the fields below.
     */
    #[JsonProperty('prompt')]
    public string $prompt;

    /**
     * @var ?string $name Accepted and ignored. A revision round carries one instruction; ask for the rename in the prompt.
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?string $subject Accepted and ignored. Ask for the subject you want in the prompt.
     */
    #[JsonProperty('subject')]
    public ?string $subject;

    /**
     * @var ?string $previewText Accepted and ignored. Same as subject.
     */
    #[JsonProperty('previewText')]
    public ?string $previewText;

    /**
     * @var ?array<string> $attachedProductIds Accepted and ignored, and no longer checked against your catalog -- a value that decides nothing should not be able to fail the request. Name the product you want in the prompt. When the change is large enough to be new work, commission it at POST /v1/public/brands/{clientId}/tickets, where attachedProductIds is read.
     */
    #[JsonProperty('attachedProductIds'), ArrayType(['string'])]
    public ?array $attachedProductIds;

    /**
     * @var ?value-of<EditTemplateOnUnresolved> $onUnresolved Accepted and ignored. Same as on generation.
     */
    #[JsonProperty('onUnresolved')]
    public ?string $onUnresolved;

    /**
     * @param array{
     *   prompt: string,
     *   name?: ?string,
     *   subject?: ?string,
     *   previewText?: ?string,
     *   attachedProductIds?: ?array<string>,
     *   onUnresolved?: ?value-of<EditTemplateOnUnresolved>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->prompt = $values['prompt'];
        $this->name = $values['name'] ?? null;
        $this->subject = $values['subject'] ?? null;
        $this->previewText = $values['previewText'] ?? null;
        $this->attachedProductIds = $values['attachedProductIds'] ?? null;
        $this->onUnresolved = $values['onUnresolved'] ?? null;
    }
}
