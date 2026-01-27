<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Product;
use App\Models\User; 
use App\Models\Order;

class DashboardStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Products', Product::count())
                ->icon('heroicon-o-shopping-bag')
                ->color('success'),

            Stat::make('Total Customers', User::count())
                ->icon('heroicon-o-users')
                ->color('primary'),

            Stat::make('Total Orders', Order::count()) 
                ->icon('heroicon-o-users')
                ->color('primary'),
        ];
    }
}
