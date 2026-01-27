<?php

namespace App\Filament\Widgets;

use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Tables;
use App\Models\Order;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Columns\SelectColumn;
use App\Models\Delivery_boys;

class OrdersTable extends BaseWidget
{
    protected static ?string $heading = 'Recent Orders';
    protected static ?int $sort = 2;
    protected int | string | array $columnSpan = 'full';

    protected function getTableQuery(): Builder
    {
        return Order::query()->latest();
    }

    protected function getTableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('id')
                ->label('Order ID'),

            Tables\Columns\TextColumn::make('customer.name')
                ->label('Customer'),

            Tables\Columns\TextColumn::make('total_amount')
                ->label('Amount')
                ->money('INR'),

            Tables\Columns\BadgeColumn::make('order_status')
                ->colors([
                    'warning' => 'pending',
                    'primary' => 'out_for_delivery',
                    'success' => 'delivered',
                ]),
                  SelectColumn::make('delivery_boy_id')
    ->label('Delivery Boy')
    ->options(
        Delivery_boys::all()->pluck('name', 'id')->toArray()
    )
    ->searchable(),

        ];
        
    }
}
