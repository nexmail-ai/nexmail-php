<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use DateTime;
use Nexmail\Core\Types\Date;
use Nexmail\Core\Types\ArrayType;

class Ticket extends JsonSerializableType
{
    /**
     * @var ?string $id
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $externalId The externalId you commissioned this ticket with, or null.
     */
    #[JsonProperty('externalId')]
    public ?string $externalId;

    /**
     * @var ?value-of<TicketType> $type What this ticket produces
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @var ?value-of<TicketStatus> $status Where the work is. `queued` is commissioned and not yet picked up, `in_production` is being built or reworked, `in_review` is yours to approve or send back, `scheduled` is approved and handed to your ESP, `sent` is confirmed out, `delivered` is handed over with nothing left to send, `missed` means the date passed without shipping.
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?bool $blocked True when the work is waiting on you for something other than review -- an asset, an answer, an approval elsewhere. The status does not move while a ticket is blocked, because handing the ball over is not the same as changing what stage the work is at.
     */
    #[JsonProperty('blocked')]
    public ?bool $blocked;

    /**
     * @var ?string $blockedReason What we are waiting on, when blocked is true. Null otherwise.
     */
    #[JsonProperty('blockedReason')]
    public ?string $blockedReason;

    /**
     * @var ?string $title
     */
    #[JsonProperty('title')]
    public ?string $title;

    /**
     * @var ?string $brief The brief this ticket is being built from, as it was recorded.
     */
    #[JsonProperty('brief')]
    public ?string $brief;

    /**
     * @var ?value-of<TicketSectionCategory> $sectionCategory Which section a `section` ticket produces. Null on every other type.
     */
    #[JsonProperty('sectionCategory')]
    public ?string $sectionCategory;

    /**
     * @var ?string $templateId The finished email, once it is yours. Null until a lead publishes the design -- and until then the template is not readable through GET /templates/{templateId} either, because work in progress is deliberately invisible while it is with our team. A non-null value here is the signal that the template endpoints will answer for it.
     */
    #[JsonProperty('templateId')]
    public ?string $templateId;

    /**
     * @var ?float $openRoundNumber The revision round currently open, counting from 1, or null when none is. Rounds are unlimited.
     */
    #[JsonProperty('openRoundNumber')]
    public ?float $openRoundNumber;

    /**
     * @var ?DateTime $dueAt When we owe you a first design.
     */
    #[JsonProperty('dueAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $dueAt;

    /**
     * @var ?DateTime $sendAt The send date, when this ticket is tied to one.
     */
    #[JsonProperty('sendAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $sendAt;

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
     * @var ?TicketAbTest $abTest The A/B test this send runs, or null when it is an ordinary send.
     */
    #[JsonProperty('abTest')]
    public ?TicketAbTest $abTest;

    /**
     * @var ?array<TicketVariant> $variants The versions of this send that are yours to fetch, in slot order. Empty until a design has been published to you, and a single entry on a send that is not a test.
     */
    #[JsonProperty('variants'), ArrayType([TicketVariant::class])]
    public ?array $variants;

    /**
     * @param array{
     *   id?: ?string,
     *   externalId?: ?string,
     *   type?: ?value-of<TicketType>,
     *   status?: ?value-of<TicketStatus>,
     *   blocked?: ?bool,
     *   blockedReason?: ?string,
     *   title?: ?string,
     *   brief?: ?string,
     *   sectionCategory?: ?value-of<TicketSectionCategory>,
     *   templateId?: ?string,
     *   openRoundNumber?: ?float,
     *   dueAt?: ?DateTime,
     *   sendAt?: ?DateTime,
     *   createdAt?: ?DateTime,
     *   updatedAt?: ?DateTime,
     *   abTest?: ?TicketAbTest,
     *   variants?: ?array<TicketVariant>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->externalId = $values['externalId'] ?? null;
        $this->type = $values['type'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->blocked = $values['blocked'] ?? null;
        $this->blockedReason = $values['blockedReason'] ?? null;
        $this->title = $values['title'] ?? null;
        $this->brief = $values['brief'] ?? null;
        $this->sectionCategory = $values['sectionCategory'] ?? null;
        $this->templateId = $values['templateId'] ?? null;
        $this->openRoundNumber = $values['openRoundNumber'] ?? null;
        $this->dueAt = $values['dueAt'] ?? null;
        $this->sendAt = $values['sendAt'] ?? null;
        $this->createdAt = $values['createdAt'] ?? null;
        $this->updatedAt = $values['updatedAt'] ?? null;
        $this->abTest = $values['abTest'] ?? null;
        $this->variants = $values['variants'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
