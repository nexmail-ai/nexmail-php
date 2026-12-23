<?php

namespace Nexmail\Knowledge\Requests;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Knowledge\Types\KnowledgeEntryUpdateType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class KnowledgeEntryUpdate extends JsonSerializableType
{
    /**
     * @var ?value-of<KnowledgeEntryUpdateType> $type What kind of statement this is: fact, rule, preference, claim, audience, value_prop, or dont (something the brand never says or does).
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @var ?string $statement
     */
    #[JsonProperty('statement')]
    public ?string $statement;

    /**
     * @var ?array<string> $tags Replaces the tag list.
     */
    #[JsonProperty('tags'), ArrayType(['string'])]
    public ?array $tags;

    /**
     * @var ?array<string> $channels Replaces the channel list. Channels the entry applies to. ['*'] (the default) means every channel; otherwise e.g. ['email'].
     */
    #[JsonProperty('channels'), ArrayType(['string'])]
    public ?array $channels;

    /**
     * @param array{
     *   type?: ?value-of<KnowledgeEntryUpdateType>,
     *   statement?: ?string,
     *   tags?: ?array<string>,
     *   channels?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->type = $values['type'] ?? null;
        $this->statement = $values['statement'] ?? null;
        $this->tags = $values['tags'] ?? null;
        $this->channels = $values['channels'] ?? null;
    }
}
