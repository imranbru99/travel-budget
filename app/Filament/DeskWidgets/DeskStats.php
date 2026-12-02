<?php

namespace App\Filament\DeskWidgets;

use App\Models\TripBudget;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Trips', (string) TripBudget::query()->count())
                ->description('Trippurse records')
                ->color('primary'),
        ];
    }
}
