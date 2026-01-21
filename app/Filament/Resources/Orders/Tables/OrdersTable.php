<?php

namespace App\Filament\Resources\Orders\Tables;
use Filament\Actions\Action;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Columns\SelectColumn;
use App\Models\Delivery_boys;
use App\Models\Order;
use App\Models\Customer;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('customer_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('shop_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('subtotal')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('delivery_charge')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('gst_amount')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('total_amount')
                    ->numeric()
                    ->sortable(),
                SelectColumn::make('delivery_boy_id')
    ->label('Delivery Boy')
    ->options(
        Delivery_boys::all()->pluck('name', 'id')->toArray()
    )
    ->searchable(),

                TextColumn::make('address_id')
                    ->numeric()
                    ->sortable(),
                    TextColumn::make('order_status')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->date()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->date()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
    ViewAction::make(),
    EditAction::make(),

    Action::make('pay')
        ->label('Pay')
        ->color('success')
        ->icon('heroicon-o-currency-rupee')
        ->visible(fn ($record) => $record->order_status === 'canceled')
        ->requiresConfirmation()
        ->action(function ($record) {

            // 1️⃣ Calculate refund amount
            $refundAmount = $record->total_amount - $record->delivery_charge;

            // 2️⃣ Get customer
            $customer = Customer::find($record->customer_id);

            if ($customer) {
                // 3️⃣ Add money to customer wallet
                $customer->wallet_balance += $refundAmount;
                $customer->save();
            }

            // 4️⃣ Update order status
            $record->order_status = 'refunded';
            $record->save();
        }),
])

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
