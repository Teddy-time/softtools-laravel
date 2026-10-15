<?php

namespace SoftTools\Blog\Support;

use League\CommonMark\Environment\Environment;
use League\CommonMark\Extension\CommonMark\CommonMarkCoreExtension;
use League\CommonMark\Extension\ExternalLink\ExternalLinkExtension;
use League\CommonMark\Extension\GithubFlavoredMarkdownExtension;
use League\CommonMark\Extension\HeadingPermalink\HeadingPermalinkExtension;
use League\CommonMark\MarkdownConverter;

/**
 * Renders post bodies. Raw HTML is stripped and unsafe links are dropped, so
 * Markdown written in the admin can never inject scripts into public pages.
 */
class Markdown
{
    private ?MarkdownConverter $converter = null;

    /** Host the converter treats as internal; rebuilt when app.url changes (another site). */
    private ?string $converterHost = null;

    public function toHtml(string $markdown): string
    {
        $html = (string) $this->converter()->convert($markdown);

        return $this->lazyLoadImages($html);
    }

    /**
     * H2 and H3 headings of rendered HTML, for a table of contents.
     *
     * @return list<array{level: int, id: string, text: string}>
     */
    public function headings(string $html): array
    {
        preg_match_all('/<h([23])\b[^>]*\bid="([^"]+)"[^>]*>(.*?)<\/h\1>/is', $html, $matches, PREG_SET_ORDER);

        return array_map(fn (array $match) => [
            'level' => (int) $match[1],
            'id' => $match[2],
            'text' => html_entity_decode(trim(strip_tags($match[3])), ENT_QUOTES | ENT_HTML5),
        ], $matches);
    }

    private function lazyLoadImages(string $html): string
    {
        return (string) preg_replace_callback('/<img\b[^>]*>/i', function (array $match) {
            $tag = $match[0];

            foreach (['loading' => 'lazy', 'decoding' => 'async'] as $attribute => $value) {
                if (! preg_match('/\s'.$attribute.'=/i', $tag)) {
                    $tag = preg_replace('/^<img\b/i', '<img '.$attribute.'="'.$value.'"', $tag);
                }
            }

            return $tag;
        }, $html);
    }

    private function converter(): MarkdownConverter
    {
        $host = parse_url((string) config('app.url'), PHP_URL_HOST) ?: null;

        if ($this->converter && $this->converterHost === $host) {
            return $this->converter;
        }

        $this->converterHost = $host;

        $environment = new Environment([
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
            'max_nesting_level' => 50,
            'slug_normalizer' => [
                'instance' => new SlugNormalizer,
            ],
            'heading_permalink' => [
                'insert' => 'none',
                'apply_id_to_heading' => true,
                'id_prefix' => '',
                'fragment_prefix' => '',
                'min_heading_level' => 2,
                'max_heading_level' => 3,
            ],
            'external_link' => [
                'internal_hosts' => array_filter([$host]),
                'open_in_new_window' => true,
                'noopener' => 'external',
                'noreferrer' => '',
                'nofollow' => '',
            ],
        ]);

        $environment->addExtension(new CommonMarkCoreExtension);
        $environment->addExtension(new GithubFlavoredMarkdownExtension);
        $environment->addExtension(new HeadingPermalinkExtension);
        $environment->addExtension(new ExternalLinkExtension);

        return $this->converter = new MarkdownConverter($environment);
    }
}
