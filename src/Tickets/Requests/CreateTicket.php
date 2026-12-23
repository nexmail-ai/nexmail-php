<?php

namespace Nexmail\Tickets\Requests;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Tickets\Types\CreateTicketType;
use Nexmail\Core\Types\ArrayType;
use Nexmail\Tickets\Types\CreateTicketSectionCategory;
use DateTime;
use Nexmail\Core\Types\Date;
use Nexmail\Types\TicketAbTestRequest;

class CreateTicket extends JsonSerializableType
{
    /**
     * @var string $prompt What to make, in your own words. This is the brief a designer works from, so specifics earn their place: the offer, the audience, the products, the tone, anything that has to appear and anything that must not. There is no conversation on this endpoint -- a question we cannot answer from the brief and the brand becomes a note on the ticket. At most 20,000 characters including the subject, preview text and product ids, which are added to it; a longer brief is refused with 400 and never cut.
     */
    #[JsonProperty('prompt')]
    public string $prompt;

    /**
     * @var ?value-of<CreateTicketType> $type What to produce. `email` is a whole campaign email; `section` is one reusable block for the brand library and needs sectionCategory.
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @var ?string $title Short label for the ticket, as it appears on the queue and in notifications. Omit and one is taken from the opening line of the prompt.
     */
    #[JsonProperty('title')]
    public ?string $title;

    /**
     * @var ?string $subject Subject line you want on the finished email. Carried into the brief as an instruction rather than written onto the design up front, because nothing exists to write it onto until the work is built.
     */
    #[JsonProperty('subject')]
    public ?string $subject;

    /**
     * @var ?string $previewText Inbox preview text you want on the finished email. Same handling as subject.
     */
    #[JsonProperty('previewText')]
    public ?string $previewText;

    /**
     * @var ?array<string> $attachedProductIds Product variant ids to feature. These are the variant ids from the products endpoints, not product ids -- a variant is what carries the price and the image. Ids that do not belong to this brand are rejected rather than dropped.
     */
    #[JsonProperty('attachedProductIds'), ArrayType(['string'])]
    public ?array $attachedProductIds;

    /**
     * @var ?value-of<CreateTicketSectionCategory> $sectionCategory Which section a `section` ticket produces. Required there, ignored on every other type.
     */
    #[JsonProperty('sectionCategory')]
    public ?string $sectionCategory;

    /**
     * @var ?DateTime $dueAt When you need it by, as an ISO 8601 timestamp. Omit and a date is derived from the engagement's working calendar. This is a request, not a guarantee: it sets the internal commitment the queue is ordered by.
     */
    #[JsonProperty('dueAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $dueAt;

    /**
     * @var ?TicketAbTestRequest $abTest Run this send as an A/B test. Refused on a brand whose email platform cannot send an A/B campaign, and on a brand whose managed work is free rather than contracted; both come back as 400 with the reason. Only an email ticket can be a test.
     */
    #[JsonProperty('abTest')]
    public ?TicketAbTestRequest $abTest;

    /**
     * @var ?string $externalId Your own id for this commission, unique per brand. Send it and a retry is safe: a commission with an externalId this brand already has returns that ticket instead of opening another, whatever its state, and the rest of the body is ignored. Look a ticket up by it with GET /tickets?externalId=.
     */
    #[JsonProperty('externalId')]
    public ?string $externalId;

    /**
     * @param array{
     *   prompt: string,
     *   type?: ?value-of<CreateTicketType>,
     *   title?: ?string,
     *   subject?: ?string,
     *   previewText?: ?string,
     *   attachedProductIds?: ?array<string>,
     *   sectionCategory?: ?value-of<CreateTicketSectionCategory>,
     *   dueAt?: ?DateTime,
     *   abTest?: ?TicketAbTestRequest,
     *   externalId?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->prompt = $values['prompt'];
        $this->type = $values['type'] ?? null;
        $this->title = $values['title'] ?? null;
        $this->subject = $values['subject'] ?? null;
        $this->previewText = $values['previewText'] ?? null;
        $this->attachedProductIds = $values['attachedProductIds'] ?? null;
        $this->sectionCategory = $values['sectionCategory'] ?? null;
        $this->dueAt = $values['dueAt'] ?? null;
        $this->abTest = $values['abTest'] ?? null;
        $this->externalId = $values['externalId'] ?? null;
    }
}
