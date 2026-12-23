<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;
use DateTime;
use Nexmail\Core\Types\Date;

class OnsiteMessage extends JsonSerializableType
{
    /**
     * @var ?value-of<OnsiteMessageType> $type
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @var ?string $anonymousId The browser id the snippet minted (cookie nx_aid)
     */
    #[JsonProperty('anonymousId')]
    public ?string $anonymousId;

    /**
     * @var ?string $messageId Unique per message; a repeated messageId is stored once
     */
    #[JsonProperty('messageId')]
    public ?string $messageId;

    /**
     * @var ?string $event track only: the metric. 'Viewed Product', 'Added to Cart' and 'Started Checkout' are read as commerce events; orders and forms are refused from a browser.
     */
    #[JsonProperty('event')]
    public ?string $event;

    /**
     * @var ?array<string, mixed> $properties At most 8 KB serialized. page: url, title, referrer (stored without query, except utm_*).
     */
    #[JsonProperty('properties'), ArrayType(['string' => 'mixed'])]
    public ?array $properties;

    /**
     * @var ?OnsiteTraits $traits identify only
     */
    #[JsonProperty('traits')]
    public ?OnsiteTraits $traits;

    /**
     * @var ?string $token identify only: nx_p from an email link
     */
    #[JsonProperty('token')]
    public ?string $token;

    /**
     * @var ?value-of<OnsiteMessageVia> $via identify only: 'customer' when the traits are the store's logged-in customer as the page carried them (the nexmail Shopify pixel). Such an identify never moves a browser already linked to someone else.
     */
    #[JsonProperty('via')]
    public ?string $via;

    /**
     * @var ?DateTime $time When it happened; more than a day off becomes the receive time
     */
    #[JsonProperty('time'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $time;

    /**
     * @var ?float $value Monetary value (cart value, price)
     */
    #[JsonProperty('value')]
    public ?float $value;

    /**
     * @var ?bool $backfill Replayed from the browser once it is known: may be dated up to 7 days back (older is refused) and starts no flow
     */
    #[JsonProperty('backfill')]
    public ?bool $backfill;

    /**
     * @param array{
     *   type?: ?value-of<OnsiteMessageType>,
     *   anonymousId?: ?string,
     *   messageId?: ?string,
     *   event?: ?string,
     *   properties?: ?array<string, mixed>,
     *   traits?: ?OnsiteTraits,
     *   token?: ?string,
     *   via?: ?value-of<OnsiteMessageVia>,
     *   time?: ?DateTime,
     *   value?: ?float,
     *   backfill?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->type = $values['type'] ?? null;
        $this->anonymousId = $values['anonymousId'] ?? null;
        $this->messageId = $values['messageId'] ?? null;
        $this->event = $values['event'] ?? null;
        $this->properties = $values['properties'] ?? null;
        $this->traits = $values['traits'] ?? null;
        $this->token = $values['token'] ?? null;
        $this->via = $values['via'] ?? null;
        $this->time = $values['time'] ?? null;
        $this->value = $values['value'] ?? null;
        $this->backfill = $values['backfill'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
