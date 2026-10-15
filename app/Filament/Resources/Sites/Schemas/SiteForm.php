<?php

namespace App\Filament\Resources\Sites\Schemas;

use App\Models\Site;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Stancl\Tenancy\Database\Models\Domain;

class SiteForm
{
    private const SAME_AS_ENV = 'Same as .env';

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Site')
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('id')
                            ->label('Site id')
                            ->helperText('Short lowercase id, e.g. brandb. Used in storage paths and cannot be changed later.')
                            ->required()
                            ->regex(Site::ID_PATTERN)
                            ->validationMessages(['regex' => 'Use lowercase letters, digits, dashes and underscores.'])
                            ->unique(ignoreRecord: true)
                            ->dehydrateStateUsing(fn (?string $state) => strtolower(trim((string) $state)))
                            ->disabledOn('edit')
                            ->dehydrated(fn (string $operation) => $operation === 'create'),
                        TextInput::make('name')
                            ->helperText('Shown in this list only.')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('theme')
                            ->helperText('Optional folder under resources/views/sites/ with this site\'s own views.')
                            ->regex('/^[a-z0-9_-]+$/')
                            ->maxLength(64),
                    ]),

                Section::make('Domains')
                    ->description('Requests to these domains are served as this site when multi-site mode is on (TENANCY_ENABLED=true). Add both www and non-www if you use both.')
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('domains')
                            ->hiddenLabel()
                            ->relationship()
                            ->simple(
                                TextInput::make('domain')
                                    ->placeholder('www.example.com')
                                    ->required()
                                    ->regex('/^(?!-)[a-z0-9-]+(\.[a-z0-9-]+)*$/i')
                                    ->validationMessages(['regex' => 'Enter a domain only, without https:// or a path.'])
                                    ->distinct()
                                    ->unique(Domain::class, 'domain', ignoreRecord: true)
                                    ->dehydrateStateUsing(fn (?string $state) => strtolower(trim((string) $state))),
                            )
                            ->defaultItems(1)
                            ->addActionLabel('Add domain'),
                    ]),

                Section::make('Brand')
                    ->description('Leave a field blank to use the value from .env.')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('settings.app.name')
                            ->label('Brand name')
                            ->placeholder(self::SAME_AS_ENV)
                            ->required(fn (?Site $record) => ! $record?->isDefault())
                            ->maxLength(255),
                        TextInput::make('settings.app.url')
                            ->label('Site URL')
                            ->helperText('Canonical URLs, links in emails and the sitemap use it.')
                            ->placeholder(self::SAME_AS_ENV)
                            ->required(fn (?Site $record) => ! $record?->isDefault())
                            ->url(),
                        TextInput::make('settings.seo.site_name')
                            ->label('Name in page titles and search results')
                            ->placeholder(self::SAME_AS_ENV),
                        TextInput::make('settings.seo.currency')
                            ->label('Currency')
                            ->placeholder(self::SAME_AS_ENV)
                            ->regex('/^[A-Z]{3}$/')
                            ->validationMessages(['regex' => 'Use a 3-letter currency code, e.g. USD.']),
                        TextInput::make('settings.mail.from.address')
                            ->label('Emails sent from (address)')
                            ->placeholder(self::SAME_AS_ENV)
                            ->email(),
                        TextInput::make('settings.mail.from.name')
                            ->label('Emails sent from (name)')
                            ->placeholder(self::SAME_AS_ENV),
                    ]),

                Section::make('Features')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        self::switch('settings.blog.enabled', 'Blog'),
                        self::switch('settings.affiliates.enabled', 'Affiliate program'),
                    ]),

                Section::make('Prices')
                    ->description('Shown on the pricing page and in search results. Charged amounts come from the Polar products below.')
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        self::price('settings.payments.plan_prices.monthly', 'Monthly'),
                        self::price('settings.payments.plan_prices.yearly', 'Yearly'),
                        self::price('settings.payments.plan_prices.lifetime', 'Lifetime'),
                    ]),

                Section::make('Polar')
                    ->description('Leave a field blank to use the value from .env.')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        Select::make('settings.payments.polar.server')
                            ->label('Server')
                            ->placeholder(self::SAME_AS_ENV)
                            ->options(['sandbox' => 'Sandbox', 'production' => 'Production']),
                        TextInput::make('settings.payments.polar.product_monthly')
                            ->label('Monthly product id')
                            ->placeholder(self::SAME_AS_ENV),
                        TextInput::make('settings.payments.polar.product_yearly')
                            ->label('Yearly product id')
                            ->placeholder(self::SAME_AS_ENV),
                        TextInput::make('settings.payments.polar.product_lifetime')
                            ->label('Lifetime product id')
                            ->placeholder(self::SAME_AS_ENV),
                        self::secret('settings.payments.polar.access_token', 'Access token'),
                        self::secret('settings.payments.polar.webhook_secret', 'Webhook secret'),
                        CheckboxList::make('clear_secrets')
                            ->label('Remove saved values (use .env again)')
                            ->options(fn (?Site $record) => self::savedSecrets($record))
                            ->visible(fn (?Site $record) => self::savedSecrets($record) !== [])
                            ->columnSpanFull(),
                    ]),

                Section::make('Other settings')
                    ->description('Any other config value for this site, by its config key, e.g. analytics.platforms.google.measurement_id. true, false, null, numbers and JSON arrays are converted.')
                    ->collapsed(fn (?Site $record) => ! $record || SiteSettings::formState($record)['other_settings'] === [])
                    ->columnSpanFull()
                    ->schema([
                        KeyValue::make('other_settings')
                            ->hiddenLabel()
                            ->keyLabel('Config key')
                            ->valueLabel('Value')
                            ->addActionLabel('Add setting'),
                    ]),
            ]);
    }

    private static function switch(string $name, string $label): Select
    {
        return Select::make($name)
            ->label($label)
            ->placeholder(self::SAME_AS_ENV)
            ->options(['1' => 'On', '0' => 'Off']);
    }

    private static function price(string $name, string $label): TextInput
    {
        return TextInput::make($name)
            ->label($label)
            ->placeholder(self::SAME_AS_ENV)
            ->numeric()
            ->minValue(0)
            ->step(0.01);
    }

    private static function secret(string $name, string $label): TextInput
    {
        $key = substr($name, strlen('settings.'));

        return TextInput::make($name)
            ->label($label)
            ->password()
            ->revealable()
            ->autocomplete('new-password')
            ->helperText(fn (?Site $record) => filled($record?->configOverrides()[$key] ?? null)
                ? 'Saved. Leave blank to keep it.'
                : 'Not set: the .env value is used.');
    }

    /**
     * @return array<string, string>
     */
    private static function savedSecrets(?Site $record): array
    {
        $config = $record?->configOverrides() ?? [];

        return collect(SiteSettings::SECRET)
            ->filter(fn (string $key) => filled($config[$key] ?? null))
            ->mapWithKeys(fn (string $key) => [$key => $key])
            ->all();
    }
}
