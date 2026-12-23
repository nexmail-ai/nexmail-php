<?php

namespace Nexmail\Webhooks;

use Psr\Http\Client\ClientInterface;
use Nexmail\Core\Client\RawClient;
use Nexmail\Types\WebhookEndpointList;
use Nexmail\Exceptions\NexmailException;
use Nexmail\Exceptions\NexmailApiException;
use Nexmail\Core\Json\JsonApiRequest;
use Nexmail\Environments;
use Nexmail\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use Nexmail\Webhooks\Requests\CreateWebhook;
use Nexmail\Types\WebhookEndpointWithSecretResponse;
use Nexmail\Types\WebhookEndpointResponse;
use Nexmail\Types\DeletedWebhookResponse;
use Nexmail\Webhooks\Requests\UpdateWebhook;
use Nexmail\Webhooks\Requests\ListDeliveriesWebhooksRequest;
use Nexmail\Core\Pagination\Pager;
use Nexmail\Types\WebhookDelivery;
use Nexmail\Core\Pagination\OffsetPager;
use Nexmail\Types\WebhookDeliveryList;
use Nexmail\Webhooks\Requests\SendTestDelivery;
use Nexmail\Types\SendTestDeliveryResponse;

class WebhooksClient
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
     * Signing secrets are never included; rotate one to obtain its value again.
     *
     * **Required scope:** `webhooks:read`
     *
     * Example:
     * ```php
     * $client->webhooks->list();
     * ```
     *
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?WebhookEndpointList
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function list(?array $options = null): ?WebhookEndpointList
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/webhooks",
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
                return WebhookEndpointList::fromJson($json);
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
     * Returns the signing secret once. Store it: it is not retrievable afterwards, only replaceable via secret rotation.
     *
     * **Required scope:** `webhooks:write`
     *
     * Example:
     * ```php
     * $client->webhooks->create(
     *     new CreateWebhook([
     *         'url' => 'https://example.com/hooks/nexmail',
     *         'enabledEvents' => [
     *             CreateWebhookEnabledEventsItem::EmailGenerated->value,
     *             CreateWebhookEnabledEventsItem::BrandExtractionCompleted->value,
     *         ],
     *     ]),
     * );
     * ```
     *
     * @param CreateWebhook $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?WebhookEndpointWithSecretResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function create(CreateWebhook $request, ?array $options = null): ?WebhookEndpointWithSecretResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $options['maxRetries'] = 0;
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/webhooks",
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
                return WebhookEndpointWithSecretResponse::fromJson($json);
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
     * **Required scope:** `webhooks:read`
     *
     * Example:
     * ```php
     * $client->webhooks->get(
     *     'webhookId',
     * );
     * ```
     *
     * @param string $webhookId
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?WebhookEndpointResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function get(string $webhookId, ?array $options = null): ?WebhookEndpointResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/webhooks/" . \Nexmail\Path::segment($webhookId),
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
                return WebhookEndpointResponse::fromJson($json);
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
     * Deletes its delivery history too. Deliveries still in retry are abandoned.
     *
     * **Required scope:** `webhooks:write`
     *
     * Example:
     * ```php
     * $client->webhooks->delete(
     *     'webhookId',
     * );
     * ```
     *
     * @param string $webhookId
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?DeletedWebhookResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function delete(string $webhookId, ?array $options = null): ?DeletedWebhookResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/webhooks/" . \Nexmail\Path::segment($webhookId),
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
                return DeletedWebhookResponse::fromJson($json);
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
     * Only the fields you send are changed. Setting status back to active also clears the failure counter, so a re-enabled endpoint gets a full retry budget.
     *
     * **Required scope:** `webhooks:write`
     *
     * Example:
     * ```php
     * $client->webhooks->update(
     *     'webhookId',
     *     new UpdateWebhook([]),
     * );
     * ```
     *
     * @param string $webhookId
     * @param UpdateWebhook $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?WebhookEndpointResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function update(string $webhookId, UpdateWebhook $request = new UpdateWebhook(), ?array $options = null): ?WebhookEndpointResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/webhooks/" . \Nexmail\Path::segment($webhookId),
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
                return WebhookEndpointResponse::fromJson($json);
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
     * Issues a new secret and returns it once. The previous secret stops verifying immediately, so deploy the new one before rotating if you cannot tolerate rejected deliveries.
     *
     * **Required scope:** `webhooks:write`
     *
     * Example:
     * ```php
     * $client->webhooks->rotateSecret(
     *     'webhookId',
     * );
     * ```
     *
     * @param string $webhookId
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?WebhookEndpointWithSecretResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function rotateSecret(string $webhookId, ?array $options = null): ?WebhookEndpointWithSecretResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $options['maxRetries'] = 0;
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/webhooks/" . \Nexmail\Path::segment($webhookId) . "/secret",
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
                return WebhookEndpointWithSecretResponse::fromJson($json);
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
     * Newest first. Use this to diagnose why an endpoint stopped receiving events: it records the response status, the error and the retry schedule for each attempt.
     *
     * **Required scope:** `webhooks:read`
     *
     * Example:
     * ```php
     * $client->webhooks->listDeliveries(
     *     'webhookId',
     *     new ListDeliveriesWebhooksRequest([]),
     * );
     * ```
     *
     * @param string $webhookId
     * @param ListDeliveriesWebhooksRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return Pager<WebhookDelivery>
     */
    public function listDeliveries(string $webhookId, ListDeliveriesWebhooksRequest $request = new ListDeliveriesWebhooksRequest(), ?array $options = null): Pager
    {
        return new OffsetPager(
            request: $request,
            getNextPage: fn (ListDeliveriesWebhooksRequest $request) => $this->_listDeliveries($webhookId, $request, $options),
            /* @phpstan-ignore-next-line */
            getOffset: fn (ListDeliveriesWebhooksRequest $request) => $request?->offset ?? 0,
            setOffset: function (ListDeliveriesWebhooksRequest $request, int $offset) {
                $request->offset = $offset;
            },
            /* @phpstan-ignore-next-line */
            getStep: fn (ListDeliveriesWebhooksRequest $request) => $request?->limit ?? 0,
            /* @phpstan-ignore-next-line */
            getItems: fn (?WebhookDeliveryList $response) => $response?->data ?? [],
            /* @phpstan-ignore-next-line */
            hasNextPage: fn (?WebhookDeliveryList $response) => $response?->hasMore,
        );
    }

    /**
     * Queues one delivery to this endpoint immediately, regardless of what it is subscribed to, so you can verify signature checking before wiring up real events. Payload data is synthetic.
     *
     * **Required scope:** `webhooks:write`
     *
     * Example:
     * ```php
     * $client->webhooks->sendTestDelivery(
     *     'webhookId',
     *     new SendTestDelivery([]),
     * );
     * ```
     *
     * @param string $webhookId
     * @param SendTestDelivery $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SendTestDeliveryResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function sendTestDelivery(string $webhookId, SendTestDelivery $request = new SendTestDelivery(), ?array $options = null): ?SendTestDeliveryResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $options['maxRetries'] = 0;
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/webhooks/" . \Nexmail\Path::segment($webhookId) . "/deliveries",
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
                return SendTestDeliveryResponse::fromJson($json);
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
     * Newest first. Use this to diagnose why an endpoint stopped receiving events: it records the response status, the error and the retry schedule for each attempt.
     *
     * **Required scope:** `webhooks:read`
     *
     * @param string $webhookId
     * @param ListDeliveriesWebhooksRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?WebhookDeliveryList
     * @throws NexmailException
     * @throws NexmailApiException
     */
    private function _listDeliveries(string $webhookId, ListDeliveriesWebhooksRequest $request = new ListDeliveriesWebhooksRequest(), ?array $options = null): ?WebhookDeliveryList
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
                    path: "api/v1/public/webhooks/" . \Nexmail\Path::segment($webhookId) . "/deliveries",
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
                return WebhookDeliveryList::fromJson($json);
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
