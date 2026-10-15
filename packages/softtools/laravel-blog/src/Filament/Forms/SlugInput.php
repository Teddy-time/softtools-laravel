<?php

namespace SoftTools\Blog\Filament\Forms;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Unique;

/**
 * A source field (name or title) that fills the slug while creating, and the
 * slug field itself. The model makes blank or duplicate slugs unique on save.
 */
class SlugInput
{
    /**
     * @return array{0: TextInput, 1: TextInput}
     */
    public static function make(string $source, string $label): array
    {
        return [
            TextInput::make($source)
                ->label($label)
                ->required()
                ->maxLength(255)
                ->live(onBlur: true)
                ->afterStateUpdated(function (?string $state, Set $set, Get $get, string $operation) {
                    if ($operation === 'create' && blank($get('slug'))) {
                        $set('slug', Str::slug((string) $state));
                    }
                }),
            TextInput::make('slug')
                ->label('URL slug')
                ->helperText('Leave blank to generate it. Changing it later breaks existing links.')
                ->maxLength(255)
                ->unique(ignoreRecord: true, modifyRuleUsing: fn (Unique $rule) => filled(config('blog.site_id'))
                    ? $rule->where('site_id', (string) config('blog.site_id'))
                    : $rule)
                ->dehydrateStateUsing(fn (?string $state) => filled($state) ? Str::slug($state) : null),
        ];
    }
}
