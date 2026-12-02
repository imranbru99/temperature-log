<?php

namespace App\Filament\DeskWidgets;

use App\Models\TemperatureLogRecord;
use App\Models\TemperatureLogParty;
use App\Models\TemperatureLogCash;
use App\Models\TemperatureLogCrew;
use App\Models\TemperatureLogSupply;
use App\Models\TemperatureLogDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Temperature Log', (string) TemperatureLogRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Temperature Log', (string) TemperatureLogParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live party rows')->color('primary'),            Stat::make('Money · Bolddesk', (string) TemperatureLogCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Istanbul', (string) TemperatureLogCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Temperature Log', (string) TemperatureLogSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Bolddesk', (string) TemperatureLogDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live diary rows')->color('primary'),
        ];
    }
}
