<?php

namespace App\Filament\DeskWidgets;

use App\Models\GarageMarketingRecord;
use App\Models\GarageMarketingParty;
use App\Models\GarageMarketingCash;
use App\Models\GarageMarketingCrew;
use App\Models\GarageMarketingSupply;
use App\Models\GarageMarketingDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Garage Marketing', (string) GarageMarketingRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Garage Marketing', (string) GarageMarketingParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live party rows')->color('primary'),            Stat::make('Money · Boldbarn', (string) GarageMarketingCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Nairobi', (string) GarageMarketingCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Garage Marketing', (string) GarageMarketingSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Boldbarn', (string) GarageMarketingDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live diary rows')->color('primary'),
        ];
    }
}
