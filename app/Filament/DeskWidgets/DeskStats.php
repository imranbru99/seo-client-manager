<?php

namespace App\Filament\DeskWidgets;

use App\Models\SeoClientManagerRecord;
use App\Models\SeoClientManagerParty;
use App\Models\SeoClientManagerCash;
use App\Models\SeoClientManagerCrew;
use App\Models\SeoClientManagerSupply;
use App\Models\SeoClientManagerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('SEO Client Manager', (string) SeoClientManagerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live record rows')->color('primary'),            Stat::make('Accounts · SEO Client Manager', (string) SeoClientManagerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live party rows')->color('primary'),            Stat::make('Money · Cedarfield', (string) SeoClientManagerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Sao Paulo', (string) SeoClientManagerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · SEO Client Manager', (string) SeoClientManagerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Cedarfield', (string) SeoClientManagerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live diary rows')->color('primary'),
        ];
    }
}
