<?php

namespace SoftTools\Blog\Filament;

use Closure;
use Filament\Contracts\Plugin;
use Filament\Facades\Filament;
use Filament\Panel;
use Illuminate\Contracts\Auth\Authenticatable;
use SoftTools\Blog\Filament\Resources\Authors\AuthorResource;
use SoftTools\Blog\Filament\Resources\Categories\CategoryResource;
use SoftTools\Blog\Filament\Resources\Posts\PostResource;
use SoftTools\Blog\Filament\Resources\Tags\TagResource;
use SoftTools\Blog\Http\Middleware\EnsureBlogIsEnabled;
use SoftTools\Blog\Models\Post;

/**
 * Adds blog management to a host app's Filament panel:
 *
 *     $panel->plugin(BlogPlugin::make())
 *
 * Everyone who can use the panel can manage the blog unless a stricter
 * check is given with ->authorize(fn ($user) => ...).
 */
class BlogPlugin implements Plugin
{
    public const ID = 'softtools-blog';

    protected string $navigationGroup = 'Blog';

    protected ?Closure $authorizeUsing = null;

    public static function make(): static
    {
        return app(static::class);
    }

    public static function current(): ?static
    {
        $panel = Filament::getCurrentPanel();

        /** @var static|null */
        return $panel?->hasPlugin(self::ID) ? $panel->getPlugin(self::ID) : null;
    }

    public function getId(): string
    {
        return self::ID;
    }

    public function navigationGroup(string $group): static
    {
        $this->navigationGroup = $group;

        return $this;
    }

    public function getNavigationGroup(): string
    {
        return $this->navigationGroup;
    }

    /**
     * @param  Closure(?Authenticatable): bool  $callback
     */
    public function authorize(Closure $callback): static
    {
        $this->authorizeUsing = $callback;

        return $this;
    }

    public function isAuthorized(?Authenticatable $user): bool
    {
        return $this->authorizeUsing === null || (bool) ($this->authorizeUsing)($user);
    }

    /**
     * The admin edit screen for a post, from outside the panel (e.g. a preview page).
     */
    public static function editPostUrl(Post $post): ?string
    {
        $panel = collect(Filament::getPanels())->first(fn (Panel $panel) => $panel->hasPlugin(self::ID));

        return $panel ? PostResource::getUrl('edit', ['record' => $post], panel: $panel->getId()) : null;
    }

    public function register(Panel $panel): void
    {
        // Always registered; while config('blog.enabled') is off the screens
        // are hidden and 404, checked per request so it can differ per site.
        $panel->middleware([EnsureBlogIsEnabled::class]);

        $panel->resources([
            PostResource::class,
            CategoryResource::class,
            TagResource::class,
            AuthorResource::class,
        ]);
    }

    public function boot(Panel $panel): void {}
}
