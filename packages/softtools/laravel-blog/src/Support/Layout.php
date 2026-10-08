<?php

namespace SoftTools\Blog\Support;

/**
 * Decides how blog pages sit inside a site: in the package's own standalone
 * layout, or inside the host app's layout via a map of its section names.
 */
class Layout
{
    public const STANDALONE_VIEW = 'blog::layouts.app';

    /**
     * Which host section receives which page value when using a host layout.
     */
    private const DEFAULT_SECTIONS = [
        'title' => 'title',
        'description' => 'description',
        'canonical' => null,
        'image' => null,
        'image_alt' => null,
        'type' => null,
        'robots' => null,
    ];

    public function view(): string
    {
        return $this->isStandalone() ? self::STANDALONE_VIEW : (string) config('blog.layout.view');
    }

    public function isStandalone(): bool
    {
        return blank(config('blog.layout.view'));
    }

    public function contentSection(): string
    {
        return (string) config('blog.layout.content_section', 'content');
    }

    public function headStack(): string
    {
        return (string) config('blog.layout.head_stack', 'head');
    }

    /**
     * The stack JSON-LD structured data is pushed to.
     */
    public function schemaStack(): string
    {
        return (string) (config('blog.layout.schema_stack') ?: $this->headStack());
    }

    /**
     * Whether the blog prints its own description, canonical, Open Graph and
     * Twitter tags: always when standalone, or when the host layout has none.
     */
    public function rendersMetaTags(): bool
    {
        return $this->isStandalone() || config('blog.layout.meta', 'sections') === 'package';
    }

    public function header(): ?string
    {
        return config('blog.layout.header') ?: null;
    }

    public function footer(): ?string
    {
        return config('blog.layout.footer') ?: null;
    }

    public function siteName(): string
    {
        return (string) (config('blog.site.name') ?: config('app.name'));
    }

    /**
     * Host section name => value, for the values the host layout wants.
     *
     * @return array<string, string>
     */
    public function hostSections(PageMeta $meta): array
    {
        if ($this->isStandalone()) {
            return [];
        }

        $values = [
            'title' => $meta->title,
            'description' => $meta->description,
            'canonical' => $meta->canonical,
            'image' => $meta->image,
            'image_alt' => $meta->imageAlt,
            'type' => $meta->type,
            'robots' => $meta->robots,
        ];

        $sections = [];

        foreach (array_replace(self::DEFAULT_SECTIONS, (array) config('blog.layout.sections', [])) as $key => $section) {
            if (filled($section) && filled($values[$key] ?? null)) {
                $sections[$section] = (string) $values[$key];
            }
        }

        return $sections;
    }

    /**
     * URL of the published stylesheet, or null to inline the package copy.
     */
    public function stylesheetUrl(): ?string
    {
        $published = public_path('vendor/blog/blog.css');

        return is_file($published) ? asset('vendor/blog/blog.css').'?v='.filemtime($published) : null;
    }

    public function inlineStylesheet(): string
    {
        return (string) file_get_contents(self::stylesheetPath());
    }

    public static function stylesheetPath(): string
    {
        return dirname(__DIR__, 2).'/resources/dist/blog.css';
    }

    /**
     * CSS variable overrides from config('blog.theme'), e.g. ['accent' => '#5d87ff'].
     */
    public function themeStyle(): ?string
    {
        $declarations = collect((array) config('blog.theme', []))
            ->filter(fn ($value, $name) => is_string($name) && preg_match('/^[a-z0-9-]+$/', $name) && is_scalar($value) && $value !== '')
            ->map(fn ($value, string $name) => '--blog-'.$name.':'.preg_replace('/[;{}<>\\\\]/', '', (string) $value))
            ->implode(';');

        return $declarations === '' ? null : '.blog{'.$declarations.'}';
    }
}
