# softtools/laravel-blog

A portable, SEO-focused Markdown blog for Laravel: posts are written in a Filament admin panel and served on your site under `/blog`.

- **Writing:** Markdown editor with image uploads, excerpt, featured image with alt text, categories (with their own SEO title and description, and a hidden state), tags, and authors (bio, avatar, job title, website and social profiles, optional link to a user account). Per-post FAQ.
- **Publishing:** drafts, scheduled posts and published posts, all driven by the publish date. Bulk publish, schedule and unpublish. Expiring signed preview links for drafts and scheduled posts.
- **Reading:** index, category, tag and author archives, search, reading time, table of contents, related posts, lazy-loaded images, pagination.
- **SEO:** per-post SEO title and description, canonical override, noindex, Open Graph and Twitter tags (including `article:*`), JSON-LD (BlogPosting, BreadcrumbList, FAQPage, Blog, CollectionPage, ProfilePage), self-canonical paginated listings, noindex search pages, RSS feed and sitemap.
- **Portable:** renders standalone or inside your site's layout, styled with plain CSS and CSS variables (no Tailwind needed), and has no foreign keys to your tables.

Markdown is rendered with GitHub-flavoured Markdown. Raw HTML in posts is stripped and unsafe links are removed, so content is safe to render.

## Requirements

PHP 8.4, Laravel 12 or 13, Filament 5 with an admin panel.

## Installation

Add the repository and require the package (path repository shown; a VCS repository works the same way):

```json
"repositories": [
    { "type": "path", "url": "packages/softtools/*", "options": { "symlink": true } }
],
"require": {
    "softtools/laravel-blog": "@dev"
}
```

```bash
composer update softtools/laravel-blog
php artisan blog:install
```

`blog:install` publishes `config/blog.php` and the stylesheet (`public/vendor/blog/blog.css`), asks before running migrations and before linking `public/storage`, and lists anything left to do.

The blog is off until you turn it on in `.env`:

```dotenv
BLOG_ENABLED=true
```

While it is off there are no public pages and no admin screens, but migrations still run and existing posts are kept, so it can be switched on per site at any time. Run `php artisan config:clear` after changing it if your config is cached.

Add the plugin to your admin panel provider. Posts, categories, tags and authors appear under a "Blog" group:

```php
$panel->plugin(\SoftTools\Blog\Filament\BlogPlugin::make());
```

By default everyone who can use the panel can manage the blog. To restrict it, or to rename the navigation group:

```php
BlogPlugin::make()
    ->authorize(fn ($user) => $user?->isEditor())
    ->navigationGroup('Content');
```

Keep the published stylesheet current when the package is updated by adding this to `post-autoload-dump` in `composer.json`:

```json
"@php artisan vendor:publish --tag=blog-assets --force"
```

Without a published stylesheet the CSS is inlined into each page, so the blog still looks right.

## Layout

### Standalone

With `layout.view` left `null`, blog pages are complete HTML documents with their own `<head>`: title, description, canonical, Open Graph, Twitter, `article:*` tags and JSON-LD. Use `layout.header` and `layout.footer` to include your own navigation and footer partials.

### Inside your site's layout

Point `layout.view` at your layout and say which of its sections receive each value. Map a value to `null` when your layout has no section for it. This site's config is an example:

```php
'layout' => [
    'view' => 'layouts.base',
    'content_section' => 'content',   // @yield('content')
    'head_stack' => 'head',           // @stack('head') inside <head>
    'sections' => [
        'title' => 'title',
        'description' => 'meta_description',
        'canonical' => 'canonical',
        'image' => 'og_image',
        'image_alt' => 'og_image_alt',
        'type' => 'og_type',
        'robots' => 'robots',
    ],
    'meta' => 'sections',
    'schema_stack' => 'structured-data',
    'header' => 'partials.nav-dark',
    'footer' => 'partials.footer',
],
```

Section values are HTML-escaped, so print them in your layout with `{!! $__env->yieldContent('title') !!}` or `@yield('title')`, not inside `{{ }}`.

The blog always pushes its stylesheet, theme, RSS `<link>` and `article:*` tags into `head_stack`, and its JSON-LD into `schema_stack` (or `head_stack` when that is `null`).

If your layout prints no SEO tags of its own, set `'meta' => 'package'`. The blog then pushes its own description, robots, canonical, Open Graph and Twitter tags into the head stack, and you only need to map `title`.

## Theming

Override the CSS variables from config, without the `--blog-` prefix:

```php
'theme' => [
    'accent' => '#5d87ff',
    'heading' => '#212121',
    'muted' => '#707070',
    'offset-top' => '8rem',   // clears a fixed navbar
],
```

Available variables are `accent`, `accent-contrast`, `text`, `heading`, `muted`, `border`, `surface`, `radius`, `font`, `max-width`, `content-width` and `offset-top`. All styles are scoped to `.blog`, so they don't leak into the rest of the site.

To change markup, publish the views and edit them in `resources/views/vendor/blog`:

```bash
php artisan vendor:publish --tag=blog-views
```

Strings can be translated or reworded the same way with `--tag=blog-translations`.

## Configuration

| Key | Default | Meaning |
| --- | --- | --- |
| `enabled` | `false` (`BLOG_ENABLED`) | Master switch. Off: no public pages, no admin resources. |
| `routes.enabled` | `true` | Register the public pages. Disable to use the models from your own controllers. |
| `routes.prefix` | `blog` (`BLOG_PREFIX`) | URL prefix |
| `routes.middleware` | `['web']` | Middleware for the public pages |
| `index.title`, `index.description` | `Blog`, `null` | Heading, title and meta description of the blog home page |
| `site.name` | `app.name` | Site name in titles, Open Graph and structured data |
| `site.logo` | `null` | Publisher logo URL or path for structured data |
| `layout.*` | standalone | See [Layout](#layout) |
| `theme` | `[]` | See [Theming](#theming) |
| `user_model` | users provider model | Model that authors can be linked to |
| `disk`, `directory` | `public` (`BLOG_DISK`), `blog` | Where uploaded images are stored. The disk must be publicly reachable. |
| `per_page` | `12` | Posts per listing page |
| `search` | `true` | Search box and `?q=` searching |
| `preview_expires` | 7 days | Minutes a preview link stays valid |
| `feed.enabled`, `feed.limit` | `true`, `20` | RSS feed at `/blog/feed.xml` |
| `sitemap.enabled` | `true` | Sitemap at `/blog/sitemap.xml` |
| `sort.column`, `sort.direction` | `published_at`, `desc` | Listing order (`published_at` or `updated_at`) |
| `site_id` | `null` | Site whose posts are served. `null`: one blog for the whole app. See [Multiple sites](#multiple-sites). |

`enabled` is read on every request, so it can differ per request (for example per site): when it is off the blog's pages and admin resources answer 404.

## Multiple sites

One app can run a separate blog per site (brand, domain). Set `blog.site_id` to the current site's id before the request is handled, for example in a middleware:

```php
config(['blog.site_id' => $site->id, 'blog.directory' => "blog/{$site->id}"]);
```

Posts, categories, tags and authors are then read and created for that site only, and slugs only need to be unique within a site. Rows created while `site_id` was `null` have an empty site id; assign them to a site with an update query when you switch over.

## URLs

| URL | Page |
| --- | --- |
| `/blog` | Index; `?q=` searches |
| `/blog/{slug}` | Post |
| `/blog/category/{slug}` | Category archive (hidden categories have none) |
| `/blog/tag/{slug}` | Tag archive |
| `/blog/author/{slug}` | Author profile and posts |
| `/blog/feed.xml` | RSS feed |
| `/blog/sitemap.xml` | Sitemap |
| `/blog/preview/{id}?signature=…` | Signed preview, created by the Preview button in the admin |

Route names are `blog.index`, `blog.show`, `blog.category`, `blog.tag`, `blog.author`, `blog.feed`, `blog.sitemap` and `blog.preview`.

## Sitemap

If your site already has a sitemap, disable the blog's (`'sitemap' => ['enabled' => false]`) and merge the blog's URLs into yours:

```php
foreach (app(\SoftTools\Blog\Blog::class)->sitemapUrls() as $url) {
    // ['loc' => 'https://…', 'lastmod' => '2026-10-08T09:00:00+00:00']
}
```

It lists the index, published posts, and the category, tag and author archives that have posts. It leaves out drafts, scheduled and noindex posts, hidden categories, and posts whose canonical URL points elsewhere.

## Production

On deploy, run the migrations and make uploads reachable:

```bash
php artisan migrate --force
php artisan storage:link
```

On shared hosting (for example cPanel) without SSH, run `storage:link` once from a temporary route or a cron job, or create the `public/storage` symlink in the file manager.

Scheduled posts go live on their publish date without a cron job, because "published" is decided when the page is requested.

## Testing

```bash
composer install
composer test
```

Tests run on Orchestra Testbench with a minimal admin panel and a fixture host layout (`tests/Fixtures`), so they need no host application. Inside a host app they also run as part of the app's suite.
