<?php

namespace Nexmail\Esp;

use Psr\Http\Client\ClientInterface;
use Nexmail\Core\Client\RawClient;
use Nexmail\Types\EspIntegrationsResponse;
use Nexmail\Exceptions\NexmailException;
use Nexmail\Exceptions\NexmailApiException;
use Nexmail\Core\Json\JsonApiRequest;
use Nexmail\Environments;
use Nexmail\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use Nexmail\Esp\Requests\AudiencesEspRequest;
use Nexmail\Types\EspAudiencesResponse;
use Nexmail\Esp\Requests\ExportsEspRequest;
use Nexmail\Types\EspExportList;
use Nexmail\Esp\Requests\EspExportTemplate;
use Nexmail\Types\EspExportResponse;
use Nexmail\Esp\Requests\EspCreateCampaign;
use Nexmail\Types\EspCampaignResponse;
use Nexmail\Types\EspSendersResponse;
use Nexmail\Esp\Requests\OmnichannelDraftsEspRequest;
use Nexmail\Types\EspOmnichannelDraftsResponse;
use Nexmail\Esp\Requests\EspAddOmnichannelPath;
use Nexmail\Types\EspAddOmnichannelPathResponse;

class EspClient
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
     * **Required scope:** `esp:read`
     *
     * Example:
     * ```php
     * $client->esp->integrations(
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
     * @return ?EspIntegrationsResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function integrations(string $clientId, ?array $options = null): ?EspIntegrationsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/esp/integrations",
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
                return EspIntegrationsResponse::fromJson($json);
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
     * **Required scope:** `esp:read`
     *
     * Example:
     * ```php
     * $client->esp->audiences(
     *     'clientId',
     *     new AudiencesEspRequest([]),
     * );
     * ```
     *
     * @param string $clientId
     * @param AudiencesEspRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?EspAudiencesResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function audiences(string $clientId, AudiencesEspRequest $request = new AudiencesEspRequest(), ?array $options = null): ?EspAudiencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->espProvider != null) {
            $query['espProvider'] = $request->espProvider;
        }
        if ($request->search != null) {
            $query['search'] = $request->search;
        }
        if ($request->limit != null) {
            $query['limit'] = $request->limit;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/esp/audiences",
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
                return EspAudiencesResponse::fromJson($json);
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
     * Use this to decide whether to update an existing ESP template or create a new one.
     *
     * **Required scope:** `esp:read`
     *
     * Example:
     * ```php
     * $client->esp->exports(
     *     'clientId',
     *     new ExportsEspRequest([
     *         'templateId' => [
     *             'templateId',
     *         ],
     *     ]),
     * );
     * ```
     *
     * @param string $clientId
     * @param ExportsEspRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?EspExportList
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function exports(string $clientId, ExportsEspRequest $request = new ExportsEspRequest(), ?array $options = null): ?EspExportList
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->templateId != null) {
            $query['templateId'] = $request->templateId;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/esp/exports",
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
                return EspExportList::fromJson($json);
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
     * Compiles the template server-side at request time, so the export always reflects the current version.
     *
     * **Required scope:** `esp:export`
     * **Rate limit:** This endpoint is expensive to serve and is metered more tightly than ordinary reads and writes. The budget is shared across every key in your organization. Read the `X-RateLimit-*` response headers for your current allowance.
     *
     * Example:
     * ```php
     * $client->esp->exportTemplate(
     *     'clientId',
     *     new EspExportTemplate([
     *         'templateId' => 'templateId',
     *     ]),
     * );
     * ```
     *
     * @param string $clientId
     * @param EspExportTemplate $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?EspExportResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function exportTemplate(string $clientId, EspExportTemplate $request, ?array $options = null): ?EspExportResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $options['maxRetries'] = 0;
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/esp/export-template",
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
                return EspExportResponse::fromJson($json);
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
     * Syncs the template into the ESP first, so calling export-template beforehand is unnecessary. Creates a draft unless publishAfterCreate is true, which additionally requires the esp:send scope.
     *
     * **Required scope:** `esp:export`
     * **Rate limit:** This endpoint is expensive to serve and is metered more tightly than ordinary reads and writes. The budget is shared across every key in your organization. Read the `X-RateLimit-*` response headers for your current allowance.
     *
     * Example:
     * ```php
     * $client->esp->createCampaign(
     *     'clientId',
     *     new EspCreateCampaign([
     *         'templateId' => 'templateId',
     *         'subject' => 'subject',
     *         'fromName' => 'fromName',
     *         'fromEmail' => 'fromEmail',
     *         'includeAudienceIds' => [
     *             'includeAudienceIds',
     *         ],
     *         'sendTimeOption' => EspCreateCampaignSendTimeOption::Scheduled->value,
     *     ]),
     * );
     * ```
     *
     * @param string $clientId
     * @param EspCreateCampaign $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?EspCampaignResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function createCampaign(string $clientId, EspCreateCampaign $request, ?array $options = null): ?EspCampaignResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $options['maxRetries'] = 0;
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/esp/campaigns",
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
                return EspCampaignResponse::fromJson($json);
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
     * The brand's default sender first, then its saved senders, most recently used first. Pass one's fromName and fromEmail when creating a campaign; a new sender is saved to the brand when used.
     *
     * **Required scope:** `esp:read`
     *
     * Example:
     * ```php
     * $client->esp->senders(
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
     * @return ?EspSendersResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function senders(string $clientId, ?array $options = null): ?EspSendersResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/esp/senders",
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
                return EspSendersResponse::fromJson($json);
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
     * nexmail-made omnichannel campaigns that are still drafts, newest first, with their email paths.
     *
     * **Required scope:** `esp:read`
     *
     * Example:
     * ```php
     * $client->esp->omnichannelDrafts(
     *     'clientId',
     *     new OmnichannelDraftsEspRequest([]),
     * );
     * ```
     *
     * @param string $clientId
     * @param OmnichannelDraftsEspRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?EspOmnichannelDraftsResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function omnichannelDrafts(string $clientId, OmnichannelDraftsEspRequest $request = new OmnichannelDraftsEspRequest(), ?array $options = null): ?EspOmnichannelDraftsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->espProvider != null) {
            $query['espProvider'] = $request->espProvider;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/esp/omnichannel-drafts",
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
                return EspOmnichannelDraftsResponse::fromJson($json);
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
     * Adds one email with its own audience to a nexmail-made omnichannel campaign that is still a draft. Never schedules or sends; 409 OMNICHANNEL_NOT_DRAFT once the campaign has left draft.
     *
     * **Required scope:** `esp:export`
     * **Rate limit:** This endpoint is expensive to serve and is metered more tightly than ordinary reads and writes. The budget is shared across every key in your organization. Read the `X-RateLimit-*` response headers for your current allowance.
     *
     * Example:
     * ```php
     * $client->esp->addOmnichannelPath(
     *     'clientId',
     *     'espCampaignId',
     *     new EspAddOmnichannelPath([
     *         'templateId' => 'templateId',
     *         'includeAudienceIds' => [
     *             'includeAudienceIds',
     *         ],
     *     ]),
     * );
     * ```
     *
     * @param string $clientId
     * @param string $espCampaignId
     * @param EspAddOmnichannelPath $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?EspAddOmnichannelPathResponse
     * @throws NexmailException
     * @throws NexmailApiException
     */
    public function addOmnichannelPath(string $clientId, string $espCampaignId, EspAddOmnichannelPath $request, ?array $options = null): ?EspAddOmnichannelPathResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $options['maxRetries'] = 0;
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "api/v1/public/brands/" . \Nexmail\Path::segment($clientId) . "/esp/omnichannel-drafts/" . \Nexmail\Path::segment($espCampaignId) . "/paths",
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
                return EspAddOmnichannelPathResponse::fromJson($json);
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
