<?php

namespace Nexmail\SendingDomains;

use Psr\Http\Client\ClientInterface;
use Nexmail\Core\Client\RawClient;
use Nexmail\Types\SendingDomainResponse;
use Nexmail\Exceptions\NexmailException;
use Nexmail\Exceptions\NexmailApiException;
use Nexmail\Core\Json\JsonApiRequest;
use Nexmail\Environments;
use Nexmail\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use Nexmail\SendingDomains\Requests\SetupSendingDomain;
use Nexmail\Types\ClickTrackingStateResponse;
use Nexmail\SendingDomains\Requests\SetupClickTrackingDomain;
use Nexmail\Types\ClickTrackingDomainResponse;

class SendingDomainsClient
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
     * The domain, sender, verification status and sending state, with the DNS records to add and each record's status as of the last check, and whether a DMARC record covers the domain (its own, inherited from the organizational domain, or missing). sendingDomain is null until one is set up. 403 NATIVE_SENDING_DISABLED when the brand does not send through nexmail; 404 not_found for a brand the key cannot reach.
     *
     * **Required scope:** `domains:read` or `domains:write`
     *
     * Example:
     * ```php
     * $client->sendingDomains->getSendingDomain(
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
     * @return ?SendingDomainResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function getSendingDomain(string $clientId, ?array $options = null): ?SendingDomainResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/sending-domain",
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
                return SendingDomainResponse::fromJson($json);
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
     * Sets up the domain and sender and returns the DNS records to add: one DKIM TXT record, an MX and an SPF TXT record at send.<domain>, and a recommended DMARC TXT record (skip it when the domain or its parent already has one; two DMARC records break both). Idempotent: the same domain again keeps its DKIM key and verification and updates the sender. A different domain replaces the current one and restarts verification. Verification then runs on its own every five minutes for 72 hours; POST /sending-domain/verify checks now. Errors: 400 invalid_request (details.reason invalid_domain or invalid_sender), 409 conflict (details.reason sending_domain_taken when another brand uses the domain, sends_in_progress when changing the domain while sends are queued), 503 service_unavailable (details.reason sending_domain_provider_error). Changes need the domains:write scope and a key minted by a member allowed to manage domains (403 forbidden otherwise). 403 NATIVE_SENDING_DISABLED when the brand does not send through nexmail; 404 not_found for a brand the key cannot reach.
     *
     * **Required scope:** `domains:write`
     *
     * Example:
     * ```php
     * $client->sendingDomains->setUpSendingDomain(
     *     'clientId',
     *     new SetupSendingDomain([
     *         'domain' => 'domain',
     *         'fromAddress' => 'fromAddress',
     *         'fromName' => 'fromName',
     *     ]),
     * );
     * ```
     *
     * @param string $clientId
     * @param SetupSendingDomain $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SendingDomainResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function setUpSendingDomain(string $clientId, SetupSendingDomain $request, ?array $options = null): ?SendingDomainResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/sending-domain",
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
                return SendingDomainResponse::fromJson($json);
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
     * Checks every record now and returns each one's status, plus the DMARC lookup. A failed domain starts over with a fresh 72 hours. Checks within 20 seconds of the last one return that result. DMARC never holds verification back. Errors: 404 not_found (details.reason sending_domain_not_found), 503 service_unavailable (details.reason sending_domain_provider_error). Changes need the domains:write scope and a key minted by a member allowed to manage domains (403 forbidden otherwise). 403 NATIVE_SENDING_DISABLED when the brand does not send through nexmail; 404 not_found for a brand the key cannot reach.
     *
     * **Required scope:** `domains:write`
     *
     * Example:
     * ```php
     * $client->sendingDomains->verifySendingDomain(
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
     * @return ?SendingDomainResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function verifySendingDomain(string $clientId, ?array $options = null): ?SendingDomainResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $options['maxRetries'] = 0;
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/sending-domain/verify",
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
                return SendingDomainResponse::fromJson($json);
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
     * Whether custom click tracking domains are offered (available), the CNAME target, the suggested host (click.<sending domain>), the host links use right now, and the domain with its status, the record to add and what is wrong when it is stuck. A pending domain is checked again when last checked over a minute ago. 403 NATIVE_SENDING_DISABLED when the brand does not send through nexmail; 404 not_found for a brand the key cannot reach.
     *
     * **Required scope:** `domains:read` or `domains:write`
     *
     * Example:
     * ```php
     * $client->sendingDomains->getClickTrackingDomain(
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
     * @return ?ClickTrackingStateResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function getClickTrackingDomain(string $clientId, ?array $options = null): ?ClickTrackingStateResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/click-tracking-domain",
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
                return ClickTrackingStateResponse::fromJson($json);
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
     * Needs a verified sending domain. Uses click.<sending domain> unless another subdomain is given; idempotent for the same host. Returns the one CNAME record to add. It must be DNS only (not proxied), and CAA records, if the domain has any, must allow amazon.com. Links switch over only after DNS, the certificate and an HTTPS check pass, within 72 hours. Errors: 400 invalid_request (details.reason invalid_hostname), 404 not_found (details.reason sending_domain_not_found), 409 conflict (details.reason sending_domain_not_verified, click_tracking_domain_exists or click_tracking_domain_taken), 503 service_unavailable (details.reason click_tracking_unavailable where the feature is not offered). Changes need the domains:write scope and a key minted by a member allowed to manage domains (403 forbidden otherwise). 403 NATIVE_SENDING_DISABLED when the brand does not send through nexmail; 404 not_found for a brand the key cannot reach.
     *
     * **Required scope:** `domains:write`
     *
     * Example:
     * ```php
     * $client->sendingDomains->setUpClickTrackingDomain(
     *     'clientId',
     *     new SetupClickTrackingDomain([]),
     * );
     * ```
     *
     * @param string $clientId
     * @param SetupClickTrackingDomain $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ClickTrackingDomainResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function setUpClickTrackingDomain(string $clientId, SetupClickTrackingDomain $request = new SetupClickTrackingDomain(), ?array $options = null): ?ClickTrackingDomainResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/click-tracking-domain",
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
                return ClickTrackingDomainResponse::fromJson($json);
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
     * Links and opens in new mail go back to the default tracking domain first, then the domain is marked removed. Links in mail already sent keep working. Returns the domain with status removed (or removing while the switch back is retried). Errors: 404 not_found (details.reason click_tracking_domain_not_found), 503 service_unavailable (details.reason click_tracking_unavailable, or click_tracking_reset_failed when the switch back failed; it is retried). Changes need the domains:write scope and a key minted by a member allowed to manage domains (403 forbidden otherwise). 403 NATIVE_SENDING_DISABLED when the brand does not send through nexmail; 404 not_found for a brand the key cannot reach.
     *
     * **Required scope:** `domains:write`
     *
     * Example:
     * ```php
     * $client->sendingDomains->removeClickTrackingDomain(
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
     * @return ?ClickTrackingDomainResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function removeClickTrackingDomain(string $clientId, ?array $options = null): ?ClickTrackingDomainResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/click-tracking-domain",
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
                return ClickTrackingDomainResponse::fromJson($json);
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
     * Moves a pending domain along without waiting for the five-minute check. A failed domain starts over with a fresh 72 hours; an active one runs its HTTPS check. Errors: 404 not_found (details.reason click_tracking_domain_not_found), 503 service_unavailable (details.reason click_tracking_unavailable). Changes need the domains:write scope and a key minted by a member allowed to manage domains (403 forbidden otherwise). 403 NATIVE_SENDING_DISABLED when the brand does not send through nexmail; 404 not_found for a brand the key cannot reach.
     *
     * **Required scope:** `domains:write`
     *
     * Example:
     * ```php
     * $client->sendingDomains->recheckClickTrackingDomain(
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
     * @return ?ClickTrackingDomainResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function recheckClickTrackingDomain(string $clientId, ?array $options = null): ?ClickTrackingDomainResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $options['maxRetries'] = 0;
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/click-tracking-domain/recheck",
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
                return ClickTrackingDomainResponse::fromJson($json);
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
