<?php

namespace Nexmail\Media;

use Psr\Http\Client\ClientInterface;
use Nexmail\Core\Client\RawClient;
use Nexmail\Media\Requests\ListMediaRequest;
use Nexmail\Core\Pagination\Pager;
use Nexmail\Types\MediaAsset;
use Nexmail\Core\Pagination\OffsetPager;
use Nexmail\Types\MediaList;
use Nexmail\Media\Requests\ImportMedia;
use Nexmail\Types\MediaResponse;
use Nexmail\Exceptions\NexmailException;
use Nexmail\Exceptions\NexmailApiException;
use Nexmail\Core\Json\JsonApiRequest;
use Nexmail\Environments;
use Nexmail\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;

class MediaClient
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
     * **Required scope:** `media:read`
     *
     * Example:
     * ```php
     * $client->media->list(
     *     'clientId',
     *     new ListMediaRequest([]),
     * );
     * ```
     *
     * @param string $clientId
     * @param ListMediaRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return Pager<MediaAsset>
     */
    public function list(string $clientId, ListMediaRequest $request = new ListMediaRequest(), ?array $options = null): Pager
    {
        return new OffsetPager(
            request: $request,
            getNextPage: fn (ListMediaRequest $request) => $this->_list($clientId, $request, $options),
            /* @phpstan-ignore-next-line */
            getOffset: fn (ListMediaRequest $request) => $request?->offset ?? 0,
            setOffset: function (ListMediaRequest $request, int $offset) {
                $request->offset = $offset;
            },
            /* @phpstan-ignore-next-line */
            getStep: fn (ListMediaRequest $request) => $request?->limit ?? 0,
            /* @phpstan-ignore-next-line */
            getItems: fn (?MediaList $response) => $response?->data ?? [],
            /* @phpstan-ignore-next-line */
            hasNextPage: fn (?MediaList $response) => $response?->hasMore,
        );
    }

    /**
     * Fetches the image server-side and stores it in the brand media library. The URL must be publicly reachable.
     *
     * **Required scope:** `media:write`
     *
     * Example:
     * ```php
     * $client->media->import(
     *     'clientId',
     *     new ImportMedia([
     *         'url' => 'https://cdn.example.com/hero.jpg',
     *     ]),
     * );
     * ```
     *
     * @param string $clientId
     * @param ImportMedia $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?MediaResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function import(string $clientId, ImportMedia $request, ?array $options = null): ?MediaResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $options['maxRetries'] = 0;
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/media",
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
                return MediaResponse::fromJson($json);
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
     * **Required scope:** `media:read`
     *
     * @param string $clientId
     * @param ListMediaRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?MediaList
     * @throws NexmailException
     * @throws NexmailApiException
     */
    private function _list(string $clientId, ListMediaRequest $request = new ListMediaRequest(), ?array $options = null): ?MediaList
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->category != null) {
            $query['category'] = $request->category;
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
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/media",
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
                return MediaList::fromJson($json);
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
