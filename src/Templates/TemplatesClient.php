<?php

namespace Nexmail\Templates;

use Psr\Http\Client\ClientInterface;
use Nexmail\Core\Client\RawClient;
use Nexmail\Templates\Requests\ListTemplatesRequest;
use Nexmail\Core\Pagination\Pager;
use Nexmail\Types\TemplateSummary;
use Nexmail\Core\Pagination\OffsetPager;
use Nexmail\Types\TemplateList;
use Nexmail\Templates\Requests\GenerateTemplate;
use Nexmail\Types\GenerationStartedResponse;
use Nexmail\Exceptions\NexmailException;
use Nexmail\Exceptions\NexmailApiException;
use Nexmail\Core\Json\JsonApiRequest;
use Nexmail\Environments;
use Nexmail\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use Nexmail\Types\TemplateResponse;
use Nexmail\Types\DeletedTemplateResponse;
use Nexmail\Types\PreflightResponse;
use Nexmail\Templates\Requests\EditTemplate;

class TemplatesClient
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
     * **Required scope:** `templates:read`
     *
     * Example:
     * ```php
     * $client->templates->list(
     *     'clientId',
     *     new ListTemplatesRequest([]),
     * );
     * ```
     *
     * @param string $clientId
     * @param ListTemplatesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return Pager<TemplateSummary>
     */
    public function list(string $clientId, ListTemplatesRequest $request = new ListTemplatesRequest(), ?array $options = null): Pager
    {
        return new OffsetPager(
            request: $request,
            getNextPage: fn (ListTemplatesRequest $request) => $this->_list($clientId, $request, $options),
            /* @phpstan-ignore-next-line */
            getOffset: fn (ListTemplatesRequest $request) => $request?->offset ?? 0,
            setOffset: function (ListTemplatesRequest $request, int $offset) {
                $request->offset = $offset;
            },
            /* @phpstan-ignore-next-line */
            getStep: fn (ListTemplatesRequest $request) => $request?->limit ?? 0,
            /* @phpstan-ignore-next-line */
            getItems: fn (?TemplateList $response) => $response?->data ?? [],
            /* @phpstan-ignore-next-line */
            hasNextPage: fn (?TemplateList $response) => $response?->hasMore,
        );
    }

    /**
     * Opens a production ticket from your brief and returns its id immediately. An alias of POST /v1/public/brands/{clientId}/tickets, which is the same call under the name that describes it: production starts straight away, a NexMail lead reviews the result and publishes it to you, and the ticket.* webhooks announce each move. templateId in the response is always null here, because a commission has no document until one is built and published to you; the ticket reports it as soon as there is one. generationId is kept as a correlation id and now carries the ticket id, so an integration matching webhooks on it still works. Commissioned work is covered by the brand Base or White Glove plan rather than by the monthly email allowance, and a brand may have ten open tickets (queued, in production or in review) at once.
     *
     * **Required scope:** `templates:write`
     * **Rate limit:** This endpoint is expensive to serve and is metered more tightly than ordinary reads and writes. The budget is shared across every key in your organization. Read the `X-RateLimit-*` response headers for your current allowance.
     *
     * Example:
     * ```php
     * $client->templates->generate(
     *     'clientId',
     *     new GenerateTemplate([
     *         'prompt' => 'prompt',
     *     ]),
     * );
     * ```
     *
     * @param string $clientId
     * @param GenerateTemplate $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GenerationStartedResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function generate(string $clientId, GenerateTemplate $request, ?array $options = null): ?GenerationStartedResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $options['maxRetries'] = 0;
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/templates",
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
                return GenerationStartedResponse::fromJson($json);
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
     * Includes the compiled HTML when the template has been compiled.
     *
     * **Required scope:** `templates:read`
     *
     * Example:
     * ```php
     * $client->templates->get(
     *     'clientId',
     *     'templateId',
     * );
     * ```
     *
     * @param string $clientId
     * @param string $templateId
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?TemplateResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function get(string $clientId, string $templateId, ?array $options = null): ?TemplateResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/templates/" . \Nexmail\Path::segment($templateId),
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
                return TemplateResponse::fromJson($json);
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
     * Removes the design from My Emails and from this API. It is archived rather than erased, the same as deleting it in the app. A design whose ticket is still open or scheduled answers 409: cancel the ticket instead, which archives the design with it when it was never exported. A scheduled ticket can be cancelled once its campaign is stopped in your sending platform, which returns the ticket to review on its own; a design kept by that cancel can then be archived here.
     *
     * **Required scope:** `templates:write`
     *
     * Example:
     * ```php
     * $client->templates->delete(
     *     'clientId',
     *     'templateId',
     * );
     * ```
     *
     * @param string $clientId
     * @param string $templateId
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?DeletedTemplateResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function delete(string $clientId, string $templateId, ?array $options = null): ?DeletedTemplateResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/templates/" . \Nexmail\Path::segment($templateId),
                    method: HttpMethod::DELETE,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return DeletedTemplateResponse::fromJson($json);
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
     * Validates a template before sending: links, images, unsubscribe, merge tags, accessibility and more.
     *
     * **Required scope:** `templates:read`
     *
     * Example:
     * ```php
     * $client->templates->runPreflight(
     *     'clientId',
     *     'templateId',
     * );
     * ```
     *
     * @param string $clientId
     * @param string $templateId
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?PreflightResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function runPreflight(string $clientId, string $templateId, ?array $options = null): ?PreflightResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $options['maxRetries'] = 0;
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/templates/" . \Nexmail\Path::segment($templateId) . "/preflight",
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
                return PreflightResponse::fromJson($json);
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
     * Opens a revision round on the commission this template was produced for: the design goes back into production and comes back to you changed. An alias of POST /v1/public/brands/{clientId}/tickets/{ticketId}/revisions, resolved by looking up the ticket behind the template, so it carries that endpoint's rules -- only valid while the ticket is waiting on your review. Rounds are unlimited. A template that was not commissioned through the service has no round to open and answers 400. The prompt is the whole instruction: the other request fields are accepted and ignored, and each says so.
     *
     * **Required scope:** `templates:write`
     * **Rate limit:** This endpoint is expensive to serve and is metered more tightly than ordinary reads and writes. The budget is shared across every key in your organization. Read the `X-RateLimit-*` response headers for your current allowance.
     *
     * Example:
     * ```php
     * $client->templates->edit(
     *     'clientId',
     *     'templateId',
     *     new EditTemplate([
     *         'prompt' => 'prompt',
     *     ]),
     * );
     * ```
     *
     * @param string $clientId
     * @param string $templateId
     * @param EditTemplate $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GenerationStartedResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function edit(string $clientId, string $templateId, EditTemplate $request, ?array $options = null): ?GenerationStartedResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $options['maxRetries'] = 0;
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/templates/" . \Nexmail\Path::segment($templateId) . "/edit",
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
                return GenerationStartedResponse::fromJson($json);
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
     * **Required scope:** `templates:read`
     *
     * @param string $clientId
     * @param ListTemplatesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?TemplateList
     * @throws NexmailException
     * @throws NexmailApiException
     */
    private function _list(string $clientId, ListTemplatesRequest $request = new ListTemplatesRequest(), ?array $options = null): ?TemplateList
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->limit != null) {
            $query['limit'] = $request->limit;
        }
        if ($request->offset != null) {
            $query['offset'] = $request->offset;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/templates",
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
                return TemplateList::fromJson($json);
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
