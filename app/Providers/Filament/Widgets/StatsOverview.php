<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    // This allows the Chart to sit on the same row
    protected int | string | array $columnSpan = 8;

    protected function getStats(): array
    {
        return [
            Stat::make('Potential Growth', 'KES ' . number_format(Product::sum('price')))
                ->description('3.5% increase')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->chart([7, 2, 10, 3, 15, 4, 17])
                ->color('success'),

            Stat::make('Revenue current', '17.34')
                ->description('11% increase')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),

            Stat::make('Inventory', Product::count())
                ->description('Total Devices')
                ->descriptionIcon('heroicon-m-device-phone-mobile')
                ->color('primary'),
        ];
    }
}
