<?php

namespace Nexmail\Lists;

use Psr\Http\Client\ClientInterface;
use Nexmail\Core\Client\RawClient;
use Nexmail\Types\ListsResponse;
use Nexmail\Exceptions\NexmailException;
use Nexmail\Exceptions\NexmailApiException;
use Nexmail\Core\Json\JsonApiRequest;
use Nexmail\Environments;
use Nexmail\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use Nexmail\Lists\Requests\CreateList;
use Nexmail\Types\CreateListResponse;
use Nexmail\Lists\Requests\Subscribe;
use Nexmail\Types\SubscribeResponse;
use Nexmail\Lists\Requests\BulkSubscribe;
use Nexmail\Types\BulkSubscribeResponse;
use Nexmail\Lists\Requests\MembersListsRequest;
use Nexmail\Core\Pagination\Pager;
use Nexmail\Types\ListMember;
use Nexmail\Core\Pagination\CursorPager;
use Nexmail\Types\ListMembersResponse;
use Nexmail\Lists\Requests\Unsubscribe;
use Nexmail\Types\UnsubscribeResponse;

class ListsClient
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
     * Lists the brand sends to through nexmail, by name, with their subscribed member counts. Requires the brand to send through nexmail: 403 NATIVE_SENDING_DISABLED when the organization does not, 404 when the brand has no sending domain set up.
     *
     * **Required scope:** `lists:read`
     *
     * Example:
     * ```php
     * $client->lists->list(
     *     'clientId',
     * );
     * ```
     *
     * @param string $clientId
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ListsResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function list(string $clientId, ?array $options = null): ?ListsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/lists",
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
                return ListsResponse::fromJson($json);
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
     * Creates a list by name, optionally with double opt-in. A new list is open to browser signup forms unless openToForms is false. Names are unique per brand, case-insensitive: a live list with the name comes back as it is, with created false and its settings unchanged (so a retry is safe). 409 when the name belongs to a list that was deleted. Requires the brand to send through nexmail: 403 NATIVE_SENDING_DISABLED when the organization does not, 404 when the brand has no sending domain set up.
     *
     * **Required scope:** `lists:write`
     *
     * Example:
     * ```php
     * $client->lists->create(
     *     'clientId',
     *     new CreateList([
     *         'name' => 'name',
     *     ]),
     * );
     * ```
     *
     * @param string $clientId
     * @param CreateList $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?CreateListResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function create(string $clientId, CreateList $request, ?array $options = null): ?CreateListResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $options['maxRetries'] = 0;
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/lists",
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
                return CreateListResponse::fromJson($json);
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
     * Creates or updates the profile like POST /profiles, then subscribes it with a consent record. Single opt-in lists subscribe the person at once. Double opt-in lists (the list's setting in nexmail) record the person as pending and send them a confirmation email; they are subscribed, and the list's flows start, only when they confirm. A repeat call within 24 hours sends no second email, and an unconfirmed signup expires after 7 days. There is no way to skip confirmation over the API: imports with existing consent go through the dashboard. A person who unsubscribed is subscribed again only through this call, which is a new consent and is recorded as one; it also lifts their unsubscribe from the brand. Suppressions for hard bounces, spam complaints and manual or imported suppressions are never lifted: the membership is recorded and suppressed comes back true (on a double opt-in list, no confirmation email is sent). already_subscribed means nothing changed and no consent record was written. Requires the brand to send through nexmail: 403 NATIVE_SENDING_DISABLED when the organization does not, 404 when the brand has no sending domain set up.
     *
     * **Required scope:** `lists:write`
     *
     * Example:
     * ```php
     * $client->lists->subscribe(
     *     'clientId',
     *     'listId',
     *     new Subscribe([
     *         'email' => 'email',
     *         'consent' => new Consent([
     *             'source' => 'source',
     *         ]),
     *     ]),
     * );
     * ```
     *
     * @param string $clientId
     * @param string $listId
     * @param Subscribe $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SubscribeResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function subscribe(string $clientId, string $listId, Subscribe $request, ?array $options = null): ?SubscribeResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $options['maxRetries'] = 0;
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/lists/" . \Nexmail\Path::segment($listId) . "/subscribe",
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
                return SubscribeResponse::fromJson($json);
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
     * The single subscribe, for up to 100 people in one call, each with a result of their own in request order. The list's opt-in setting applies to everyone (pending and a confirmation email on a double opt-in list; there is no skip). Idempotent per person: someone already subscribed comes back already_subscribed with nothing written, and a pending person is not emailed again within 24 hours, so a retried call is safe. An address given twice is handled once. A person whose profile cannot be written (properties past the per-profile bounds) comes back failed, and the others are still subscribed. Each person may carry their own consent proof; the call's consent applies to the rest. Requires the brand to send through nexmail: 403 NATIVE_SENDING_DISABLED when the organization does not, 404 when the brand has no sending domain set up.
     *
     * **Required scope:** `lists:write`
     * **Rate limit:** This endpoint is expensive to serve and is metered more tightly than ordinary reads and writes. The budget is shared across every key in your organization. Read the `X-RateLimit-*` response headers for your current allowance.
     *
     * Example:
     * ```php
     * $client->lists->subscribeBulk(
     *     'clientId',
     *     'listId',
     *     new BulkSubscribe([
     *         'profiles' => [
     *             new BulkSubscribeProfile([
     *                 'email' => 'email',
     *             ]),
     *         ],
     *         'consent' => new Consent([
     *             'source' => 'source',
     *         ]),
     *     ]),
     * );
     * ```
     *
     * @param string $clientId
     * @param string $listId
     * @param BulkSubscribe $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?BulkSubscribeResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function subscribeBulk(string $clientId, string $listId, BulkSubscribe $request, ?array $options = null): ?BulkSubscribeResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $options['maxRetries'] = 0;
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/lists/" . \Nexmail\Path::segment($listId) . "/subscribe/bulk",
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
                return BulkSubscribeResponse::fromJson($json);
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
     * Members of the list with their status (subscribed, pending or unsubscribed), oldest first, a page at a time: pass the response's nextCursor as cursor for the next page. Members who join during paging appear on a later page. Requires the brand to send through nexmail: 403 NATIVE_SENDING_DISABLED when the organization does not, 404 when the brand has no sending domain set up.
     *
     * **Required scope:** `lists:read`
     *
     * Example:
     * ```php
     * $client->lists->members(
     *     'clientId',
     *     'listId',
     *     new MembersListsRequest([]),
     * );
     * ```
     *
     * @param string $clientId
     * @param string $listId
     * @param MembersListsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return Pager<ListMember>
     */
    public function members(string $clientId, string $listId, MembersListsRequest $request = new MembersListsRequest(), ?array $options = null): Pager
    {
        return new CursorPager(
            request: $request,
            getNextPage: fn (MembersListsRequest $request) => $this->_members($clientId, $listId, $request, $options),
            setCursor: function (MembersListsRequest $request, ?string $cursor) {
                $request->cursor = $cursor;
            },
            /* @phpstan-ignore-next-line */
            getNextCursor: fn (?ListMembersResponse $response) => $response?->data?->nextCursor ?? null,
            /* @phpstan-ignore-next-line */
            getItems: fn (?ListMembersResponse $response) => $response?->data?->members ?? [],
        );
    }

    /**
     * Removes every profile of the brand with this email (case-insensitive) from the list, with a consent record per change. Other lists and the brand-wide email consent are unchanged. not_subscribed means nothing changed. Requires the brand to send through nexmail: 403 NATIVE_SENDING_DISABLED when the organization does not, 404 when the brand has no sending domain set up.
     *
     * **Required scope:** `lists:write`
     *
     * Example:
     * ```php
     * $client->lists->unsubscribe(
     *     'clientId',
     *     'listId',
     *     new Unsubscribe([
     *         'email' => 'email',
     *     ]),
     * );
     * ```
     *
     * @param string $clientId
     * @param string $listId
     * @param Unsubscribe $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?UnsubscribeResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function unsubscribe(string $clientId, string $listId, Unsubscribe $request, ?array $options = null): ?UnsubscribeResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $options['maxRetries'] = 0;
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/lists/" . \Nexmail\Path::segment($listId) . "/unsubscribe",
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
                return UnsubscribeResponse::fromJson($json);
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
     * Members of the list with their status (subscribed, pending or unsubscribed), oldest first, a page at a time: pass the response's nextCursor as cursor for the next page. Members who join during paging appear on a later page. Requires the brand to send through nexmail: 403 NATIVE_SENDING_DISABLED when the organization does not, 404 when the brand has no sending domain set up.
     *
     * **Required scope:** `lists:read`
     *
     * @param string $clientId
     * @param string $listId
     * @param MembersListsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ListMembersResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    private function _members(string $clientId, string $listId, MembersListsRequest $request = new MembersListsRequest(), ?array $options = null): ?ListMembersResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->status != null) {
            $query['status'] = $request->status;
        }
        if ($request->cursor != null) {
            $query['cursor'] = $request->cursor;
        }
        if ($request->limit != null) {
            $query['limit'] = $request->limit;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/lists/" . \Nexmail\Path::segment($listId) . "/members",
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
                return ListMembersResponse::fromJson($json);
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
