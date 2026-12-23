<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use DateTime;
use Nexmail\Core\Types\Date;
use Nexmail\Core\Types\ArrayType;

class Template extends JsonSerializableType
{
    /**
     * @var ?string $id
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $name
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?string $subject
     */
    #[JsonProperty('subject')]
    public ?string $subject;

    /**
     * @var ?string $previewText
     */
    #[JsonProperty('previewText')]
    public ?string $previewText;

    /**
     * @var ?DateTime $createdAt
     */
    #[JsonProperty('createdAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $createdAt;

    /**
     * @var ?DateTime $updatedAt
     */
    #[JsonProperty('updatedAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $updatedAt;

    /**
     * @var ?string $screenshotUrl Rendered preview image
     */
    #[JsonProperty('screenshotUrl')]
    public ?string $screenshotUrl;

    /**
     * @var ?string $html Compiled, email-client-ready HTML. Null until the template has been compiled.
     */
    #[JsonProperty('html')]
    public ?string $html;

    /**
     * @var ?value-of<TemplateStatus> $status Where the most recent generation or edit got to. Poll on this rather than on html: generating means a turn is still running and html is expected; ready means html is present and the email is fetchable; needs_input means the turn ended deliberately without an email because the agent needs something from you, and no amount of further polling will change that; failed means the turn errored. Subject and preview text can be populated in every one of these states, so their presence is not a completion signal.
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?string $error Why the generation stopped, when status is needs_input or failed. For needs_input this is the question the agent asked; answer it by POSTing to the edit endpoint on this same template, which replays the earlier turns to the agent so your reply reads as one. Null otherwise.
     */
    #[JsonProperty('error')]
    public ?string $error;

    /**
     * @var ?value-of<TemplateErrorCode> $errorCode Machine-readable form of error, for branching without matching on prose. clarification_required pairs with status needs_input: the turn stopped deliberately and the message is the question to answer. generation_failed pairs with status failed: the turn errored. Null whenever error is null.
     */
    #[JsonProperty('errorCode')]
    public ?string $errorCode;

    /**
     * @var ?array<TemplateWarning> $warnings Gaps the agent designed around instead of stopping on, when onUnresolved was best_effort. An email with warnings is complete and sendable, but something the brief named is not in it -- typically a product absent from the catalog. Empty on a clean generation. Worth reading even when status is ready: this is the only place a shortfall is visible, since the finished email looks no different for having been built around one.
     */
    #[JsonProperty('warnings'), ArrayType([TemplateWarning::class])]
    public ?array $warnings;

    /**
     * @param array{
     *   id?: ?string,
     *   name?: ?string,
     *   subject?: ?string,
     *   previewText?: ?string,
     *   createdAt?: ?DateTime,
     *   updatedAt?: ?DateTime,
     *   screenshotUrl?: ?string,
     *   html?: ?string,
     *   status?: ?value-of<TemplateStatus>,
     *   error?: ?string,
     *   errorCode?: ?value-of<TemplateErrorCode>,
     *   warnings?: ?array<TemplateWarning>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->subject = $values['subject'] ?? null;
        $this->previewText = $values['previewText'] ?? null;
        $this->createdAt = $values['createdAt'] ?? null;
        $this->updatedAt = $values['updatedAt'] ?? null;
        $this->screenshotUrl = $values['screenshotUrl'] ?? null;
        $this->html = $values['html'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->error = $values['error'] ?? null;
        $this->errorCode = $values['errorCode'] ?? null;
        $this->warnings = $values['warnings'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
