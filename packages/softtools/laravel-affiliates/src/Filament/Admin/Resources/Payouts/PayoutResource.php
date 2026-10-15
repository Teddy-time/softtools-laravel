<?php

namespace SoftTools\Affiliates\Filament\Admin\Resources\Payouts;

use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use SoftTools\Affiliates\Filament\Admin\Resources\Payouts\Pages\ListPayouts;
use SoftTools\Affiliates\Filament\Admin\Resources\Payouts\Pages\ViewPayout;
use SoftTools\Affiliates\Filament\Admin\Resources\Payouts\RelationManagers\PayoutCommissionsRelationManager;
use SoftTools\Affiliates\Filament\Admin\Resources\Payouts\Tables\PayoutsTable;
use SoftTools\Affiliates\Filament\AffiliatesPlugin;
use SoftTools\Affiliates\Models\AffiliatePayout;
use UnitEnum;

class PayoutResource extends Resource
{
    protected static ?string $model = AffiliatePayout::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    protected static ?string $navigationLabel = 'Payouts';

    protected static ?int $navigationSort = 2;

    // Hidden while the program is switched off (config('affiliates.enabled'), checked per request).
    public static function canAccess(): bool
    {
        return config('affiliates.enabled') && parent::canAccess();
    }

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return AffiliatesPlugin::current()?->getNavigationGroup() ?? 'Affiliates';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()
                ->columns(3)
                ->columnSpanFull()
                ->schema([
                    TextEntry::make('affiliate.name')->label('Affiliate'),
                    TextEntry::make('amount')->money(fn (AffiliatePayout $record) => $record->currency, divideBy: 100)->weight('bold'),
                    TextEntry::make('paid_at')->dateTime(),
                    TextEntry::make('method')->placeholder('-'),
                    TextEntry::make('reference')->placeholder('-')->copyable(),
                    TextEntry::make('notes')->placeholder('-'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return PayoutsTable::configure($table)
            ->recordActions([ViewAction::make()]);
    }

    public static function getRelations(): array
    {
        return [
            PayoutCommissionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPayouts::route('/'),
            'view' => ViewPayout::route('/{record}'),
        ];
    }
}
