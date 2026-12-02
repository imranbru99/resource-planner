<?php

namespace App\Filament\DeskWidgets;

use App\Models\ResourceSlot;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Resources', (string) ResourceSlot::query()->count())
                ->description('Resourcedesk records')
                ->color('primary'),
        ];
    }
}
