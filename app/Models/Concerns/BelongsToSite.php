<?php

namespace App\Models\Concerns;

use App\Models\Site;
use App\Tenancy\Sites;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Rows of one site: queries only see the current site's rows and new rows
 * are stored under it. Query across sites with withoutGlobalScope('site').
 *
 * @mixin Model
 */
trait BelongsToSite
{
    public static function bootBelongsToSite(): void
    {
        static::addGlobalScope('site', function (Builder $query) {
            $query->where($query->qualifyColumn('site_id'), app(Sites::class)->currentId());
        });

        static::creating(function (Model $model) {
            if (blank($model->getAttribute('site_id'))) {
                $model->setAttribute('site_id', app(Sites::class)->currentId());
            }
        });
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }
}
