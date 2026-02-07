<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Product;
use App\Models\User;
use App\Models\Order;
use App\Models\Account;

class DashboardStats extends BaseWidget
{
       // protected  string $view = 'filament.widgets.dashboard-stats';
    public string $filter = 'today';

    protected function getStats(): array
    {
        // 🔝 Top Vendor
        $topVendor = Order::selectRaw('shop_id, SUM(total_amount) as total')
            ->groupBy('shop_id')
            ->orderByDesc('total')
            ->with('shop')
            ->first();

        // 🔝 Top Customer
        $topCustomer = Order::selectRaw('customer_id, SUM(total_amount) as total')
            ->groupBy('customer_id')
            ->orderByDesc('total')
            ->with('customer')
            ->first();
            $topSaler = Account::selectRaw('saler_id, SUM(amount) as total')
            ->groupBy('saler_id')
            ->orderByDesc('total')
            ->with('salers')
            ->first();

        return [
            Stat::make('Total Products', Product::count())
                ->icon('heroicon-o-shopping-bag')
                ->color('success'),

            Stat::make('Total Customers', User::count())
                ->icon('heroicon-o-users')
                ->color('primary'),

            Stat::make('Total Orders', Order::count())
                ->icon('heroicon-o-shopping-cart')
                ->color('primary'),

            // ⭐ Top Vendor
            Stat::make(
                'Top Vendor',
                $topVendor
                    ? '₹' . number_format($topVendor->total, 2)
                    : 'N/A'
            )
                ->description($topVendor?->shop?->shop_name ?? '—')
                ->icon('heroicon-o-star')
                ->color('warning'),

            // ⭐ Top Customer
            Stat::make(
                'Top Customer',
                $topCustomer
                    ? '₹' . number_format($topCustomer->total, 2)
                    : 'N/A'
            )
                ->description($topCustomer?->customer?->name ?? '—')
                ->icon('heroicon-o-user')
                ->color('info'),
                Stat::make(
                'Top Saler',
                $topSaler
                    ? '₹' . number_format($topSaler->total, 2)
                    : 'N/A'
            )
                ->description($topSaler?->saler?->name ?? '—')
                ->icon(icon: 'heroicon-o-user')
                ->color('info'),
        ];
    }
}
