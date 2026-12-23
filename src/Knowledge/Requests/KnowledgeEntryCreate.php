<?php

namespace Nexmail\Knowledge\Requests;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Knowledge\Types\KnowledgeEntryCreateType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class KnowledgeEntryCreate extends JsonSerializableType
{
    /**
     * @var value-of<KnowledgeEntryCreateType> $type What kind of statement this is: fact, rule, preference, claim, audience, value_prop, or dont (something the brand never says or does).
     */
    #[JsonProperty('type')]
    public string $type;

    /**
     * @var string $statement
     */
    #[JsonProperty('statement')]
    public string $statement;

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
     * @param array{
     *   type: value-of<KnowledgeEntryCreateType>,
     *   statement: string,
     *   tags?: ?array<string>,
     *   channels?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->type = $values['type'];
        $this->statement = $values['statement'];
        $this->tags = $values['tags'] ?? null;
        $this->channels = $values['channels'] ?? null;
    }
}
