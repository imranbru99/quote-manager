<?php

namespace App\Filament\DeskWidgets;

use App\Models\Quote;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Quotes', (string) Quote::query()->count())
                ->description('Quotecard records')
                ->color('primary'),
        ];
    }
}
