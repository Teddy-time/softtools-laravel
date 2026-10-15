<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;
use SoftTools\Blog\Blog;

class SitemapController extends Controller
{
    /**
     * Indexable pages as path => [view, priority, changefreq].
     *
     * @var array<string, array{0: string, 1: string, 2: string}>
     */
    private const PAGES = [
        '/' => ['pages.index', '1.0', 'weekly'],
        '/features' => ['pages.features', '0.9', 'monthly'],
        '/pricing' => ['pages.pricing', '0.9', 'monthly'],
        '/download' => ['pages.download', '0.8', 'monthly'],
        '/faq' => ['pages.faq', '0.7', 'monthly'],
        '/reviews' => ['pages.reviews', '0.6', 'monthly'],
        '/contact' => ['pages.contact', '0.5', 'yearly'],
        '/privacy-policy' => ['pages.privacy-policy', '0.3', 'yearly'],
        '/terms-and-conditions' => ['pages.terms-and-conditions', '0.3', 'yearly'],
        '/refund-policy' => ['pages.refund-policy', '0.3', 'yearly'],
    ];

    public function __invoke(): Response
    {
        $baseUrl = rtrim(config('app.url'), '/');
        $urls = [];

        foreach (self::PAGES as $path => [$view, $priority, $changefreq]) {
            $urls[] = $this->entry($baseUrl.($path === '/' ? '/' : $path), $view, $priority, $changefreq);
        }

        if (config('affiliates.enabled')) {
            $urls[] = $this->entry($baseUrl.'/affiliate-program', 'pages.affiliate-program', '0.4', 'monthly');
        }

        foreach (array_keys(config('platforms', [])) as $platform) {
            $urls[] = $this->entry($baseUrl.'/'.$platform.'-folders', 'pages.platform', '0.9', 'monthly', "platforms.{$platform}");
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
     * @return array{loc: string, lastmod: ?string, priority: string, changefreq: string}
     */
    private function entry(string $loc, string $view, string $priority, string $changefreq, ?string $configKey = null): array
    {
        $files = array_filter([
            resource_path('views/'.str_replace('.', '/', $view).'.blade.php'),
            $configKey ? config_path(explode('.', $configKey)[0].'.php') : null,
        ], fn (?string $file) => $file !== null && is_file($file));

        $lastModified = $files ? max(array_map('filemtime', $files)) : null;

        return [
            'loc' => $loc,
            'lastmod' => $lastModified ? date('Y-m-d', $lastModified) : null,
            'priority' => $priority,
            'changefreq' => $changefreq,
        ];
    }
}
