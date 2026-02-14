<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        return [
            Stat::make('Total Phones', Product::count())
                ->description('Current Inventory')
                ->descriptionIcon('heroicon-m-device-phone-mobile')
                ->color('info'),
            Stat::make('Stock Value', 'KES ' . number_format(Product::sum('price')))
                ->description('Total Asset Value')
                ->color('success'),
        ];
    }
}
