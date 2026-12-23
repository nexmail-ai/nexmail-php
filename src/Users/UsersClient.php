<?php

namespace Nexmail\Users;

use Psr\Http\Client\ClientInterface;
use Nexmail\Core\Client\RawClient;
use Nexmail\Users\Requests\UsersBatchInput;
use Nexmail\Types\UsersBatchResponse;
use Nexmail\Exceptions\NexmailException;
use Nexmail\Exceptions\NexmailApiException;
use Nexmail\Core\Json\JsonApiRequest;
use Nexmail\Environments;
use Nexmail\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use Nexmail\Types\UserResponse;
use Nexmail\Users\Requests\UserInput;
use Nexmail\Types\SavedUserResponse;
use Nexmail\Types\PrivacyRequestResponse;

class UsersClient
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
     * For bringing your users over. Each is saved as in PUT /users/{userId}, and one that cannot be does not stop the others: it has an error in the answer.
     *
     * **Required scope:** `profiles:write`
     *
     * Example:
     * ```php
     * $client->users->saveBatch(
     *     'clientId',
     *     new UsersBatchInput([
     *         'users' => [
     *             new UserBatchItem([
     *                 'userId' => 'userId',
     *             ]),
     *         ],
     *     ]),
     * );
     * ```
     *
     * @param string $clientId
     * @param UsersBatchInput $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?UsersBatchResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function saveBatch(string $clientId, UsersBatchInput $request, ?array $options = null): ?UsersBatchResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $options['maxRetries'] = 0;
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/users/batch",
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
                return UsersBatchResponse::fromJson($json);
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
     * The person with this user ID: their address and the phones they are signed in on, with whether a push would show on each. GET /profiles/{profileId} has the rest.
     *
     * **Required scope:** `profiles:read`
     *
     * Example:
     * ```php
     * $client->users->get(
     *     'clientId',
     *     'userId',
     * );
     * ```
     *
     * @param string $clientId
     * @param string $userId Your own ID for this person
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?UserResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function get(string $clientId, string $userId, ?array $options = null): ?UserResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/users/" . \Nexmail\Path::segment($userId),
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
                return UserResponse::fromJson($json);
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
     * Stores what your server knows about the person with this user ID; a field you leave out is left as it is, and properties merge into the existing ones. A new user ID with an email joins the person who has that address, unless that person already has another user ID. Optional: signing in from your app, and sending with a userId and an email, create the user too. It never changes email consent.
     *
     * **Required scope:** `profiles:write`
     *
     * Example:
     * ```php
     * $client->users->save(
     *     'clientId',
     *     'userId',
     *     new UserInput([]),
     * );
     * ```
     *
     * @param string $clientId
     * @param string $userId Your own ID for this person
     * @param UserInput $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SavedUserResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function save(string $clientId, string $userId, UserInput $request = new UserInput(), ?array $options = null): ?SavedUserResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/users/" . \Nexmail\Path::segment($userId),
                    method: HttpMethod::PUT,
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
                return SavedUserResponse::fromJson($json);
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
     * Erases the person, for when they delete their account: as DELETE /profiles/{profileId}, and it cannot be undone. Their phones stop getting pushes, messages still waiting are not sent, and the content of sent ones is deleted. Everyone in the brand with the same email address counts as the same person. Follow it with GET /privacy-requests/{requestId}.
     *
     * **Required scope:** `profiles:delete`
     *
     * Example:
     * ```php
     * $client->users->delete(
     *     'clientId',
     *     'userId',
     * );
     * ```
     *
     * @param string $clientId
     * @param string $userId Your own ID for this person
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?PrivacyRequestResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function delete(string $clientId, string $userId, ?array $options = null): ?PrivacyRequestResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/users/" . \Nexmail\Path::segment($userId),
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
                return PrivacyRequestResponse::fromJson($json);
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
