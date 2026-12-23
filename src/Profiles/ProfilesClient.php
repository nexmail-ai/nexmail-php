<?php

namespace Nexmail\Profiles;

use Psr\Http\Client\ClientInterface;
use Nexmail\Core\Client\RawClient;
use Nexmail\Profiles\Requests\FindByEmailProfilesRequest;
use Nexmail\Types\ProfilesResponse;
use Nexmail\Exceptions\NexmailException;
use Nexmail\Exceptions\NexmailApiException;
use Nexmail\Core\Json\JsonApiRequest;
use Nexmail\Environments;
use Nexmail\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use Nexmail\Profiles\Requests\ProfileInput;
use Nexmail\Types\ProfileResponse;
use Nexmail\Types\ProfileDetailResponse;
use Nexmail\Types\PrivacyRequestResponse;
use Nexmail\Profiles\Requests\UnsubscribeProfilesRequest;
use Nexmail\Types\ProfileUnsubscribeResponse;
use Nexmail\Profiles\Requests\SuppressProfilesRequest;
use Nexmail\Types\ProfileSuppressResponse;
use Nexmail\Profiles\Requests\ProfilePropertiesInput;
use Nexmail\Types\ProfilePropertiesResponse;

class ProfilesClient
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
     * Every profile of the brand with this exact address (case-insensitive), with custom properties, email consent, suppression and list memberships. A brand can hold one person as several profiles (a store, an ESP and nexmail each write their own row); they are returned oldest first, and the list is empty when there is none. Requires the brand to send through nexmail: 403 NATIVE_SENDING_DISABLED when the organization does not, 404 when the brand has no sending domain set up.
     *
     * **Required scope:** `profiles:read`
     *
     * Example:
     * ```php
     * $client->profiles->findByEmail(
     *     'clientId',
     *     new FindByEmailProfilesRequest([
     *         'email' => 'email',
     *     ]),
     * );
     * ```
     *
     * @param string $clientId
     * @param FindByEmailProfilesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ProfilesResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function findByEmail(string $clientId, FindByEmailProfilesRequest $request, ?array $options = null): ?ProfilesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        $query['email'] = $request->email;
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/profiles",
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
                return ProfilesResponse::fromJson($json);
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
     * Upserts on externalId when given, else on email (case-insensitive), within the brand. Names are set when given; properties merge into the existing ones. Requires the brand to send through nexmail: 403 NATIVE_SENDING_DISABLED when the organization does not, 404 when the brand has no sending domain set up.
     *
     * **Required scope:** `profiles:write`
     *
     * Example:
     * ```php
     * $client->profiles->upsert(
     *     'clientId',
     *     new ProfileInput([
     *         'email' => 'email',
     *     ]),
     * );
     * ```
     *
     * @param string $clientId
     * @param ProfileInput $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ProfileResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function upsert(string $clientId, ProfileInput $request, ?array $options = null): ?ProfileResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $options['maxRetries'] = 0;
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/profiles",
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
                return ProfileResponse::fromJson($json);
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
     * One profile by its nexmail id: identifiers, names, custom properties, email consent, the suppression that blocks its address (if any) and its memberships of the brand's lists. 404 when the profile is not the brand's.
     *
     * **Required scope:** `profiles:read`
     *
     * Example:
     * ```php
     * $client->profiles->get(
     *     'clientId',
     *     'profileId',
     * );
     * ```
     *
     * @param string $clientId
     * @param string $profileId The profile id nexmail returned
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ProfileDetailResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function get(string $clientId, string $profileId, ?array $options = null): ?ProfileDetailResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/profiles/" . \Nexmail\Path::segment($profileId),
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
                return ProfileDetailResponse::fromJson($json);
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
     * Erases the person this profile belongs to from the brand: the profile and every other profile of the brand with the same address, their identities, list memberships, consent records, flow runs and send history links, at once. Their events are deleted asynchronously, about 15 to 20 minutes later (ClickHouse rows are hidden from every read when that step runs and physically removed at the next merge of their parts); poll GET /privacy-requests/{requestId}. The address is kept only as a one-way hash, as an unsubscribe, so nexmail never mails the person again (from an import, a sync or an old send); a new signup by the person is new consent and lifts it. Daily metric counts keep the person's contribution, with no identifier. Other brands' data is never touched. Irreversible. This erases what nexmail holds: a full erasure also needs the person deleted in the brand's store (Shopify) and in Klaviyo, or their next sync brings the profile back; the tombstone still stops mail if it does. 404 when the profile is not the brand's.
     *
     * **Required scope:** `profiles:delete`
     *
     * Example:
     * ```php
     * $client->profiles->delete(
     *     'clientId',
     *     'profileId',
     * );
     * ```
     *
     * @param string $clientId
     * @param string $profileId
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
    public function delete(string $clientId, string $profileId, ?array $options = null): ?PrivacyRequestResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/profiles/" . \Nexmail\Path::segment($profileId),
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

    /**
     * Brand-wide email unsubscribe, as the unsubscribe link in an email does: the profile leaves every list of the brand (pending signups included), its email consent becomes unsubscribed, its address is suppressed for the brand, and a consent record is written for each change. Only a new subscribe (a signup, or POST /lists/{listId}/subscribe) brings it back. already_unsubscribed means nothing changed. 404 when the profile is not the brand's.
     *
     * **Required scope:** `lists:write`
     *
     * Example:
     * ```php
     * $client->profiles->unsubscribe(
     *     'clientId',
     *     'profileId',
     *     new UnsubscribeProfilesRequest([
     *         'body' => new ProfileConsentChange([]),
     *     ]),
     * );
     * ```
     *
     * @param string $clientId
     * @param string $profileId
     * @param UnsubscribeProfilesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ProfileUnsubscribeResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function unsubscribe(string $clientId, string $profileId, UnsubscribeProfilesRequest $request, ?array $options = null): ?ProfileUnsubscribeResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $options['maxRetries'] = 0;
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/profiles/" . \Nexmail\Path::segment($profileId) . "/unsubscribe",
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
                return ProfileUnsubscribeResponse::fromJson($json);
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
     * Manual suppression: the address is never mailed by the brand again, whatever its list memberships, and a signup does not lift it (only the brand can, in the dashboard). Upgrades an earlier unsubscribe; a complaint, an imported or a manual suppression is left as it is and reported as already_suppressed. Writes a consent record when it changes something. 404 when the profile is not the brand's, 422 when it has no email address.
     *
     * **Required scope:** `lists:write`
     *
     * Example:
     * ```php
     * $client->profiles->suppress(
     *     'clientId',
     *     'profileId',
     *     new SuppressProfilesRequest([
     *         'body' => new ProfileConsentChange([]),
     *     ]),
     * );
     * ```
     *
     * @param string $clientId
     * @param string $profileId
     * @param SuppressProfilesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ProfileSuppressResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function suppress(string $clientId, string $profileId, SuppressProfilesRequest $request, ?array $options = null): ?ProfileSuppressResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $options['maxRetries'] = 0;
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/profiles/" . \Nexmail\Path::segment($profileId) . "/suppress",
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
                return ProfileSuppressResponse::fromJson($json);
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
     * Sets (null removes) custom properties on one profile by its nexmail id (the profileId a create or update returned). Values are checked against the brand's property catalog types, leniently; unknown keys are accepted and added to the catalog. Reserved keys (email, phone, phone_number, first_name, last_name, $-prefixed) are ignored and listed in ignoredKeys. 404 when the profile is not the brand's. 422 when a value does not fit its property's type, a key holds ] or |, or the profile would pass 200 keys or 32 KB.
     *
     * **Required scope:** `profiles:write`
     *
     * Example:
     * ```php
     * $client->profiles->updateProperties(
     *     'clientId',
     *     'profileId',
     *     new ProfilePropertiesInput([
     *         'properties' => [
     *             'key' => "value",
     *         ],
     *     ]),
     * );
     * ```
     *
     * @param string $clientId
     * @param string $profileId The profile id nexmail returned
     * @param ProfilePropertiesInput $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ProfilePropertiesResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function updateProperties(string $clientId, string $profileId, ProfilePropertiesInput $request, ?array $options = null): ?ProfilePropertiesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/profiles/" . \Nexmail\Path::segment($profileId) . "/properties",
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
                return ProfilePropertiesResponse::fromJson($json);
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
