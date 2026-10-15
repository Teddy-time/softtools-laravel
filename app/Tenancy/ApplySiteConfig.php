<?php

namespace App\Tenancy;

use App\Models\Site;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\Facades\URL;
use Illuminate\View\FileViewFinder;

/**
 * Makes the app behave as one site: its config overrides replace the .env
 * values, its theme's views win over the shared ones, and the blog and
 * affiliates packages stamp and scope rows with its id. Everything is put
 * back when the site is switched off.
 */
class ApplySiteConfig
{
    /** @var array<string, mixed> Config values the current site replaced. */
    protected array $original = [];

    /** @var list<string>|null View paths before the theme was added. */
    protected ?array $originalViewPaths = null;

    protected bool $forcedRootUrl = false;

    public function __construct(protected Application $app) {}

    public function apply(Site $site): void
    {
        $this->revert();

        $values = $this->valuesFor($site);

        foreach ($values as $key => $value) {
            $this->original[$key] = config($key);
        }

        config($values);

        if (isset($values['app.url'])) {
            URL::forceRootUrl(rtrim((string) $values['app.url'], '/'));
            $this->forcedRootUrl = true;
        }

        $this->useTheme($site->theme);
        $this->forgetResolvedServices();
    }

    public function revert(): void
    {
        if ($this->original !== []) {
            config($this->original);
            $this->original = [];
        }

        if ($this->forcedRootUrl) {
            URL::forceRootUrl(null);
            $this->forcedRootUrl = false;
        }

        if ($this->originalViewPaths !== null) {
            $finder = $this->viewFinder();
            $finder?->setPaths($this->originalViewPaths);
            $finder?->flush();
            $this->originalViewPaths = null;
        }

        $this->forgetResolvedServices();
    }

    /**
     * @return array<string, mixed>
     */
    protected function valuesFor(Site $site): array
    {
        $overrides = $site->configOverrides();
        $id = (string) $site->getKey();

        $values = [
            'blog.site_id' => $id,
            'affiliates.site_id' => $id,
        ];

        // Existing uploads of the default site stay where they are.
        if (! $site->isDefault()) {
            $values['blog.directory'] = trim((string) config('blog.directory', 'blog'), '/').'/'.$id;
        }

        if (isset($overrides['app.url']) && ! isset($overrides['filesystems.disks.public.url'])) {
            $values['filesystems.disks.public.url'] = rtrim((string) $overrides['app.url'], '/').'/storage';
        }

        return [...$values, ...$overrides];
    }

    protected function useTheme(?string $theme): void
    {
        if (blank($theme) || ! preg_match('/^[a-z0-9_-]+$/i', (string) $theme)) {
            return;
        }

        $path = resource_path('views/sites/'.$theme);
        $finder = $this->viewFinder();

        if (! $finder || ! is_dir($path)) {
            return;
        }

        $this->originalViewPaths = $finder->getPaths();
        $finder->prependLocation($path);
        $finder->flush();
    }

    protected function viewFinder(): ?FileViewFinder
    {
        $finder = $this->app['view']->getFinder();

        return $finder instanceof FileViewFinder ? $finder : null;
    }

    /**
     * Disks and mailers read their config once, when first used.
     */
    protected function forgetResolvedServices(): void
    {
        if ($this->app->resolved('filesystem')) {
            $this->app['filesystem']->forgetDisk(array_keys((array) config('filesystems.disks', [])));
        }

        if ($this->app->resolved('mail.manager')) {
            $this->app['mail.manager']->forgetMailers();
        }
    }
}
