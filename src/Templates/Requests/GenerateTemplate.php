<?php

namespace Nexmail\Templates\Requests;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Templates\Types\GenerateTemplateCreativeMode;
use Nexmail\Core\Types\ArrayType;
use Nexmail\Templates\Types\GenerateTemplateOnUnresolved;

class GenerateTemplate extends JsonSerializableType
{
    /**
     * @var string $prompt Design brief for the email. This is what a designer works from, so specifics earn their place: the offer, the audience, the products, the tone, anything that has to appear and anything that must not. There is no conversation on this endpoint -- a question we cannot answer from the brief and the brand becomes a note on the ticket. At most 20,000 characters including the subject, preview text and product ids, which are added to it; a longer brief is refused with 400 and never cut.
     */
    #[JsonProperty('prompt')]
    public string $prompt;

    /**
     * @var ?string $name Short label for the commission, as it appears on our queue and in notifications. Omit and one is taken from the opening line of the prompt. It names the work rather than the finished design, which is named as it is built.
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?string $subject Subject line you want on the finished email. Carried into the brief as an instruction rather than written onto a draft up front, because nothing exists to write it onto until the work is built.
     */
    #[JsonProperty('subject')]
    public ?string $subject;

    /**
     * @var ?string $previewText Inbox preview text you want on the finished email. Same handling as subject.
     */
    #[JsonProperty('previewText')]
    public ?string $previewText;

    /**
     * @var ?value-of<GenerateTemplateCreativeMode> $creativeMode Accepted and ignored. Design ambition and the live-text against screenshot mix are now decided by the producer from the brand's package and the brief, which is more than this request carries, so a mode set here would override a better-informed choice. Ask for what you want in the prompt instead.
     */
    #[JsonProperty('creativeMode')]
    public ?string $creativeMode;

    /**
     * @var ?array<string> $attachedProductIds Product variant ids to feature as imagery and merge data. These are the variant ids from the products endpoints, not product ids -- a variant is what carries the price and the image the email renders. Ids that do not belong to this brand are rejected.
     */
    #[JsonProperty('attachedProductIds'), ArrayType(['string'])]
    public ?array $attachedProductIds;

    /**
     * @var ?value-of<GenerateTemplateOnUnresolved> $onUnresolved Accepted and ignored. It chose between building around an unresolvable reference and ending the turn with a question, and neither happens now: the brief goes to a producer, and anything that cannot be settled from it and the brand package is raised on the ticket rather than ending the work. Watch blocked and blockedReason on the ticket for that. Passing attachedProductIds still avoids the situation entirely.
     */
    #[JsonProperty('onUnresolved')]
    public ?string $onUnresolved;

    /**
     * @var ?string $externalId Your own id for this commission, unique per brand. Send it and a retry is safe: a commission with an externalId this brand already has returns that ticket instead of opening another, whatever its state, and the rest of the body is ignored. Look a ticket up by it with GET /v1/public/brands/{clientId}/tickets?externalId=.
     */
    #[JsonProperty('externalId')]
    public ?string $externalId;

    /**
     * @param array{
     *   prompt: string,
     *   name?: ?string,
     *   subject?: ?string,
     *   previewText?: ?string,
     *   creativeMode?: ?value-of<GenerateTemplateCreativeMode>,
     *   attachedProductIds?: ?array<string>,
     *   onUnresolved?: ?value-of<GenerateTemplateOnUnresolved>,
     *   externalId?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->prompt = $values['prompt'];
        $this->name = $values['name'] ?? null;
        $this->subject = $values['subject'] ?? null;
        $this->previewText = $values['previewText'] ?? null;
        $this->creativeMode = $values['creativeMode'] ?? null;
        $this->attachedProductIds = $values['attachedProductIds'] ?? null;
        $this->onUnresolved = $values['onUnresolved'] ?? null;
        $this->externalId = $values['externalId'] ?? null;
    }
}
