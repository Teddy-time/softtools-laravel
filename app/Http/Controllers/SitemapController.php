<?php

namespace App\Http\Controllers;

use App\Support\Navigation;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;
use SoftTools\Blog\Blog;
use Throwable;

class SitemapController extends Controller
{
    public function __construct(protected Navigation $navigation) {}

    public function __invoke(): Response
    {
        $baseUrl = rtrim(config('app.url'), '/');
        $urls = [];

        // Pages listed in config('seo.sitemap.pages'), as route name => options.
        foreach ((array) config('seo.sitemap.pages', []) as $name => $page) {
            if (! $this->navigation->routeIsAvailable((string) $name)) {
                continue;
            }

            $urls[] = $this->entry($baseUrl.route($name, [], false), (array) $page);
        }

        if (Route::has('platform')) {
            $page = (array) config('seo.sitemap.platforms', []);

            foreach (array_keys(config('platforms', [])) as $platform) {
                $urls[] = $this->entry($baseUrl.route('platform', $platform, false), $page, config_path('platforms.php'));
            }
        }

        if (config('blog.enabled') && Route::has('blog.index')) {
            // The site's pages stay listed even if the blog's tables are unavailable.
            foreach (rescue(fn () => app(Blog::class)->sitemapUrls(), []) as $blogUrl) {
                $urls[] = [
                    'loc' => $blogUrl['loc'],
                    'lastmod' => $blogUrl['lastmod'] ? substr($blogUrl['lastmod'], 0, 10) : null,
                    'priority' => '0.6',
                    'changefreq' => 'weekly',
                ];
            }
        }

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    /**
     * @param  array{view?: string, priority?: string, changefreq?: string}  $page
     * @return array{loc: string, lastmod: ?string, priority: string, changefreq: string}
     */
    private function entry(string $loc, array $page, ?string $extraFile = null): array
    {
        $files = array_filter(
            [$this->viewPath($page['view'] ?? null), $extraFile],
            fn (?string $file) => $file !== null && is_file($file),
        );

        $lastModified = $files ? max(array_map('filemtime', $files)) : null;

        return [
            'loc' => $loc,
            'lastmod' => $lastModified ? date('Y-m-d', $lastModified) : null,
            'priority' => (string) ($page['priority'] ?? '0.5'),
            'changefreq' => (string) ($page['changefreq'] ?? 'monthly'),
        ];
    }

    /**
     * The file a view renders from, the site's theme copy when it has one.
     */
    private function viewPath(?string $view): ?string
    {
        if (blank($view)) {
            return null;
        }

        try {
            return view()->getFinder()->find($view);
        } catch (Throwable) {
            return null;
        }
    }
}
