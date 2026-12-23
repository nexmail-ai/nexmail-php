<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;
use Nexmail\Core\Types\Union;

class MessagePush extends JsonSerializableType
{
    /**
     * @var ?string $title Left out, the phone shows your app's name
     */
    #[JsonProperty('title')]
    public ?string $title;

    /**
     * @var string $body
     */
    #[JsonProperty('body')]
    public string $body;

    /**
     * @var ?string $url Where a tap goes: a path in your app, or a link
     */
    #[JsonProperty('url')]
    public ?string $url;

    /**
     * @var ?string $imageUrl An https link to a picture to show
     */
    #[JsonProperty('imageUrl')]
    public ?string $imageUrl;

    /**
     * @var ?array<string, mixed> $data Anything your app needs; it is handed over when the push is opened
     */
    #[JsonProperty('data'), ArrayType(['string' => 'mixed'])]
    public ?array $data;

    /**
     * @var (
     *    int
     *   |value-of<MessagePushBadgeOne>
     * )|null $badge The number on your app's icon: one to show (0 removes it), or increment for one more than it has now.
     */
    #[JsonProperty('badge'), Union('integer', 'string', 'null')]
    public int|string|null $badge;

    /**
     * @var ?string $collapseId A later push with the same collapseId replaces this one on the phone
     */
    #[JsonProperty('collapseId')]
    public ?string $collapseId;

    /**
     * @var ?float $ttlSeconds How long it is still worth delivering, for a phone that is off
     */
    #[JsonProperty('ttlSeconds')]
    public ?float $ttlSeconds;

    /**
     * @param array{
     *   body: string,
     *   title?: ?string,
     *   url?: ?string,
     *   imageUrl?: ?string,
     *   data?: ?array<string, mixed>,
     *   badge?: (
     *    int
     *   |value-of<MessagePushBadgeOne>
     * )|null,
     *   collapseId?: ?string,
     *   ttlSeconds?: ?float,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->title = $values['title'] ?? null;
        $this->body = $values['body'];
        $this->url = $values['url'] ?? null;
        $this->imageUrl = $values['imageUrl'] ?? null;
        $this->data = $values['data'] ?? null;
        $this->badge = $values['badge'] ?? null;
        $this->collapseId = $values['collapseId'] ?? null;
        $this->ttlSeconds = $values['ttlSeconds'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
