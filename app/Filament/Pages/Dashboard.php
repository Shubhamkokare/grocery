<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Forms\Components\Select;

class Dashboard extends BaseDashboard
{
    protected function getFilters(): array
    {
        return [
            Select::make('period')
                ->label('Filter')
                ->options([
                    'today' => 'Today',
                    'month' => 'This Month',
                    'year'  => 'This Year',
                ])
                ->default('today'),
        ];
    }
}
