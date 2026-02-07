<?php

namespace App\Filament\Resources\Orders\Tables;
use Filament\Actions\Action;
use App\Filament\Pages\OrderItems;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Columns\SelectColumn;
use App\Models\Delivery_boys;
use App\Models\Order;
use App\Models\Customer;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;



class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('customer.name')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('shop.shop_name')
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
                   TextColumn::make('customer_location')
    ->label('Location')
    ->getStateUsing(function ($record) {

        if (!$record->customer || !$record->customer->latitude || !$record->customer->longitude) {
            return 'N/A';
        }

        $lat = $record->customer->latitude;
        $lng = $record->customer->longitude;

        $cacheKey = 'location_'.$lat.'_'.$lng;

        return Cache::remember($cacheKey, 86400, function () use ($lat, $lng) {

            $response = Http::get(
                'https://maps.googleapis.com/maps/api/geocode/json',
                [
                    'latlng' => $lat . ',' . $lng,
                    'key' => config('services.google.maps_key'),
                ]
            );

            $data = $response->json();

            return $data['results'][0]['formatted_address']
                ?? 'Unknown location';
        });
    })
    ->wrap()
    ->searchable(),

                TextColumn::make('total_amount')
                    ->numeric()
                    ->sortable(),
                SelectColumn::make('delivery_boy_id')
    ->label('Delivery Boy')
    ->options(
        Delivery_boys::all()->pluck('name', 'id')->toArray()
    )
    ->searchable(),            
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
     Action::make('view')
        ->label('View')
        ->icon('heroicon-o-eye')
        ->color('primary')
        ->url(fn (Order $record) =>
            OrderItems::getUrl(['record' => $record->id])
        ),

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
