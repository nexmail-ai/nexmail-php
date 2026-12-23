<?php

namespace Nexmail\Knowledge;

use Psr\Http\Client\ClientInterface;
use Nexmail\Core\Client\RawClient;
use Nexmail\Knowledge\Requests\ListKnowledgeRequest;
use Nexmail\Core\Pagination\Pager;
use Nexmail\Types\KnowledgeEntry;
use Nexmail\Core\Pagination\OffsetPager;
use Nexmail\Types\KnowledgeEntryList;
use Nexmail\Knowledge\Requests\KnowledgeEntryCreate;
use Nexmail\Types\KnowledgeEntryResponse;
use Nexmail\Exceptions\NexmailException;
use Nexmail\Exceptions\NexmailApiException;
use Nexmail\Core\Json\JsonApiRequest;
use Nexmail\Environments;
use Nexmail\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use Nexmail\Types\DeletedKnowledgeEntryResponse;
use Nexmail\Knowledge\Requests\KnowledgeEntryUpdate;

class KnowledgeClient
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
     * **Required scope:** `brands:read`
     *
     * Example:
     * ```php
     * $client->knowledge->list(
     *     'clientId',
     *     new ListKnowledgeRequest([]),
     * );
     * ```
     *
     * @param string $clientId
     * @param ListKnowledgeRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return Pager<KnowledgeEntry>
     */
    public function list(string $clientId, ListKnowledgeRequest $request = new ListKnowledgeRequest(), ?array $options = null): Pager
    {
        return new OffsetPager(
            request: $request,
            getNextPage: fn (ListKnowledgeRequest $request) => $this->_list($clientId, $request, $options),
            /* @phpstan-ignore-next-line */
            getOffset: fn (ListKnowledgeRequest $request) => $request?->offset ?? 0,
            setOffset: function (ListKnowledgeRequest $request, int $offset) {
                $request->offset = $offset;
            },
            /* @phpstan-ignore-next-line */
            getStep: fn (ListKnowledgeRequest $request) => $request?->limit ?? 0,
            /* @phpstan-ignore-next-line */
            getItems: fn (?KnowledgeEntryList $response) => $response?->data ?? [],
            /* @phpstan-ignore-next-line */
            hasNextPage: fn (?KnowledgeEntryList $response) => $response?->hasMore,
        );
    }

    /**
     * The entry is active immediately and used on the next design, like one added in the app.
     *
     * **Required scope:** `brands:write`
     *
     * Example:
     * ```php
     * $client->knowledge->create(
     *     'clientId',
     *     new KnowledgeEntryCreate([
     *         'type' => KnowledgeEntryCreateType::Fact->value,
     *         'statement' => 'statement',
     *     ]),
     * );
     * ```
     *
     * @param string $clientId
     * @param KnowledgeEntryCreate $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?KnowledgeEntryResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function create(string $clientId, KnowledgeEntryCreate $request, ?array $options = null): ?KnowledgeEntryResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $options['maxRetries'] = 0;
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/knowledge",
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
                return KnowledgeEntryResponse::fromJson($json);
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
     * **Required scope:** `brands:read`
     *
     * Example:
     * ```php
     * $client->knowledge->get(
     *     'clientId',
     *     'entryId',
     * );
     * ```
     *
     * @param string $clientId
     * @param string $entryId
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?KnowledgeEntryResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function get(string $clientId, string $entryId, ?array $options = null): ?KnowledgeEntryResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/knowledge/" . \Nexmail\Path::segment($entryId),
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
                return KnowledgeEntryResponse::fromJson($json);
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
     * **Required scope:** `brands:write`
     *
     * Example:
     * ```php
     * $client->knowledge->delete(
     *     'clientId',
     *     'entryId',
     * );
     * ```
     *
     * @param string $clientId
     * @param string $entryId
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?DeletedKnowledgeEntryResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function delete(string $clientId, string $entryId, ?array $options = null): ?DeletedKnowledgeEntryResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/knowledge/" . \Nexmail\Path::segment($entryId),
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
                return DeletedKnowledgeEntryResponse::fromJson($json);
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
     * Only the fields you send are changed. tags and channels replace the existing lists.
     *
     * **Required scope:** `brands:write`
     *
     * Example:
     * ```php
     * $client->knowledge->update(
     *     'clientId',
     *     'entryId',
     *     new KnowledgeEntryUpdate([]),
     * );
     * ```
     *
     * @param string $clientId
     * @param string $entryId
     * @param KnowledgeEntryUpdate $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?KnowledgeEntryResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function update(string $clientId, string $entryId, KnowledgeEntryUpdate $request = new KnowledgeEntryUpdate(), ?array $options = null): ?KnowledgeEntryResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/knowledge/" . \Nexmail\Path::segment($entryId),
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
                return KnowledgeEntryResponse::fromJson($json);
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
     * **Required scope:** `brands:read`
     *
     * @param string $clientId
     * @param ListKnowledgeRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?KnowledgeEntryList
     * @throws NexmailException
     * @throws NexmailApiException
     */
    private function _list(string $clientId, ListKnowledgeRequest $request = new ListKnowledgeRequest(), ?array $options = null): ?KnowledgeEntryList
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->status != null) {
            $query['status'] = $request->status;
        }
        if ($request->type != null) {
            $query['type'] = $request->type;
        }
        if ($request->search != null) {
            $query['search'] = $request->search;
        }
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
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/knowledge",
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
                return KnowledgeEntryList::fromJson($json);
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
