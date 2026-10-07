<?php

namespace SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Spatie\Activitylog\Models\Activity;

class ActivityRelationManager extends RelationManager
{
    protected static string $relationship = 'activitiesAsSubject';

    protected static ?string $title = 'History';

    public function isReadOnly(): bool
    {
        return true;
    }

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')->label('When')->dateTime()->sortable(),
                TextColumn::make('event')->badge()->color('gray'),
                TextColumn::make('causer.name')->label('By')->placeholder('System'),
                TextColumn::make('changes')
                    ->state(fn (Activity $record) => static::describeChanges($record))
                    ->wrap(),
            ]);
    }

    protected static function describeChanges(Activity $record): string
    {
        $changes = $record->attribute_changes;
        $new = (array) ($changes['attributes'] ?? []);
        $old = (array) ($changes['old'] ?? []);

        return collect($new)
            ->map(fn ($value, $key) => array_key_exists($key, $old)
                ? "{$key}: ".static::stringify($old[$key]).' → '.static::stringify($value)
                : "{$key}: ".static::stringify($value))
            ->implode(', ');
    }

    protected static function stringify(mixed $value): string
    {
        return match (true) {
            $value === null => 'empty',
            is_bool($value) => $value ? 'yes' : 'no',
            is_scalar($value) => (string) $value,
            default => json_encode($value),
        };
    }
}
