<?php

namespace SoftTools\Blog\Models\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Fills a unique "slug" column from another attribute when it is left blank.
 *
 * @mixin Model
 */
trait HasSlug
{
    abstract protected function slugSource(): string;

    protected static function bootHasSlug(): void
    {
        static::saving(function (Model $model) {
            $slug = Str::slug((string) ($model->slug ?: $model->{$model->slugSource()}));

            $model->slug = $model->uniqueSlug($slug !== '' ? $slug : Str::lower(Str::random(8)));
        });
    }

    protected function uniqueSlug(string $slug): string
    {
        $candidate = $slug;
        $suffix = 2;

        while (static::query()
            ->where('slug', $candidate)
            ->when($this->exists, fn ($query) => $query->whereKeyNot($this->getKey()))
            ->exists()) {
            $candidate = $slug.'-'.$suffix++;
        }

        return $candidate;
    }
}
