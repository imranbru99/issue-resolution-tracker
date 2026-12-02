<?php

namespace App\Filament\DeskWidgets;

use App\Models\ResolvedIssue;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Resolved', (string) ResolvedIssue::query()->count())
                ->description('Resolvelog records')
                ->color('primary'),
        ];
    }
}
