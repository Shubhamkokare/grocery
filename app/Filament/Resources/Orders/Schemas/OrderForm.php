<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('customer_id')
                    ->required()
                    ->numeric(),
                TextInput::make('shop_id')
                    ->required()
                    ->numeric(),
                TextInput::make('subtotal')
                    ->required()
                    ->numeric(),
                TextInput::make('delivery_charge')
                    ->required()
                    ->numeric(),
                TextInput::make('gst_amount')
                    ->required()
                    ->numeric(),
                TextInput::make('total_amount')
                    ->required()
                    ->numeric(),
                Textarea::make('payment_method')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('payment_status')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('delivery_boy_id')
                    ->numeric()
                    ->default(null),
                Textarea::make('order_status')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('address_id')
                    ->required()
                    ->numeric(),
            ]);
    }
}
