<?php

namespace Nexmail\Events;

use Psr\Http\Client\ClientInterface;
use Nexmail\Core\Client\RawClient;
use Nexmail\Events\Requests\Event;
use Nexmail\Types\EventResponse;
use Nexmail\Exceptions\NexmailException;
use Nexmail\Exceptions\NexmailApiException;
use Nexmail\Core\Json\JsonApiRequest;
use Nexmail\Environments;
use Nexmail\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;

class EventsClient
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
     * Creates or updates the profile like POST /profiles (userId, email or externalId required), stores the event, and starts every live flow triggered by this metric for that profile if it consents to email marketing. Send a uniqueId to make retries safe: the same uniqueId is stored once and starts flows once. Refused with 422: a metric name nexmail writes itself (email engagement, bounces, subscribes, unsubscribes), or a new name once the brand already sends 200 distinct names. 'Placed Order' and the other commerce metrics are read as orders, product views, carts and checkouts by analytics. Requires the brand to send email or push through nexmail: 403 NATIVE_SENDING_DISABLED when it does neither, 404 when it sends email and has no sending domain set up.
     *
     * **Required scope:** `events:write`
     *
     * Example:
     * ```php
     * $client->events->create(
     *     'clientId',
     *     new Event([
     *         'metric' => 'metric',
     *         'profile' => new EventProfile([]),
     *     ]),
     * );
     * ```
     *
     * @param string $clientId
     * @param Event $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?EventResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function create(string $clientId, Event $request, ?array $options = null): ?EventResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $options['maxRetries'] = 0;
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/events",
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
                return EventResponse::fromJson($json);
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
