<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\User;
use App\Models\Products;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Users', User::count())
            ->color('success'),

             Stat::make('Products', Products::count())
            ->color('success'),

            Stat::make('Sales', '12,00 Euros')
            ->color('primary'),
        ];
    }
}
