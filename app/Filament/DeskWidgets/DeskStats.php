<?php

namespace App\Filament\DeskWidgets;

use App\Models\SalonWhiteLabelRecord;
use App\Models\SalonWhiteLabelParty;
use App\Models\SalonWhiteLabelCash;
use App\Models\SalonWhiteLabelCrew;
use App\Models\SalonWhiteLabelSupply;
use App\Models\SalonWhiteLabelDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Salon White Label', (string) SalonWhiteLabelRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'AED') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Salon White Label', (string) SalonWhiteLabelParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'AED') . ' · live party rows')->color('primary'),            Stat::make('Money · Quietloft', (string) SalonWhiteLabelCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'AED') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Dubai', (string) SalonWhiteLabelCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'AED') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Salon White Label', (string) SalonWhiteLabelSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'AED') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Quietloft', (string) SalonWhiteLabelDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'AED') . ' · live diary rows')->color('primary'),
        ];
    }
}
