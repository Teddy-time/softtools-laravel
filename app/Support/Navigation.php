<?php

namespace App\Support;

use Illuminate\Routing\Exceptions\UrlGenerationException;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use SoftTools\Blog\Http\Middleware\EnsureBlogIsEnabled;

/**
 * The current site's header and footer menus (config/navigation.php, which a
 * site can override), resolved to links. Links to pages the site does not
 * have are dropped, so no page links to a 404.
 *
 * A resolved link is ['label' => ..., 'url' => ..., 'external' => bool,
 * 'download' => ?string].
 */
class Navigation
{
    /**
     * @return list<array{label: string, url: string, external: bool, download: ?string}>
     */
    public function header(): array
    {
        return $this->links((array) config('navigation.header', []));
    }

    /**
     * @return ?array{label: string, url: string, external: bool, download: ?string}
     */
    public function cta(): ?array
    {
        $cta = config('navigation.cta');

        return is_array($cta) ? $this->link($cta) : null;
    }

    public function tagline(): ?string
    {
        $tagline = trim((string) config('navigation.tagline', ''));

        return $tagline !== '' ? $tagline : null;
    }

    /**
     * Footer columns that have at least one link.
     *
     * @return list<array{title: string, links: list<array{label: string, url: string, external: bool, download: ?string}>}>
     */
    public function footerColumns(): array
    {
        $columns = [];

        foreach ((array) config('navigation.footer', []) as $column) {
            if (! is_array($column)) {
                continue;
            }

            $links = ($column['source'] ?? null) === 'platforms'
                ? $this->links($this->platformLinks())
                : $this->links((array) ($column['links'] ?? []));

            if ($links !== []) {
                $columns[] = ['title' => trim((string) ($column['title'] ?? '')), 'links' => $links];
            }
        }

        return $columns;
    }

    /**
     * Whether a named route exists and its feature (blog, affiliates) is on
     * for the current site.
     */
    public function routeIsAvailable(string $name): bool
    {
        $route = Route::getRoutes()->getByName($name);

        if ($route === null) {
            return false;
        }

        foreach ($route->gatherMiddleware() as $middleware) {
            if (! is_string($middleware)) {
                continue;
            }

            if (str_starts_with($middleware, 'feature:') && ! config(substr($middleware, 8).'.enabled')) {
                return false;
            }

            if ($middleware === EnsureBlogIsEnabled::class && ! config('blog.enabled')) {
                return false;
            }
        }

        return true;
    }

    /**
     * A path, an anchor, or an http(s), mailto: or tel: URL; never javascript: and the like.
     */
    public static function isSafeUrl(string $url): bool
    {
        return (bool) preg_match('#^(https?://|//|/|\#|mailto:|tel:)#i', $url);
    }

    /**
     * Pages a menu link can point to, as route name => label, for the admin.
     *
     * @return array<string, string>
     */
    public static function pageOptions(): array
    {
        $names = [...array_keys((array) config('seo.sitemap.pages', [])), 'blog.index'];
        $options = [];

        foreach (array_unique($names) as $name) {
            $label = $name === 'blog.index' ? 'Blog' : Str::headline($name);
            $options[$name] = Route::has($name) ? $label.' ('.route($name, [], false).')' : $label;
        }

        return $options;
    }

    /**
     * @param  array<mixed>  $items
     * @return list<array{label: string, url: string, external: bool, download: ?string}>
     */
    protected function links(array $items): array
    {
        return array_values(array_filter(array_map($this->link(...), $items)));
    }

    /**
     * @return ?array{label: string, url: string, external: bool, download: ?string}
     */
    protected function link(mixed $item): ?array
    {
        if (! is_array($item)) {
            return null;
        }

        $label = trim((string) ($item['label'] ?? ''));

        if ($label === '') {
            return null;
        }

        $external = false;

        if (filled($item['route'] ?? null)) {
            $name = (string) $item['route'];

            if (! $this->routeIsAvailable($name)) {
                return null;
            }

            try {
                $url = route($name, (array) ($item['params'] ?? []));
            } catch (UrlGenerationException) {
                return null;
            }
        } elseif (filled($item['url'] ?? null)) {
            $url = trim((string) $item['url']);

            if (! self::isSafeUrl($url)) {
                return null;
            }

            $siteUrl = rtrim(url('/'), '/');
            $external = (bool) preg_match('#^(https?:)?//#i', $url)
                && $url !== $siteUrl
                && ! str_starts_with($url, $siteUrl.'/');
        } else {
            return null;
        }

        $download = $item['download'] ?? null;

        if ($download === true) {
            $download = basename((string) parse_url($url, PHP_URL_PATH)) ?: null;
        } elseif (! is_string($download) || trim($download) === '') {
            $download = null;
        }

        return ['label' => $label, 'url' => $url, 'external' => $external, 'download' => $download];
    }

    /**
     * @return list<array{label: string, route: string, params: list<string>}>
     */
    protected function platformLinks(): array
    {
        $links = [];

        foreach ((array) config('platforms', []) as $key => $platform) {
            $links[] = [
                'label' => ($platform['name'] ?? Str::headline((string) $key)).' Folders',
                'route' => 'platform',
                'params' => [(string) $key],
            ];
        }

        return $links;
    }
}
