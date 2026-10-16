<?php

namespace SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use SoftTools\Affiliates\Enums\AffiliateStatus;
use SoftTools\Affiliates\Enums\CommissionModel;
use SoftTools\Affiliates\Enums\PayoutMethod;
use SoftTools\Affiliates\Models\Affiliate;

class AffiliateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Affiliate')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('email')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        TextInput::make('code')
                            ->label('Referral code')
                            ->helperText('Used in links like ?'.config('affiliates.query_parameter', 'ref').'=CODE. Leave blank to generate one. Changing it breaks links already shared.')
                            ->regex(Affiliate::CODE_PATTERN)
                            ->validationMessages(['regex' => 'Use 2-64 lowercase letters, numbers, dashes or underscores.'])
                            ->unique(ignoreRecord: true)
                            ->dehydrateStateUsing(fn (?string $state) => filled($state) ? Affiliate::normalizeCode($state) : null)
                            ->dehydrated(fn (?string $state) => filled($state)),
                        Select::make('status')
                            ->options(AffiliateStatus::class)
                            ->default(AffiliateStatus::Approved)
                            ->required(),
                        TextInput::make('website')
                            ->url()
                            ->maxLength(255),
                        Select::make('audience_size')
                            ->label('Audience size')
                            ->options(Affiliate::AUDIENCE_SIZE_OPTIONS),
                        Textarea::make('promotion_plan')
                            ->label('How they plan to promote')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),

                Section::make('Other social profiles')
                    ->description('Optional profile URLs.')
                    ->columns(2)
                    ->schema(collect(Affiliate::SOCIAL_LINK_PLATFORMS)->map(
                        fn (array $meta, string $key) => TextInput::make("social_links.{$key}")
                            ->label($meta[0])
                            ->url()
                            ->maxLength(255)
                            ->placeholder($meta[1]),
                    )->values()->all()),

                Section::make('Deal')
                    ->description('Changes apply to customers referred from now on. Existing customers keep the deal they were referred under.')
                    ->columns(3)
                    ->schema([
                        TextInput::make('rate_bp')
                            ->label('Commission rate')
                            ->numeric()
                            ->suffix('%')
                            ->minValue(0)
                            ->maxValue(100)
                            ->step(0.01)
                            ->required()
                            ->default(fn () => (int) config('affiliates.defaults.rate_bp') / 100)
                            ->formatStateUsing(fn ($state) => $state === null ? null : $state / 100)
                            ->dehydrateStateUsing(fn ($state) => (int) round(((float) $state) * 100)),
                        Select::make('model')
                            ->label('Commission model')
                            ->options(CommissionModel::class)
                            ->default(fn () => config('affiliates.defaults.model'))
                            ->required()
                            ->live(),
                        TextInput::make('recurring_months')
                            ->label('Months')
                            ->numeric()
                            ->integer()
                            ->minValue(1)
                            ->maxValue(120)
                            ->default(fn () => (int) config('affiliates.defaults.recurring_months'))
                            ->visible(fn (Get $get) => static::isRecurringMonths($get('model')))
                            ->required(fn (Get $get) => static::isRecurringMonths($get('model'))),
                    ]),

                Section::make('Payout')
                    ->columns(2)
                    ->schema([
                        Select::make('payout_method')
                            ->options(PayoutMethod::options()),
                        Textarea::make('payout_details')
                            ->helperText('PayPal/Wise email or bank details. Stored encrypted.')
                            ->rows(3),
                    ]),

                Section::make('Internal notes')
                    ->collapsed()
                    ->schema([
                        Textarea::make('admin_notes')
                            ->hiddenLabel()
                            ->helperText('Only visible to admins.')
                            ->rows(3),
                    ]),
            ]);
    }

    protected static function isRecurringMonths(mixed $model): bool
    {
        if (! $model instanceof CommissionModel) {
            $model = CommissionModel::tryFrom((string) $model);
        }

        return $model === CommissionModel::RecurringMonths;
    }
}
