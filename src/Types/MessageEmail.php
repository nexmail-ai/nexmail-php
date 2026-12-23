<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class MessageEmail extends JsonSerializableType
{
    /**
     * @var ?string $subject Required, unless the template has a subject line. Replaces the template's.
     */
    #[JsonProperty('subject')]
    public ?string $subject;

    /**
     * @var ?string $templateId A nexmail template to send, instead of html and text
     */
    #[JsonProperty('templateId')]
    public ?string $templateId;

    /**
     * @var ?string $html Your own HTML. Sent exactly as written, unless you send data with it.
     */
    #[JsonProperty('html')]
    public ?string $html;

    /**
     * @var ?string $text The plain text part. Left out, it is made from the html.
     */
    #[JsonProperty('text')]
    public ?string $text;

    /**
     * @var ?array<string, mixed> $data Values for the dynamic fields, at most 64 KB. `{{ nx.event.order.id }}` reads data.order.id, and `{% nx.for item in nx.event.items %}{{ item.name }}{% nx.endfor %}` repeats for each of data.items, the same tags flow emails use. Values are HTML-escaped.
     */
    #[JsonProperty('data'), ArrayType(['string' => 'mixed'])]
    public ?array $data;

    /**
     * @var ?string $fromName The sender name. Default: the brand's. The address is always the brand's.
     */
    #[JsonProperty('fromName')]
    public ?string $fromName;

    /**
     * @var ?string $replyTo Default: the brand's reply-to
     */
    #[JsonProperty('replyTo')]
    public ?string $replyTo;

    /**
     * @var ?bool $trackClicks Rewrite links to record clicks. Default: true for a template, false for your own html, whose links go out untouched.
     */
    #[JsonProperty('trackClicks')]
    public ?bool $trackClicks;

    /**
     * @param array{
     *   subject?: ?string,
     *   templateId?: ?string,
     *   html?: ?string,
     *   text?: ?string,
     *   data?: ?array<string, mixed>,
     *   fromName?: ?string,
     *   replyTo?: ?string,
     *   trackClicks?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->subject = $values['subject'] ?? null;
        $this->templateId = $values['templateId'] ?? null;
        $this->html = $values['html'] ?? null;
        $this->text = $values['text'] ?? null;
        $this->data = $values['data'] ?? null;
        $this->fromName = $values['fromName'] ?? null;
        $this->replyTo = $values['replyTo'] ?? null;
        $this->trackClicks = $values['trackClicks'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
