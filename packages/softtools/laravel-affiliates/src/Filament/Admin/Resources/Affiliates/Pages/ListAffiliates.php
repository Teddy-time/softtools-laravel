<?php

namespace SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\Pages;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;
use SoftTools\Affiliates\Enums\AffiliateStatus;
use SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\AffiliateResource;
use SoftTools\Affiliates\Models\Affiliate;

class ListAffiliates extends ListRecords
{
    protected static string $resource = AffiliateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All'),
            'pending' => Tab::make('Applications')
                ->badge(fn () => Affiliate::query()->where('status', AffiliateStatus::Pending)->count() ?: null)
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', AffiliateStatus::Pending)),
            'approved' => Tab::make('Approved')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', AffiliateStatus::Approved)),
        ];
    }
}
