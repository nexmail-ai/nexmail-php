<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;
use DateTime;
use Nexmail\Core\Types\Date;

class Message extends JsonSerializableType
{
    /**
     * @var ?string $id
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $sendId The send it was part of
     */
    #[JsonProperty('sendId')]
    public ?string $sendId;

    /**
     * @var ?value-of<MessageChannel> $channel
     */
    #[JsonProperty('channel')]
    public ?string $channel;

    /**
     * @var ?value-of<MessageStatus> $status How far the message got. Opens and clicks are the timestamps below.
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?string $to
     */
    #[JsonProperty('to')]
    public ?string $to;

    /**
     * @var ?string $userId
     */
    #[JsonProperty('userId')]
    public ?string $userId;

    /**
     * @var ?string $templateId
     */
    #[JsonProperty('templateId')]
    public ?string $templateId;

    /**
     * @var ?string $subject As it was sent. Null until then when it is the template's. For a push, its title.
     */
    #[JsonProperty('subject')]
    public ?string $subject;

    /**
     * @var ?array<string, string> $tags
     */
    #[JsonProperty('tags'), ArrayType(['string' => 'string'])]
    public ?array $tags;

    /**
     * @var ?MessageError $error
     */
    #[JsonProperty('error')]
    public ?MessageError $error;

    /**
     * @var ?array<MessageDevice> $devices A push: each phone it went to. Null for email, and before it is sent.
     */
    #[JsonProperty('devices'), ArrayType([MessageDevice::class])]
    public ?array $devices;

    /**
     * @var ?DateTime $createdAt
     */
    #[JsonProperty('createdAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $createdAt;

    /**
     * @var ?DateTime $sentAt
     */
    #[JsonProperty('sentAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $sentAt;

    /**
     * @var ?DateTime $deliveredAt
     */
    #[JsonProperty('deliveredAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $deliveredAt;

    /**
     * @var ?DateTime $firstOpenedAt The first open by a person; opens by mail servers are left out
     */
    #[JsonProperty('firstOpenedAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $firstOpenedAt;

    /**
     * @var ?DateTime $firstClickedAt The first click by a person; link scanners are left out
     */
    #[JsonProperty('firstClickedAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $firstClickedAt;

    /**
     * @param array{
     *   id?: ?string,
     *   sendId?: ?string,
     *   channel?: ?value-of<MessageChannel>,
     *   status?: ?value-of<MessageStatus>,
     *   to?: ?string,
     *   userId?: ?string,
     *   templateId?: ?string,
     *   subject?: ?string,
     *   tags?: ?array<string, string>,
     *   error?: ?MessageError,
     *   devices?: ?array<MessageDevice>,
     *   createdAt?: ?DateTime,
     *   sentAt?: ?DateTime,
     *   deliveredAt?: ?DateTime,
     *   firstOpenedAt?: ?DateTime,
     *   firstClickedAt?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->sendId = $values['sendId'] ?? null;
        $this->channel = $values['channel'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->to = $values['to'] ?? null;
        $this->userId = $values['userId'] ?? null;
        $this->templateId = $values['templateId'] ?? null;
        $this->subject = $values['subject'] ?? null;
        $this->tags = $values['tags'] ?? null;
        $this->error = $values['error'] ?? null;
        $this->devices = $values['devices'] ?? null;
        $this->createdAt = $values['createdAt'] ?? null;
        $this->sentAt = $values['sentAt'] ?? null;
        $this->deliveredAt = $values['deliveredAt'] ?? null;
        $this->firstOpenedAt = $values['firstOpenedAt'] ?? null;
        $this->firstClickedAt = $values['firstClickedAt'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
