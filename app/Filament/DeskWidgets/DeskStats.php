<?php

namespace App\Filament\DeskWidgets;

use App\Models\LivestockManagerRecord;
use App\Models\LivestockManagerParty;
use App\Models\LivestockManagerCash;
use App\Models\LivestockManagerCrew;
use App\Models\LivestockManagerSupply;
use App\Models\LivestockManagerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Livestock Manager', (string) LivestockManagerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Livestock Manager', (string) LivestockManagerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live party rows')->color('primary'),            Stat::make('Money · Cedarpost', (string) LivestockManagerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Hanoi', (string) LivestockManagerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Livestock Manager', (string) LivestockManagerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Cedarpost', (string) LivestockManagerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live diary rows')->color('primary'),
        ];
    }
}
