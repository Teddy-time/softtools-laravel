<?php

namespace App\Filament\Resources\Sites\Schemas;

use App\Models\Site;
use App\Support\Navigation;
use Closure;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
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

                Section::make('Search engines')
                    ->description('How this site appears in search results and link previews. Leave a field blank to use the value from .env or config/seo.php.')
                    ->columns(2)
                    ->columnSpanFull()
                    ->collapsible()
                    ->schema([
                        self::switch('settings.seo.indexable', 'Let search engines index this site')
                            ->helperText('Off: every page is marked noindex and robots.txt blocks crawlers. Use until the brand launches.'),
                        TextInput::make('settings.seo.locale')
                            ->label('Language')
                            ->placeholder(self::SAME_AS_ENV)
                            ->helperText('e.g. en_US')
                            ->regex('/^[a-z]{2,3}([_-][A-Za-z]{2,4})?$/')
                            ->validationMessages(['regex' => 'Use a locale like en_US.']),
                        Textarea::make('settings.seo.default_description')
                            ->label('Default meta description')
                            ->placeholder(self::SAME_AS_ENV)
                            ->helperText('Used by pages without their own description.')
                            ->rows(2)
                            ->maxLength(320)
                            ->hint(fn (?string $state) => mb_strlen((string) $state).' / 160')
                            ->columnSpanFull(),
                        TextInput::make('settings.seo.default_image')
                            ->label('Default link preview image')
                            ->placeholder(self::SAME_AS_ENV)
                            ->helperText('Path or URL of a 1200 x 630 image, e.g. /images/og/brand.jpg'),
                        TextInput::make('settings.seo.default_image_alt')
                            ->label('Preview image description')
                            ->placeholder(self::SAME_AS_ENV),
                        TextInput::make('settings.seo.logo')
                            ->label('Logo')
                            ->placeholder(self::SAME_AS_ENV)
                            ->helperText('Path or URL. Shown in the header, footer and search results.'),
                        TextInput::make('settings.seo.publisher')
                            ->label('Company name')
                            ->placeholder(self::SAME_AS_ENV)
                            ->helperText('Copyright line and search results.'),
                        TextInput::make('settings.seo.theme_color')
                            ->label('Browser theme color')
                            ->placeholder(self::SAME_AS_ENV)
                            ->regex('/^#[0-9a-fA-F]{3,8}$/')
                            ->validationMessages(['regex' => 'Use a hex color, e.g. #17243A.']),
                        TextInput::make('settings.seo.google_site_verification')
                            ->label('Google Search Console verification code')
                            ->placeholder(self::SAME_AS_ENV),
                        TextInput::make('settings.seo.bing_site_verification')
                            ->label('Bing Webmaster Tools verification code')
                            ->placeholder(self::SAME_AS_ENV),
                        Repeater::make('settings.seo.pages')
                            ->label('Page titles and descriptions')
                            ->helperText('Replace a page\'s search title, description or preview image on this site only.')
                            ->schema([
                                Select::make('route')
                                    ->label('Page')
                                    ->options(fn () => Navigation::pageOptions())
                                    ->required()
                                    ->distinct(),
                                TextInput::make('title')
                                    ->label('Search title')
                                    ->maxLength(255)
                                    ->hint(fn (?string $state) => mb_strlen((string) $state).' / 60'),
                                Textarea::make('description')
                                    ->label('Meta description')
                                    ->rows(2)
                                    ->maxLength(320)
                                    ->hint(fn (?string $state) => mb_strlen((string) $state).' / 160')
                                    ->columnSpanFull(),
                                TextInput::make('image')
                                    ->label('Preview image')
                                    ->helperText('Path or URL of a 1200 x 630 image.'),
                            ])
                            ->columns(2)
                            ->defaultItems(0)
                            ->collapsible()
                            ->itemLabel(fn (array $state) => Navigation::pageOptions()[$state['route'] ?? ''] ?? null)
                            ->addActionLabel('Add page')
                            ->columnSpanFull(),
                    ]),

                Section::make('Navigation')
                    ->description('Header and footer links. Leave a list empty to use the default menu (config/navigation.php). Links to pages this site does not have are hidden automatically.')
                    ->columns(2)
                    ->columnSpanFull()
                    ->collapsible()
                    ->collapsed()
                    ->schema([
                        self::links('settings.navigation.header', 'Header links')->columnSpanFull(),
                        Select::make('settings.navigation.cta.mode')
                            ->label('Header button')
                            ->placeholder(self::SAME_AS_ENV)
                            ->options(['custom' => 'Custom', 'hidden' => 'Hidden'])
                            ->live(),
                        TextInput::make('settings.navigation.cta.label')
                            ->label('Button text')
                            ->required(fn (Get $get) => $get('settings.navigation.cta.mode') === 'custom')
                            ->visible(fn (Get $get) => $get('settings.navigation.cta.mode') === 'custom')
                            ->maxLength(60),
                        TextInput::make('settings.navigation.cta.url')
                            ->label('Button link')
                            ->helperText('A path like /docs/manual.pdf or a full https:// URL.')
                            ->required(fn (Get $get) => $get('settings.navigation.cta.mode') === 'custom')
                            ->visible(fn (Get $get) => $get('settings.navigation.cta.mode') === 'custom')
                            ->rules([self::safeUrlRule()]),
                        Toggle::make('settings.navigation.cta.download')
                            ->label('Download the file instead of opening it')
                            ->visible(fn (Get $get) => $get('settings.navigation.cta.mode') === 'custom'),
                        Textarea::make('settings.navigation.tagline')
                            ->label('Footer tagline')
                            ->placeholder(self::SAME_AS_ENV)
                            ->rows(2)
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Repeater::make('settings.navigation.footer')
                            ->label('Footer columns')
                            ->schema([
                                TextInput::make('title')
                                    ->label('Heading')
                                    ->required()
                                    ->maxLength(60),
                                Select::make('type')
                                    ->label('Contents')
                                    ->options(['links' => 'Links', 'platforms' => 'Platform pages'])
                                    ->default('links')
                                    ->selectablePlaceholder(false)
                                    ->live(),
                                self::links('links', 'Links')
                                    ->visible(fn (Get $get) => $get('type') !== 'platforms')
                                    ->columnSpanFull(),
                            ])
                            ->columns(2)
                            ->defaultItems(0)
                            ->collapsible()
                            ->itemLabel(fn (array $state) => $state['title'] ?? null)
                            ->addActionLabel('Add column')
                            ->columnSpanFull(),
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

    /**
     * A reorderable list of menu links: a page of this site or a custom URL.
     */
    private static function links(string $name, string $label): Repeater
    {
        return Repeater::make($name)
            ->label($label)
            ->schema([
                TextInput::make('label')
                    ->label('Text')
                    ->required()
                    ->maxLength(60),
                Select::make('route')
                    ->label('Page')
                    ->options(fn () => Navigation::pageOptions())
                    ->placeholder('Custom URL')
                    ->live(),
                TextInput::make('url')
                    ->label('URL')
                    ->placeholder('/path or https://...')
                    ->requiredWithout('route')
                    ->visible(fn (Get $get) => blank($get('route')))
                    ->rules([self::safeUrlRule()]),
            ])
            ->columns(3)
            ->defaultItems(0)
            ->reorderable()
            ->itemLabel(fn (array $state) => $state['label'] ?? null)
            ->addActionLabel('Add link');
    }

    private static function safeUrlRule(): Closure
    {
        return fn (): Closure => function (string $attribute, mixed $value, Closure $fail): void {
            if (filled($value) && ! Navigation::isSafeUrl(trim((string) $value))) {
                $fail('Use a path like /pricing or a full https:// URL.');
            }
        };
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
