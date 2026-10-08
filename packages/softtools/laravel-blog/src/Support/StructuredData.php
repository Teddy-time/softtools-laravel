<?php

namespace SoftTools\Blog\Support;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use SoftTools\Blog\Models\Author;
use SoftTools\Blog\Models\Post;

/**
 * Builds schema.org JSON-LD nodes for blog pages.
 */
class StructuredData
{
    public function __construct(protected Layout $layout) {}

    /**
     * @return list<array<string, mixed>>
     */
    public function post(Post $post, string $url): array
    {
        $crumbs = [$this->blogCrumb()];

        if ($post->category?->url()) {
            $crumbs[] = [$post->category->name, $post->category->url()];
        }

        $crumbs[] = [$post->title, $url];

        $nodes = [
            $this->filter([
                '@type' => 'BlogPosting',
                '@id' => $url.'#article',
                'headline' => Str::limit($post->title, 110),
                'description' => $post->seoDescription(),
                'url' => $url,
                'mainEntityOfPage' => $url,
                'image' => $post->featuredImageUrl() ? [url($post->featuredImageUrl())] : null,
                'datePublished' => $post->published_at?->toAtomString(),
                'dateModified' => $post->updated_at?->max($post->published_at)->toAtomString(),
                'author' => $post->author ? $this->person($post->author) : $this->publisher(),
                'publisher' => $this->publisher(),
                'articleSection' => $post->category?->name,
                'keywords' => $post->tags->pluck('name')->implode(', ') ?: null,
                'wordCount' => str_word_count(strip_tags($post->html())),
                'inLanguage' => $this->language(),
            ]),
            $this->breadcrumbs($crumbs),
        ];

        if ($faq = $post->faqItems()) {
            $nodes[] = [
                '@type' => 'FAQPage',
                'mainEntity' => array_map(fn (array $item) => [
                    '@type' => 'Question',
                    'name' => $item['question'],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['answer']],
                ], $faq),
            ];
        }

        return $nodes;
    }

    /**
     * The blog home page: the Blog itself and the posts on this page.
     *
     * @return list<array<string, mixed>>
     */
    public function blog(LengthAwarePaginator $posts, string $url, ?string $description): array
    {
        return [
            $this->filter([
                '@type' => 'Blog',
                '@id' => route('blog.index').'#blog',
                'name' => (string) config('blog.index.title', 'Blog'),
                'url' => $url,
                'description' => $description,
                'publisher' => $this->publisher(),
                'inLanguage' => $this->language(),
                'blogPost' => collect($posts->items())->map(fn (Post $post) => $this->filter([
                    '@type' => 'BlogPosting',
                    'headline' => Str::limit($post->title, 110),
                    'url' => $post->canonical_url ?: $post->url(),
                    'datePublished' => $post->published_at?->toAtomString(),
                ]))->all() ?: null,
            ]),
            $this->breadcrumbs([$this->blogCrumb()]),
        ];
    }

    /**
     * A category or tag archive.
     *
     * @return list<array<string, mixed>>
     */
    public function collection(string $name, string $url, ?string $description): array
    {
        return [
            $this->filter([
                '@type' => 'CollectionPage',
                'name' => $name,
                'url' => $url,
                'description' => $description,
                'isPartOf' => ['@id' => route('blog.index').'#blog'],
                'inLanguage' => $this->language(),
            ]),
            $this->breadcrumbs([$this->blogCrumb(), [$name, $url]]),
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function profile(Author $author, string $url): array
    {
        return [
            $this->filter([
                '@type' => 'ProfilePage',
                'url' => $url,
                'mainEntity' => $this->person($author),
            ]),
            $this->breadcrumbs([$this->blogCrumb(), [$author->name, $url]]),
        ];
    }

    /**
     * @param  list<array<string, mixed>>  $nodes
     */
    public static function encode(array $nodes): string
    {
        // JSON_HEX_TAG keeps "</script>" in user content from closing the tag.
        return (string) json_encode(
            ['@context' => 'https://schema.org', '@graph' => $nodes],
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP,
        );
    }

    /**
     * @param  list<array{0: string, 1: string}>  $items  [name, URL] pairs after the home page
     * @return array<string, mixed>
     */
    protected function breadcrumbs(array $items): array
    {
        $items = [[__('blog::blog.home'), url('/')], ...$items];

        return [
            '@type' => 'BreadcrumbList',
            'itemListElement' => array_map(fn (array $item, int $index) => [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $item[0],
                'item' => $item[1],
            ], $items, array_keys($items)),
        ];
    }

    /**
     * @return array{0: string, 1: string}
     */
    protected function blogCrumb(): array
    {
        return [(string) config('blog.index.title', 'Blog'), route('blog.index')];
    }

    /**
     * @return array<string, mixed>
     */
    protected function person(Author $author): array
    {
        return $this->filter([
            '@type' => 'Person',
            'name' => $author->name,
            'url' => $author->url(),
            'jobTitle' => $author->job_title,
            'image' => $author->avatarUrl() ? url($author->avatarUrl()) : null,
            'sameAs' => $author->profileUrls() ?: null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    protected function publisher(): array
    {
        $logo = config('blog.site.logo');

        return $this->filter([
            '@type' => 'Organization',
            'name' => $this->layout->siteName(),
            'url' => url('/'),
            'logo' => $logo ? ['@type' => 'ImageObject', 'url' => url($logo)] : null,
        ]);
    }

    protected function language(): string
    {
        return str_replace('_', '-', app()->getLocale());
    }

    /**
     * @param  array<string, mixed>  $node
     * @return array<string, mixed>
     */
    protected function filter(array $node): array
    {
        return array_filter($node, fn ($value) => $value !== null && $value !== '' && $value !== []);
    }
}
