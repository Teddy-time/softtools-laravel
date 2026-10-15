<?php

namespace SoftTools\Affiliates\Filament\Admin\Resources\Affiliates;

use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use SoftTools\Affiliates\Enums\AffiliateStatus;
use SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\Pages\CreateAffiliate;
use SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\Pages\EditAffiliate;
use SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\Pages\ListAffiliates;
use SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\Pages\ViewAffiliate;
use SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\RelationManagers\ActivityRelationManager;
use SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\RelationManagers\ClicksRelationManager;
use SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\RelationManagers\CommissionsRelationManager;
use SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\RelationManagers\PayoutsRelationManager;
use SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\RelationManagers\ReferralsRelationManager;
use SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\Schemas\AffiliateForm;
use SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\Schemas\AffiliateInfolist;
use SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\Tables\AffiliatesTable;
use SoftTools\Affiliates\Filament\AffiliatesPlugin;
use SoftTools\Affiliates\Models\Affiliate;
use UnitEnum;

class AffiliateResource extends Resource
{
    protected static ?string $model = Affiliate::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?int $navigationSort = 1;

    // Hidden while the program is switched off (config('affiliates.enabled'), checked per request).
    public static function canAccess(): bool
    {
        return config('affiliates.enabled') && parent::canAccess();
    }

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return AffiliatesPlugin::current()?->getNavigationGroup() ?? 'Affiliates';
    }

    public static function getNavigationBadge(): ?string
    {
        $pending = Affiliate::query()->where('status', AffiliateStatus::Pending)->count();

        return $pending > 0 ? (string) $pending : null;
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Applications waiting for approval';
    }

    public static function form(Schema $schema): Schema
    {
        return AffiliateForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AffiliateInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AffiliatesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            CommissionsRelationManager::class,
            PayoutsRelationManager::class,
            ReferralsRelationManager::class,
            ClicksRelationManager::class,
            ActivityRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAffiliates::route('/'),
            'create' => CreateAffiliate::route('/create'),
            'view' => ViewAffiliate::route('/{record}'),
            'edit' => EditAffiliate::route('/{record}/edit'),
        ];
    }
}
