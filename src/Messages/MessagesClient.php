<?php

namespace Nexmail\Messages;

use Psr\Http\Client\ClientInterface;
use Nexmail\Core\Client\RawClient;
use Nexmail\Messages\Requests\SendMessagesRequest;
use Nexmail\Types\AcceptedSendResponse;
use Nexmail\Exceptions\NexmailException;
use Nexmail\Exceptions\NexmailApiException;
use Nexmail\Core\Json\JsonApiRequest;
use Nexmail\Environments;
use Nexmail\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use Nexmail\Messages\Requests\SendMessageBatch;
use Nexmail\Types\AcceptedSendsResponse;
use Nexmail\Messages\Requests\EstimateMessagesRequest;
use Nexmail\Types\SendEstimateResponse;
use Nexmail\Types\MessageResponse;
use Nexmail\Types\SendTotalsResponse;

class MessagesClient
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
     * Sends a push, an email, or both, to one person or to a list: a receipt, a login code, a new comment. Name people by email, by your own userId, or by both. It is accepted at once and sent within seconds; each person on each channel is a message of its own, to follow with GET /messages/{messageId}, GET /sends/{sendId} or the message.* webhooks. Someone who cannot be reached fails alone: their message comes back failed, with the reason, and the others go out. An address that bounced or complained is not sent to. A marketing unsubscribe does not stop these messages, so do not send marketing here. Send an Idempotency-Key to make retries safe.
     *
     * **Required scope:** `messages:send`
     *
     * Example:
     * ```php
     * $client->messages->send(
     *     'clientId',
     *     new SendMessagesRequest([
     *         'body' => new SendMessage([
     *             'to' => new MessageTo([]),
     *         ]),
     *     ]),
     * );
     * ```
     *
     * @param string $clientId
     * @param SendMessagesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?AcceptedSendResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function send(string $clientId, SendMessagesRequest $request, ?array $options = null): ?AcceptedSendResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $options['maxRetries'] = 0;
        $headers = [];
        if ($request->idempotencyKey != null) {
            $headers['Idempotency-Key'] = $request->idempotencyKey;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/messages",
                    method: HttpMethod::POST,
                    headers: $headers,
                    body: $request->body,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return AcceptedSendResponse::fromJson($json);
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
     * For content that differs per person: up to 100 sends, each as in POST /messages, and up to 1,000 people in all. The answer has one result per send, in your order. A malformed one refuses the whole request, and nothing is sent.
     *
     * **Required scope:** `messages:send`
     *
     * Example:
     * ```php
     * $client->messages->sendBatch(
     *     'clientId',
     *     new SendMessageBatch([
     *         'sends' => [
     *             new SendMessage([
     *                 'to' => new MessageTo([]),
     *             ]),
     *         ],
     *     ]),
     * );
     * ```
     *
     * @param string $clientId
     * @param SendMessageBatch $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?AcceptedSendsResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function sendBatch(string $clientId, SendMessageBatch $request, ?array $options = null): ?AcceptedSendsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $options['maxRetries'] = 0;
        $headers = [];
        if ($request->idempotencyKey != null) {
            $headers['Idempotency-Key'] = $request->idempotencyKey;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/messages/batch",
                    method: HttpMethod::POST,
                    headers: $headers,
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
                return AcceptedSendsResponse::fromJson($json);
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
     * Takes the body of POST /messages and answers how many people each channel would reach, and why it would not reach the rest. Nothing is sent or stored.
     *
     * **Required scope:** `messages:send`
     *
     * Example:
     * ```php
     * $client->messages->estimate(
     *     'clientId',
     *     new EstimateMessagesRequest([
     *         'body' => new SendMessage([
     *             'to' => new MessageTo([]),
     *         ]),
     *     ]),
     * );
     * ```
     *
     * @param string $clientId
     * @param EstimateMessagesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SendEstimateResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function estimate(string $clientId, EstimateMessagesRequest $request, ?array $options = null): ?SendEstimateResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $options['maxRetries'] = 0;
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/messages/estimate",
                    method: HttpMethod::POST,
                    body: $request->body,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return SendEstimateResponse::fromJson($json);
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
     * How far one message to one person got. Messages are kept for 30 days.
     *
     * **Required scope:** `messages:send`
     *
     * Example:
     * ```php
     * $client->messages->get(
     *     'clientId',
     *     'messageId',
     * );
     * ```
     *
     * @param string $clientId
     * @param string $messageId
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?MessageResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function get(string $clientId, string $messageId, ?array $options = null): ?MessageResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/messages/" . \Nexmail\Path::segment($messageId),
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
                return MessageResponse::fromJson($json);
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
     * How many of one request's messages were sent, opened, failed and so on, per channel, and why they failed. Kept for 30 days.
     *
     * **Required scope:** `messages:send`
     *
     * Example:
     * ```php
     * $client->messages->getSend(
     *     'clientId',
     *     'sendId',
     * );
     * ```
     *
     * @param string $clientId
     * @param string $sendId
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SendTotalsResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function getSend(string $clientId, string $sendId, ?array $options = null): ?SendTotalsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/sends/" . \Nexmail\Path::segment($sendId),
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
                return SendTotalsResponse::fromJson($json);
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
