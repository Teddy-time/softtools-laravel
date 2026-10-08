<?php

namespace SoftTools\Blog\Support;

use Illuminate\Support\Str;
use League\CommonMark\Normalizer\TextNormalizerInterface;

/**
 * Heading anchors use the same slugs as the rest of the app (Str::slug).
 */
class SlugNormalizer implements TextNormalizerInterface
{
    public function normalize(string $text, array $context = []): string
    {
        return Str::slug($text) ?: 'section';
    }
}
