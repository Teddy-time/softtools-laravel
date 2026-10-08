<?php

namespace SoftTools\Blog\Filament\Resources\Posts\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use SoftTools\Blog\Blog;
use SoftTools\Blog\Filament\Forms\SeoFields;
use SoftTools\Blog\Filament\Forms\SlugInput;
use SoftTools\Blog\Models\Author;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        $blog = app(Blog::class);

        return $schema
            ->columns(3)
            ->components([
                Group::make()
                    ->columnSpan(['lg' => 2])
                    ->schema([
                        Section::make('Content')
                            ->columns(2)
                            ->schema([
                                ...SlugInput::make('title', 'Title'),
                                Textarea::make('excerpt')
                                    ->helperText('One or two sentences shown on listing pages. Also used as the meta description when none is set.')
                                    ->rows(2)
                                    ->maxLength(500)
                                    ->columnSpanFull(),
                                MarkdownEditor::make('body')
                                    ->label('Article')
                                    ->helperText('Markdown. Use ## and ### headings: they build the table of contents. Raw HTML is removed when the post is shown.')
                                    ->fileAttachmentsDisk($blog->disk())
                                    ->fileAttachmentsDirectory($blog->directory('content'))
                                    ->columnSpanFull(),
                            ]),
                        Section::make('FAQ')
                            ->description('Optional questions and answers shown under the article and marked up for search engines.')
                            ->collapsible()
                            ->collapsed(fn (Get $get) => blank($get('faq')))
                            ->schema([
                                Repeater::make('faq')
                                    ->hiddenLabel()
                                    ->schema([
                                        TextInput::make('question')
                                            ->required()
                                            ->maxLength(255),
                                        Textarea::make('answer')
                                            ->required()
                                            ->rows(3),
                                    ])
                                    ->itemLabel(fn (array $state) => $state['question'] ?? null)
                                    ->addActionLabel('Add question')
                                    ->collapsible()
                                    ->reorderable()
                                    ->defaultItems(0),
                            ]),
                        SeoFields::section([
                            TextInput::make('canonical_url')
                                ->label('Canonical URL')
                                ->helperText('Only when this article was first published elsewhere. Leave blank otherwise.')
                                ->url()
                                ->maxLength(255),
                            Toggle::make('noindex')
                                ->label('Hide from search engines')
                                ->helperText('Adds noindex and leaves the post out of the sitemap.'),
                        ])->collapsed(),
                    ]),
                Group::make()
                    ->columnSpan(['lg' => 1])
                    ->schema([
                        Section::make('Publishing')
                            ->schema([
                                DateTimePicker::make('published_at')
                                    ->label('Publish date')
                                    ->seconds(false)
                                    ->helperText('Blank keeps it a draft. A future date schedules it.'),
                                Select::make('author_id')
                                    ->label('Author')
                                    ->relationship('author', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->default(fn () => Author::query()->count() === 1 ? Author::query()->value('id') : null)
                                    ->createOptionForm([
                                        TextInput::make('name')->required()->maxLength(255),
                                        TextInput::make('job_title')->label('Role')->maxLength(255),
                                    ]),
                                Select::make('category_id')
                                    ->label('Category')
                                    ->relationship('category', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->createOptionForm([
                                        TextInput::make('name')->required()->maxLength(255),
                                    ]),
                                Select::make('tags')
                                    ->relationship('tags', 'name')
                                    ->multiple()
                                    ->searchable()
                                    ->preload()
                                    ->createOptionForm([
                                        TextInput::make('name')->required()->maxLength(255),
                                    ]),
                            ]),
                        Section::make('Featured image')
                            ->description('Shown on listings and when the post is shared. 1200 x 630 works everywhere.')
                            ->schema([
                                FileUpload::make('featured_image')
                                    ->hiddenLabel()
                                    ->image()
                                    ->imageEditor()
                                    ->maxSize(4096)
                                    ->disk($blog->disk())
                                    ->directory($blog->directory('featured'))
                                    ->visibility('public')
                                    ->live(),
                                TextInput::make('featured_image_alt')
                                    ->label('Alt text')
                                    ->helperText('Describe the image for screen readers and image search.')
                                    ->maxLength(255)
                                    ->required(fn (Get $get) => filled($get('featured_image'))),
                            ]),
                    ]),
            ]);
    }
}
