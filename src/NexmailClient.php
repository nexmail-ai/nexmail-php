<?php

namespace Nexmail;

use Nexmail\Brands\BrandsClient;
use Nexmail\Knowledge\KnowledgeClient;
use Nexmail\Products\ProductsClient;
use Nexmail\Templates\TemplatesClient;
use Nexmail\Tickets\TicketsClient;
use Nexmail\Media\MediaClient;
use Nexmail\Esp\EspClient;
use Nexmail\Webhooks\WebhooksClient;
use Nexmail\Users\UsersClient;
use Nexmail\Profiles\ProfilesClient;
use Nexmail\PrivacyRequests\PrivacyRequestsClient;
use Nexmail\Lists\ListsClient;
use Nexmail\Events\EventsClient;
use Nexmail\SendingDomains\SendingDomainsClient;
use Nexmail\Messages\MessagesClient;
use Psr\Http\Client\ClientInterface;
use Nexmail\Core\Client\RawClient;
use Exception;

class NexmailClient
{
    /**
     * @var BrandsClient $brands
     */
    public BrandsClient $brands;

    /**
     * @var KnowledgeClient $knowledge
     */
    public KnowledgeClient $knowledge;

    /**
     * @var ProductsClient $products
     */
    public ProductsClient $products;

    /**
     * @var TemplatesClient $templates
     */
    public TemplatesClient $templates;

    /**
     * @var TicketsClient $tickets
     */
    public TicketsClient $tickets;

    /**
     * @var MediaClient $media
     */
    public MediaClient $media;

    /**
     * @var EspClient $esp
     */
    public EspClient $esp;

    /**
     * @var WebhooksClient $webhooks
     */
    public WebhooksClient $webhooks;

    /**
     * @var UsersClient $users
     */
    public UsersClient $users;

    /**
     * @var ProfilesClient $profiles
     */
    public ProfilesClient $profiles;

    /**
     * @var PrivacyRequestsClient $privacyRequests
     */
    public PrivacyRequestsClient $privacyRequests;

    /**
     * @var ListsClient $lists
     */
    public ListsClient $lists;

    /**
     * @var EventsClient $events
     */
    public EventsClient $events;

    /**
     * @var SendingDomainsClient $sendingDomains
     */
    public SendingDomainsClient $sendingDomains;

    /**
     * @var MessagesClient $messages
     */
    public MessagesClient $messages;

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
     * @param ?string $apiKey The apiKey to use for authentication.
     * @param ?array{
     *   baseUrl?: string,
     *   client?: ClientInterface,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     * } $options
     */
    public function __construct(
        ?string $apiKey = null,
        ?array $options = null,
    ) {
        $apiKey ??= $this->getFromEnvOrThrow('NEXMAIL_API_KEY', 'Please pass in apiKey or set the environment variable NEXMAIL_API_KEY.');
        $defaultHeaders = [
            'Authorization' => "Bearer $apiKey",
            'X-Fern-Language' => 'PHP',
            'X-Fern-SDK-Name' => 'Nexmail',
        ];

        $this->options = $options ?? [];

        $this->options['headers'] = array_merge(
            $defaultHeaders,
            $this->options['headers'] ?? [],
        );

        $this->client = new RawClient(
            options: $this->options,
        );

        $this->brands = new BrandsClient($this->client, $this->options);
        $this->knowledge = new KnowledgeClient($this->client, $this->options);
        $this->products = new ProductsClient($this->client, $this->options);
        $this->templates = new TemplatesClient($this->client, $this->options);
        $this->tickets = new TicketsClient($this->client, $this->options);
        $this->media = new MediaClient($this->client, $this->options);
        $this->esp = new EspClient($this->client, $this->options);
        $this->webhooks = new WebhooksClient($this->client, $this->options);
        $this->users = new UsersClient($this->client, $this->options);
        $this->profiles = new ProfilesClient($this->client, $this->options);
        $this->privacyRequests = new PrivacyRequestsClient($this->client, $this->options);
        $this->lists = new ListsClient($this->client, $this->options);
        $this->events = new EventsClient($this->client, $this->options);
        $this->sendingDomains = new SendingDomainsClient($this->client, $this->options);
        $this->messages = new MessagesClient($this->client, $this->options);
    }

    /**
     * @param string $env
     * @param string $message
     * @return string
     */
    private function getFromEnvOrThrow(string $env, string $message): string
    {
        $value = getenv($env);
        return $value ? (string) $value : throw new Exception($message);
    }
}
