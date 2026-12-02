<?php

namespace App\Filament\DeskWidgets;

use App\Models\CastEpisode;
use App\Models\CircleMember;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Episodes', (string) CastEpisode::query()->count())
                ->description('Sanctcast')
                ->color('primary'),
            Stat::make('Households', (string) CircleMember::query()->count())
                ->description('Christianity')
                ->color('success'),
        ];
    }
}
