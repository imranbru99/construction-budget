<?php

namespace App\Filament\DeskWidgets;

use App\Models\ConstructionBudgetRecord;
use App\Models\ConstructionBudgetParty;
use App\Models\ConstructionBudgetCash;
use App\Models\ConstructionBudgetCrew;
use App\Models\ConstructionBudgetSupply;
use App\Models\ConstructionBudgetDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Construction Budget', (string) ConstructionBudgetRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Construction Budget', (string) ConstructionBudgetParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live party rows')->color('primary'),            Stat::make('Money · Orchardforge', (string) ConstructionBudgetCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Buenos Aires', (string) ConstructionBudgetCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Construction Budget', (string) ConstructionBudgetSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Orchardforge', (string) ConstructionBudgetDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live diary rows')->color('primary'),
        ];
    }
}
