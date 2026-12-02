<?php

namespace App\Filament\DeskWidgets;

use App\Models\EmployeePerformanceRetailRecord;
use App\Models\EmployeePerformanceRetailParty;
use App\Models\EmployeePerformanceRetailCash;
use App\Models\EmployeePerformanceRetailCrew;
use App\Models\EmployeePerformanceRetailSupply;
use App\Models\EmployeePerformanceRetailDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Employee Performance Retail', (string) EmployeePerformanceRetailRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Employee Performance Retail', (string) EmployeePerformanceRetailParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live party rows')->color('primary'),            Stat::make('Money · Ridgelane', (string) EmployeePerformanceRetailCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Manila', (string) EmployeePerformanceRetailCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Employee Performance Retail', (string) EmployeePerformanceRetailSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Ridgelane', (string) EmployeePerformanceRetailDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live diary rows')->color('primary'),
        ];
    }
}
