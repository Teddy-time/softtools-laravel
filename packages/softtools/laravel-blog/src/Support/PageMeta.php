<?php

namespace SoftTools\Blog\Support;

/**
 * Everything a blog page tells the surrounding layout: what goes in <title>,
 * the meta description, social previews and so on.
 */
final class PageMeta
{
    public function __construct(
        public readonly string $title,
        public readonly ?string $description = null,
        public readonly ?string $canonical = null,
        public readonly ?string $image = null,
        public readonly ?string $imageAlt = null,
        public readonly string $type = 'website',
        public readonly string $robots = 'index,follow',
    ) {}
}
