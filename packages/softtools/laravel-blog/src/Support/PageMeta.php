<?php

namespace SoftTools\Blog\Support;

/**
 * Everything a blog page tells the surrounding layout: what goes in <title>,
 * the meta description, social previews and so on.
 */
final class PageMeta
{
    /**
     * @param  list<string>  $tags
     * @param  list<array<string, mixed>>  $schema  JSON-LD nodes for the page's @graph
     */
    public function __construct(
        public readonly string $title,
        public readonly ?string $description = null,
        public readonly ?string $canonical = null,
        public readonly ?string $image = null,
        public readonly ?string $imageAlt = null,
        public readonly string $type = 'website',
        public readonly string $robots = 'index,follow',
        public readonly ?string $publishedTime = null,
        public readonly ?string $modifiedTime = null,
        public readonly ?string $section = null,
        public readonly array $tags = [],
        public readonly array $schema = [],
    ) {}

    public function isArticle(): bool
    {
        return $this->type === 'article';
    }
}
