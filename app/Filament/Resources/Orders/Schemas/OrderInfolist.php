<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('customer_id')
                    ->numeric(),
                TextEntry::make('shop_id')
                    ->numeric(),
                TextEntry::make('subtotal')
                    ->numeric(),
                TextEntry::make('delivery_charge')
                    ->numeric(),
                TextEntry::make('gst_amount')
                    ->numeric(),
                TextEntry::make('total_amount')
                    ->numeric(),
                TextEntry::make('payment_method')
                    ->columnSpanFull(),
                TextEntry::make('payment_status')
                    ->columnSpanFull(),
                TextEntry::make('delivery_boy_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('order_status')
                    ->columnSpanFull(),
                TextEntry::make('address_id')
                    ->numeric(),
                TextEntry::make('created_at')
                    ->date(),
                TextEntry::make('updated_at')
                    ->date(),
            ]);
    }
}
