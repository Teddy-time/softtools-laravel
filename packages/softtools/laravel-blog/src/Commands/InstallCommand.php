<?php

namespace SoftTools\Blog\Commands;

use Filament\Facades\Filament;
use Filament\Panel;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Route;
use SoftTools\Blog\Blog;
use SoftTools\Blog\Filament\BlogPlugin;

class InstallCommand extends Command
{
    protected $signature = 'blog:install
        {--force : Overwrite an existing config/blog.php}';

    protected $description = 'Publish the blog config and stylesheet, run migrations and link public storage';

    public function handle(Blog $blog): int
    {
        if (is_file(config_path('blog.php')) && ! $this->option('force')) {
            $this->components->twoColumnDetail('config/blog.php', 'kept (use --force to overwrite)');
        } else {
            $this->components->task('Publishing config/blog.php', fn () => $this->callSilently('vendor:publish', [
                '--tag' => 'blog-config',
                '--force' => true,
            ]) === self::SUCCESS);
        }

        $this->components->task('Publishing public/vendor/blog/blog.css', fn () => $this->callSilently('vendor:publish', [
            '--tag' => 'blog-assets',
            '--force' => true,
        ]) === self::SUCCESS);

        if ($this->confirm('Run pending database migrations now?', true)) {
            $this->call('migrate', ['--force' => true]);
        }

        if ($blog->disk() === 'public' && ! file_exists(public_path('storage'))
            && $this->confirm('Link public/storage so uploaded images are reachable?', true)) {
            $this->call('storage:link');
        }

        $this->nextSteps();

        return self::SUCCESS;
    }

    protected function nextSteps(): void
    {
        $steps = [];

        if (! config('blog.enabled')) {
            $steps[] = 'Turn the blog on: set BLOG_ENABLED=true in .env (run "php artisan config:clear" if your config is cached).';
        }

        $hasPlugin = collect(Filament::getPanels())->contains(fn (Panel $panel) => $panel->hasPlugin(BlogPlugin::ID));

        if (! $hasPlugin) {
            $steps[] = 'Add the plugin to your Filament admin panel provider: ->plugin(\\SoftTools\\Blog\\Filament\\BlogPlugin::make())';
        }

        if (blank(config('blog.layout.view'))) {
            $steps[] = 'Blog pages use the standalone layout. To use your site\'s layout, set "layout.view" and its sections in config/blog.php.';
        }

        $steps[] = 'Keep the stylesheet current after updates: add "@php artisan vendor:publish --tag=blog-assets --force" to "post-autoload-dump" in composer.json.';

        $this->components->info(match (true) {
            Route::has('blog.index') => 'Blog installed at '.route('blog.index', absolute: false).'. Next steps:',
            ! config('blog.enabled') => 'Blog installed (switched off). Next steps:',
            default => 'Blog installed (public routes are disabled). Next steps:',
        });
        $this->components->bulletList($steps);
    }
}
