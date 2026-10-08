<?php

namespace SoftTools\Blog\Filament\Resources\Posts\Tables;

use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use SoftTools\Blog\Blog;
use SoftTools\Blog\Enums\PostStatus;
use SoftTools\Blog\Filament\Resources\Posts\Actions\PreviewAction;
use SoftTools\Blog\Models\Post;

class PostsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('updated_at', 'desc')
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['category', 'author']))
            ->columns([
                ImageColumn::make('featured_image')
                    ->label('')
                    ->disk(app(Blog::class)->disk())
                    ->square()
                    ->toggleable(),
                TextColumn::make('title')
                    ->description(fn (Post $record) => $record->category?->name)
                    ->searchable(['title', 'slug'])
                    ->sortable()
                    ->wrap(),
                TextColumn::make('status')
                    ->state(fn (Post $record) => $record->status())
                    ->badge(),
                TextColumn::make('author.name')
                    ->label('Author')
                    ->toggleable(),
                TextColumn::make('published_at')
                    ->label('Publish date')
                    ->dateTime()
                    ->placeholder('Draft')
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->label('Last edited')
                    ->since()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(PostStatus::class)
                    ->query(fn (Builder $query, array $data) => match ($data['value'] ?? null) {
                        PostStatus::Draft->value => $query->drafts(),
                        PostStatus::Scheduled->value => $query->scheduled(),
                        PostStatus::Published->value => $query->published(),
                        default => $query,
                    }),
                SelectFilter::make('category')
                    ->relationship('category', 'name')
                    ->preload(),
                SelectFilter::make('tags')
                    ->relationship('tags', 'name')
                    ->multiple()
                    ->preload(),
                SelectFilter::make('author')
                    ->relationship('author', 'name')
                    ->preload(),
            ])
            ->recordActions([
                PreviewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('publish')
                        ->label('Publish now')
                        ->icon(Heroicon::OutlinedCheckCircle)
                        ->requiresConfirmation()
                        ->modalDescription('Posts that are already live keep their original publish date.')
                        ->action(fn (Collection $records) => $records
                            ->reject(fn (Post $post) => $post->isPublished())
                            ->each(fn (Post $post) => $post->update(['published_at' => now()])))
                        ->deselectRecordsAfterCompletion(),
                    BulkAction::make('schedule')
                        ->icon(Heroicon::OutlinedClock)
                        ->schema([
                            DateTimePicker::make('published_at')
                                ->label('Publish on')
                                ->seconds(false)
                                ->required()
                                ->after('now'),
                        ])
                        ->action(fn (Collection $records, array $data) => $records
                            ->each(fn (Post $post) => $post->update(['published_at' => $data['published_at']])))
                        ->deselectRecordsAfterCompletion(),
                    BulkAction::make('unpublish')
                        ->label('Move to drafts')
                        ->icon(Heroicon::OutlinedArchiveBox)
                        ->color('gray')
                        ->requiresConfirmation()
                        ->action(fn (Collection $records) => $records
                            ->each(fn (Post $post) => $post->update(['published_at' => null])))
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
