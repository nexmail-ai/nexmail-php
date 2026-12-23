<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\Union;
use Nexmail\Core\Types\ArrayType;

class SendMessage extends JsonSerializableType
{
    /**
     * @var (
     *    MessageTo
     *   |array<MessageTo>
     * ) $to One person, or a list of up to 1,000. Each gets a message of their own and never sees the others; someone named twice gets one.
     */
    #[JsonProperty('to'), Union(MessageTo::class, [MessageTo::class])]
    public MessageTo|array $to;

    /**
     * @var ?MessagePush $push Sent to every phone the person is signed in on. All of it together may be 4 KB, Apple's and Google's limit.
     */
    #[JsonProperty('push')]
    public ?MessagePush $push;

    /**
     * @var ?MessageEmail $email
     */
    #[JsonProperty('email')]
    public ?MessageEmail $email;

    /**
     * @var ?value-of<SendMessageDeliver> $deliver With both push and email. all: each person gets both. first_reachable: the push, and the email only for people with no phone that takes pushes.
     */
    #[JsonProperty('deliver')]
    public ?string $deliver;

    /**
     * @var ?array<string, string> $tags Up to 10 labels of your own, to filter by and to find in webhooks. Names up to 64 characters, values up to 256.
     */
    #[JsonProperty('tags'), ArrayType(['string' => 'string'])]
    public ?array $tags;

    /**
     * @var ?bool $sensitive For login codes and password resets: the content is deleted as soon as the message is sent or fails, and is never shown in nexmail.
     */
    #[JsonProperty('sensitive')]
    public ?bool $sensitive;

    /**
     * @param array{
     *   to: (
     *    MessageTo
     *   |array<MessageTo>
     * ),
     *   push?: ?MessagePush,
     *   email?: ?MessageEmail,
     *   deliver?: ?value-of<SendMessageDeliver>,
     *   tags?: ?array<string, string>,
     *   sensitive?: ?bool,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->to = $values['to'];
        $this->push = $values['push'] ?? null;
        $this->email = $values['email'] ?? null;
        $this->deliver = $values['deliver'] ?? null;
        $this->tags = $values['tags'] ?? null;
        $this->sensitive = $values['sensitive'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
