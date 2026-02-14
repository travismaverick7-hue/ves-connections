<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use Filament\Widgets\ChartWidget;

class StockChart extends ChartWidget
{
    protected static ?string $heading = 'Stock Analysis';
    protected static ?int $sort = 2;

    // Takes up the remaining 1/3 of the row
    protected int | string | array $columnSpan = 4;

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Devices',
                    'data' => [
                        Product::where('is_featured', true)->count(),
                        Product::where('is_featured', false)->count()
                    ],
                    'backgroundColor' => ['#00d25b', '#ffab00'],
                ],
            ],
            'labels' => ['Featured', 'Standard'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut'; // Matches the Corona "Transaction History"
    }
}
