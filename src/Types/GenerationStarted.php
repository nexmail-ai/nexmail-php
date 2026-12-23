<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class GenerationStarted extends JsonSerializableType
{
    /**
     * @var ?string $templateId The design document, when there is one. Always null on generation: a commission has no document until production attaches one, and that document is ours until a lead publishes it, so reporting an id here would hand you one that GET /templates/{templateId} answers 404 for. The edit route echoes back the template you named, which by definition has been published to you. Either way the ticket is what reports a templateId as soon as one is yours: GET /v1/public/brands/{clientId}/tickets/{ticketId}.
     */
    #[JsonProperty('templateId')]
    public ?string $templateId;

    /**
     * @var ?string $generationId Correlation id, now equal to ticketId. Kept so an integration that stored it and matched incoming webhooks against it keeps working: the ticket.* events carry this same value as their ticketId. There is no generation left to correlate, so read ticketId on anything new -- this field only ever repeats it.
     */
    #[JsonProperty('generationId')]
    public ?string $generationId;

    /**
     * @var ?string $ticketId The commission this request opened. Poll GET /v1/public/brands/{clientId}/tickets/{ticketId} with it, or match it against the ticket.* webhooks.
     */
    #[JsonProperty('ticketId')]
    public ?string $ticketId;

    /**
     * @var ?value-of<GenerationStartedStatus> $status The ticket state as of this response. See the tickets resource for what each one means.
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @param array{
     *   templateId?: ?string,
     *   generationId?: ?string,
     *   ticketId?: ?string,
     *   status?: ?value-of<GenerationStartedStatus>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->templateId = $values['templateId'] ?? null;
        $this->generationId = $values['generationId'] ?? null;
        $this->ticketId = $values['ticketId'] ?? null;
        $this->status = $values['status'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
