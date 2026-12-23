<?php

namespace Nexmail\Tickets;

use Psr\Http\Client\ClientInterface;
use Nexmail\Core\Client\RawClient;
use Nexmail\Tickets\Requests\ListTicketsRequest;
use Nexmail\Core\Pagination\Pager;
use Nexmail\Types\Ticket;
use Nexmail\Core\Pagination\OffsetPager;
use Nexmail\Types\TicketList;
use Nexmail\Tickets\Requests\CreateTicket;
use Nexmail\Types\TicketCreatedResponse;
use Nexmail\Exceptions\NexmailException;
use Nexmail\Exceptions\NexmailApiException;
use Nexmail\Core\Json\JsonApiRequest;
use Nexmail\Environments;
use Nexmail\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use Nexmail\Types\TicketResponse;
use Nexmail\Tickets\Requests\TicketUpdate;
use Nexmail\Tickets\Requests\TicketRevision;
use Nexmail\Tickets\Requests\TicketDirection;
use Nexmail\Tickets\Requests\TicketCancel;

class TicketsClient
{
    /**
     * @var array{
     *   baseUrl?: string,
     *   client?: ClientInterface,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     * } $options @phpstan-ignore-next-line Property is used in endpoint methods via HttpEndpointGenerator
     */
    private array $options;

    /**
     * @var RawClient $client
     */
    private RawClient $client;

    /**
     * @param RawClient $client
     * @param ?array{
     *   baseUrl?: string,
     *   client?: ClientInterface,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     * } $options
     */
    public function __construct(
        RawClient $client,
        ?array $options = null,
    ) {
        $this->client = $client;
        $this->options = $options ?? [];
    }

    /**
     * Every ticket for this brand, newest first, whatever its state. Ordered by creation so an offset walk is stable while work moves underneath it.
     *
     * **Required scope:** `templates:read`
     *
     * Example:
     * ```php
     * $client->tickets->list(
     *     'clientId',
     *     new ListTicketsRequest([]),
     * );
     * ```
     *
     * @param string $clientId
     * @param ListTicketsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return Pager<Ticket>
     */
    public function list(string $clientId, ListTicketsRequest $request = new ListTicketsRequest(), ?array $options = null): Pager
    {
        return new OffsetPager(
            request: $request,
            getNextPage: fn (ListTicketsRequest $request) => $this->_list($clientId, $request, $options),
            /* @phpstan-ignore-next-line */
            getOffset: fn (ListTicketsRequest $request) => $request?->offset ?? 0,
            setOffset: function (ListTicketsRequest $request, int $offset) {
                $request->offset = $offset;
            },
            /* @phpstan-ignore-next-line */
            getStep: fn (ListTicketsRequest $request) => $request?->limit ?? 0,
            /* @phpstan-ignore-next-line */
            getItems: fn (?TicketList $response) => $response?->data ?? [],
            /* @phpstan-ignore-next-line */
            hasNextPage: fn (?TicketList $response) => $response?->hasMore,
        );
    }

    /**
     * Opens a production ticket from a brief and returns its id immediately. Production starts straight away; a NexMail lead reviews the result and publishes it to you, and the ticket.* webhooks announce each move. Email and section tickets can be commissioned here. Name, subject and preview text are optional: supply them to control them, omit them and they are written for you. Send abTest to have the email go out as an A/B test, which needs an email platform that can run one and a contracted engagement. Commissioned work is covered by the brand Base or White Glove plan rather than by the monthly email allowance, and a brand may have ten open tickets (queued, in production or in review) at once.
     *
     * **Required scope:** `templates:write`
     * **Rate limit:** This endpoint is expensive to serve and is metered more tightly than ordinary reads and writes. The budget is shared across every key in your organization. Read the `X-RateLimit-*` response headers for your current allowance.
     *
     * Example:
     * ```php
     * $client->tickets->create(
     *     'clientId',
     *     new CreateTicket([
     *         'prompt' => 'prompt',
     *     ]),
     * );
     * ```
     *
     * @param string $clientId
     * @param CreateTicket $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?TicketCreatedResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function create(string $clientId, CreateTicket $request, ?array $options = null): ?TicketCreatedResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $options['maxRetries'] = 0;
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/tickets",
                    method: HttpMethod::POST,
                    body: $request,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return TicketCreatedResponse::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new NexmailException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new NexmailException(message: $e->getMessage(), previous: $e);
        }
        throw new NexmailApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * The state of one commission. `templateId` is null until a lead publishes the design, and a non-null value is the signal that GET /templates/{templateId} will answer for it. On an A/B test, `abTest` describes what is being tested and `variants` lists the versions you can fetch, under the same rule.
     *
     * **Required scope:** `templates:read`
     *
     * Example:
     * ```php
     * $client->tickets->get(
     *     'clientId',
     *     'ticketId',
     * );
     * ```
     *
     * @param string $clientId
     * @param string $ticketId
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?TicketResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function get(string $clientId, string $ticketId, ?array $options = null): ?TicketResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/tickets/" . \Nexmail\Path::segment($ticketId),
                    method: HttpMethod::GET,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return TicketResponse::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new NexmailException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new NexmailException(message: $e->getMessage(), previous: $e);
        }
        throw new NexmailApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Moves the send date (and optionally the time) of an email that carries one. The same rules as the nexmail calendar apply: a date in the past is refused, and a date inside the production lead time is accepted. For a ticket already `scheduled` in your sending platform, `moveAtPlatform` says whether the campaign there moves too; without it the request answers 409 so you can ask. Moving the campaign is supported for Klaviyo; other platforms answer 409 and the time is changed there by hand. A ticket that has been sent, delivered or cancelled cannot be moved.
     *
     * **Required scope:** `templates:write`
     *
     * Example:
     * ```php
     * $client->tickets->update(
     *     'clientId',
     *     'ticketId',
     *     new TicketUpdate([
     *         'sendDate' => '2026-11-24',
     *     ]),
     * );
     * ```
     *
     * @param string $clientId
     * @param string $ticketId
     * @param TicketUpdate $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?TicketResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function update(string $clientId, string $ticketId, TicketUpdate $request, ?array $options = null): ?TicketResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/tickets/" . \Nexmail\Path::segment($ticketId),
                    method: HttpMethod::PATCH,
                    body: $request,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return TicketResponse::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new NexmailException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new NexmailException(message: $e->getMessage(), previous: $e);
        }
        throw new NexmailApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Opens a revision round: the design goes back into production and comes back to you changed. Only valid while the ticket is `in_review` -- a ticket in any other state answers 409, because there is nothing you have been shown to revise. Rounds are unlimited. To influence work that is still being built, use direction instead.
     *
     * **Required scope:** `templates:write`
     * **Rate limit:** This endpoint is expensive to serve and is metered more tightly than ordinary reads and writes. The budget is shared across every key in your organization. Read the `X-RateLimit-*` response headers for your current allowance.
     *
     * Example:
     * ```php
     * $client->tickets->requestRevision(
     *     'clientId',
     *     'ticketId',
     *     new TicketRevision([
     *         'prompt' => 'prompt',
     *     ]),
     * );
     * ```
     *
     * @param string $clientId
     * @param string $ticketId
     * @param TicketRevision $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?TicketResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function requestRevision(string $clientId, string $ticketId, TicketRevision $request, ?array $options = null): ?TicketResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $options['maxRetries'] = 0;
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/tickets/" . \Nexmail\Path::segment($ticketId) . "/revisions",
                    method: HttpMethod::POST,
                    body: $request,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return TicketResponse::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new NexmailException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new NexmailException(message: $e->getMessage(), previous: $e);
        }
        throw new NexmailApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Pushes a note into the live production session and restarts it against the note. This is not a revision round: nothing counts against your allowance, no round opens, and it applies to work still being built rather than to a design you have been shown. Use it to correct or add to the brief while the ticket is `queued` or `in_production`; any other status answers 409, and once the design reaches you, revisions is the endpoint that applies.
     *
     * **Required scope:** `templates:write`
     *
     * Example:
     * ```php
     * $client->tickets->steer(
     *     'clientId',
     *     'ticketId',
     *     new TicketDirection([
     *         'note' => 'note',
     *     ]),
     * );
     * ```
     *
     * @param string $clientId
     * @param string $ticketId
     * @param TicketDirection $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?TicketResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function steer(string $clientId, string $ticketId, TicketDirection $request, ?array $options = null): ?TicketResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $options['maxRetries'] = 0;
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/tickets/" . \Nexmail\Path::segment($ticketId) . "/direction",
                    method: HttpMethod::POST,
                    body: $request,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return TicketResponse::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new NexmailException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new NexmailException(message: $e->getMessage(), previous: $e);
        }
        throw new NexmailApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Says yes to the design you have been shown: open comment threads are closed, the approval is recorded, and the design is released. Where the ticket carries a send date and the brand has auto-scheduling on, releasing it pushes the campaign to your ESP and the ticket becomes `scheduled`. An email commissioned through this API carries no send date, so there is nothing to schedule: approval hands the design over and the ticket becomes `delivered`, which also frees its place under the open-ticket limit. Scheduling it is a separate act on your side. Only valid while the ticket is `in_review`; anything else answers 409.
     *
     * **Required scope:** `templates:write`
     *
     * Example:
     * ```php
     * $client->tickets->approve(
     *     'clientId',
     *     'ticketId',
     * );
     * ```
     *
     * @param string $clientId
     * @param string $ticketId
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?TicketResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function approve(string $clientId, string $ticketId, ?array $options = null): ?TicketResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $options['maxRetries'] = 0;
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/tickets/" . \Nexmail\Path::segment($ticketId) . "/approve",
                    method: HttpMethod::POST,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return TicketResponse::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new NexmailException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new NexmailException(message: $e->getMessage(), previous: $e);
        }
        throw new NexmailApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Cancels a ticket at any point before it is scheduled, sent or delivered, frees its open-ticket slot, and removes it from the calendar. By default the design is also archived out of My Emails when it has never been exported or used elsewhere; pass `archiveTemplate: false` to keep it, or `true` to answer 400 rather than keep it. Cancelling an already cancelled ticket is a no-op. Sent or delivered work answers 400. A `scheduled` ticket answers 400 while its campaign is still scheduled in your sending platform; we never unschedule it there for you. Once you stop the campaign there, the ticket returns to `in_review` on its own and can be cancelled. A design that went to your platform counts as exported, so cancelling keeps it rather than archiving it.
     *
     * **Required scope:** `templates:write`
     *
     * Example:
     * ```php
     * $client->tickets->cancel(
     *     'clientId',
     *     'ticketId',
     *     new TicketCancel([]),
     * );
     * ```
     *
     * @param string $clientId
     * @param string $ticketId
     * @param TicketCancel $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?TicketResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function cancel(string $clientId, string $ticketId, TicketCancel $request = new TicketCancel(), ?array $options = null): ?TicketResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $options['maxRetries'] = 0;
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/tickets/" . \Nexmail\Path::segment($ticketId) . "/cancel",
                    method: HttpMethod::POST,
                    body: $request,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return TicketResponse::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new NexmailException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new NexmailException(message: $e->getMessage(), previous: $e);
        }
        throw new NexmailApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Every ticket for this brand, newest first, whatever its state. Ordered by creation so an offset walk is stable while work moves underneath it.
     *
     * **Required scope:** `templates:read`
     *
     * @param string $clientId
     * @param ListTicketsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?TicketList
     * @throws NexmailException
     * @throws NexmailApiException
     */
    private function _list(string $clientId, ListTicketsRequest $request = new ListTicketsRequest(), ?array $options = null): ?TicketList
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->limit != null) {
            $query['limit'] = $request->limit;
        }
        if ($request->offset != null) {
            $query['offset'] = $request->offset;
        }
        if ($request->externalId != null) {
            $query['externalId'] = $request->externalId;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/tickets",
                    method: HttpMethod::GET,
                    query: $query,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return TicketList::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new NexmailException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new NexmailException(message: $e->getMessage(), previous: $e);
        }
        throw new NexmailApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }
}
