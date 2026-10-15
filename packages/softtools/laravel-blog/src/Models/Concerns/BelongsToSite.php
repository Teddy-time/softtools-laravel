<?php

namespace SoftTools\Blog\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Keeps each site's blog apart when one app serves several sites: with
 * config('blog.site_id') set, queries only see that site's rows and new rows
 * are stored under it. Unset (a single site), it does nothing.
 *
 * @mixin Model
 */
trait BelongsToSite
{
    public static function bootBelongsToSite(): void
    {
        static::addGlobalScope('blog_site', function (Builder $query) {
            $site = static::currentBlogSite();

            if ($site !== null) {
                $query->where($query->qualifyColumn('site_id'), $site);
            }
        });

        static::creating(function (Model $model) {
            $site = static::currentBlogSite();

            if ($site !== null && blank($model->getAttribute('site_id'))) {
                $model->setAttribute('site_id', $site);
            }
        });
    }

    protected static function currentBlogSite(): ?string
    {
        $site = config('blog.site_id');

        return filled($site) ? (string) $site : null;
    }
}
