<?php

namespace Nexmail\Media\Requests;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class ImportMedia extends JsonSerializableType
{
    /**
     * @var string $url Publicly reachable URL of the image to import. Fetched server-side.
     */
    #[JsonProperty('url')]
    public string $url;

    /**
     * @var ?string $title Display title for the asset
     */
    #[JsonProperty('title')]
    public ?string $title;

    /**
     * @var ?string $category Library category, e.g. product, lifestyle, logo. Defaults to lifestyle.
     */
    #[JsonProperty('category')]
    public ?string $category;

    /**
     * @var ?array<string> $tags Tags to attach
     */
    #[JsonProperty('tags'), ArrayType(['string'])]
    public ?array $tags;

    /**
     * @param array{
     *   url: string,
     *   title?: ?string,
     *   category?: ?string,
     *   tags?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->url = $values['url'];
        $this->title = $values['title'] ?? null;
        $this->category = $values['category'] ?? null;
        $this->tags = $values['tags'] ?? null;
    }
}
