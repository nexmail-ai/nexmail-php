<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class KnowledgeEntry extends JsonSerializableType
{
    /**
     * @var ?string $id
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?value-of<KnowledgeEntryType> $type What kind of statement this is: fact, rule, preference, claim, audience, value_prop, or dont (something the brand never says or does).
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @var ?string $statement
     */
    #[JsonProperty('statement')]
    public ?string $statement;

    /**
     * @var ?value-of<KnowledgeEntryStatus> $status active entries are used when designing. proposed entries were learned by nexmail and wait for review in the app; rejected, stale and superseded entries are not used.
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?string $source Where the entry came from, e.g. manual, document, feedback.
     */
    #[JsonProperty('source')]
    public ?string $source;

    /**
     * @var ?array<string> $tags
     */
    #[JsonProperty('tags'), ArrayType(['string'])]
    public ?array $tags;

    /**
     * @var ?array<string> $channels Channels the entry applies to. ['*'] (the default) means every channel; otherwise e.g. ['email'].
     */
    #[JsonProperty('channels'), ArrayType(['string'])]
    public ?array $channels;

    /**
     * @var ?string $createdAt
     */
    #[JsonProperty('createdAt')]
    public ?string $createdAt;

    /**
     * @var ?string $updatedAt
     */
    #[JsonProperty('updatedAt')]
    public ?string $updatedAt;

    /**
     * @param array{
     *   id?: ?string,
     *   type?: ?value-of<KnowledgeEntryType>,
     *   statement?: ?string,
     *   status?: ?value-of<KnowledgeEntryStatus>,
     *   source?: ?string,
     *   tags?: ?array<string>,
     *   channels?: ?array<string>,
     *   createdAt?: ?string,
     *   updatedAt?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->type = $values['type'] ?? null;
        $this->statement = $values['statement'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->source = $values['source'] ?? null;
        $this->tags = $values['tags'] ?? null;
        $this->channels = $values['channels'] ?? null;
        $this->createdAt = $values['createdAt'] ?? null;
        $this->updatedAt = $values['updatedAt'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
