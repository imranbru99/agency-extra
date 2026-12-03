<?php

namespace App\Filament\DeskWidgets;

use App\Models\AgencyExtraRecord;
use App\Models\AgencyExtraParty;
use App\Models\AgencyExtraCash;
use App\Models\AgencyExtraCrew;
use App\Models\AgencyExtraSupply;
use App\Models\AgencyExtraDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Agency Extra', (string) AgencyExtraRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Agency Extra', (string) AgencyExtraParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live party rows')->color('primary'),            Stat::make('Money · Riverpoint', (string) AgencyExtraCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Shanghai', (string) AgencyExtraCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Agency Extra', (string) AgencyExtraSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Riverpoint', (string) AgencyExtraDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live diary rows')->color('primary'),
        ];
    }
}
