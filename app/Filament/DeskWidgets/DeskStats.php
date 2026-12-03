<?php

namespace App\Filament\DeskWidgets;

use App\Models\ProfessionalFormBuilderRecord;
use App\Models\ProfessionalFormBuilderParty;
use App\Models\ProfessionalFormBuilderCash;
use App\Models\ProfessionalFormBuilderCrew;
use App\Models\ProfessionalFormBuilderSupply;
use App\Models\ProfessionalFormBuilderDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Professional Form Builder', (string) ProfessionalFormBuilderRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Professional Form Builder', (string) ProfessionalFormBuilderParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live party rows')->color('primary'),            Stat::make('Money · Crowngate', (string) ProfessionalFormBuilderCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Lagos', (string) ProfessionalFormBuilderCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Professional Form Builder', (string) ProfessionalFormBuilderSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Crowngate', (string) ProfessionalFormBuilderDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live diary rows')->color('primary'),
        ];
    }
}
