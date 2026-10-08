<?php

namespace SoftTools\Blog\Filament\Resources\Authors\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use SoftTools\Blog\Blog;
use SoftTools\Blog\Filament\Forms\SlugInput;
use SoftTools\Blog\Models\Author;

class AuthorForm
{
    public static function configure(Schema $schema): Schema
    {
        $blog = app(Blog::class);

        return $schema
            ->components([
                Section::make('Author')
                    ->description('Shown on posts and on the author page. A real name, role and bio help search engines trust the content.')
                    ->columns(2)
                    ->schema([
                        ...SlugInput::make('name', 'Name'),
                        TextInput::make('job_title')
                            ->label('Role')
                            ->placeholder('Founder, Lead developer, ...')
                            ->maxLength(255),
                        TextInput::make('email')
                            ->email()
                            ->helperText('Not shown publicly.')
                            ->maxLength(255),
                        Select::make('user_id')
                            ->label('Linked user account')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->helperText('Optional.'),
                        FileUpload::make('avatar')
                            ->image()
                            ->avatar()
                            ->imageEditor()
                            ->disk($blog->disk())
                            ->directory($blog->directory('authors'))
                            ->visibility('public'),
                        Textarea::make('bio')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),
                Section::make('Links')
                    ->description('Full URLs. Search engines use these to connect the author to their other profiles.')
                    ->columns(2)
                    ->collapsible()
                    ->schema([
                        TextInput::make('website')
                            ->url()
                            ->maxLength(255),
                        ...collect(Author::SOCIAL_NETWORKS)
                            ->map(fn (string $label, string $key) => TextInput::make("social.{$key}")
                                ->label($label)
                                ->url()
                                ->maxLength(255))
                            ->values()
                            ->all(),
                    ]),
            ]);
    }
}
