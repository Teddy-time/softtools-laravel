<?php

namespace App\Support;

use Illuminate\Support\Facades\Route;
use Illuminate\View\Factory;

/**
 * The SEO values of the page being rendered, for the current site. Each value
 * comes from the first of: the site's override for this page
 * (seo.pages.{route}), the page's @section, the site's default, config.
 *
 * Text values (title, description, image alt) are HTML-escaped, as Blade
 * already escapes inline section values; print them with {!! !!}. URLs are not.
 */
class Seo
{
    public function __construct(protected Factory $view) {}

    public static function forView(Factory $view): self
    {
        return new self($view);
    }

    public function baseUrl(): string
    {
        return rtrim((string) config('app.url'), '/');
    }

    public function title(): string
    {
        return $this->override('title') ?? $this->section('title');
    }

    public function fullTitle(): string
    {
        $title = $this->title();
        $siteName = e(config('seo.site_name'));

        return $title !== '' ? $title.' | '.$siteName : $siteName;
    }

    public function description(): string
    {
        return $this->override('description')
            ?? ($this->section('meta_description') ?: e(config('seo.default_description')));
    }

    public function canonical(): string
    {
        $canonical = html_entity_decode($this->section('canonical'), ENT_QUOTES | ENT_HTML5);

        if ($canonical !== '') {
            return $canonical;
        }

        $path = request()->path();

        return $this->baseUrl().'/'.($path === '/' ? '' : $path);
    }

    public function image(): string
    {
        $path = $this->rawOverride('image') ?? ($this->section('og_image') ?: (string) config('seo.default_image'));

        return $this->absoluteUrl($path);
    }

    public function imageAlt(): string
    {
        return $this->override('image_alt')
            ?? ($this->section('og_image_alt') ?: e(config('seo.default_image_alt')));
    }

    public function type(): string
    {
        return $this->section('og_type') ?: 'website';
    }

    public function robots(): string
    {
        if (! $this->indexable()) {
            return 'noindex,nofollow';
        }

        return $this->section('robots') ?: 'index,follow';
    }

    public function indexable(): bool
    {
        return (bool) config('seo.indexable');
    }

    /**
     * Locale in Open Graph form, e.g. en_US.
     */
    public function locale(): string
    {
        return (string) (config('seo.locale') ?: 'en_US');
    }

    /**
     * Language for html lang and structured data, e.g. en.
     */
    public function language(): string
    {
        return strtolower((string) strtok($this->locale(), '_-'));
    }

    public function logo(): string
    {
        return $this->absoluteUrl((string) config('seo.logo'));
    }

    public function absoluteUrl(string $path): string
    {
        return $path === '' || str_starts_with($path, 'http') ? $path : $this->baseUrl().'/'.ltrim($path, '/');
    }

    protected function section(string $name): string
    {
        return trim($this->view->yieldContent($name));
    }

    /**
     * The site's override for this page, HTML-escaped.
     */
    protected function override(string $key): ?string
    {
        $value = $this->rawOverride($key);

        return $value === null ? null : e($value);
    }

    protected function rawOverride(string $key): ?string
    {
        $route = Route::currentRouteName();

        if ($route === null) {
            return null;
        }

        $value = config('seo.pages')[$route][$key] ?? null;

        return is_string($value) && trim($value) !== '' ? trim($value) : null;
    }
}
