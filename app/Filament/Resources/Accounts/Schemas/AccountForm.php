<?php

namespace App\Filament\Resources\Accounts\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class AccountForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('amount')
                    ->label('Amount')
                    ->required()
                    ->numeric(),

                // ✅ Payment Type
                Select::make('payment_type')
                    ->label('Payment Type')
                    ->options([
                        'online' => 'Online',
                        'cash'   => 'Cash',
                    ])
                    ->required()
                    ->native(false)
                    ->columnSpanFull(),

                // ✅ Vendor
                Select::make('vendor_id')
                    ->label('Vendor')
                    ->relationship('vendor', 'name')
                    ->searchable()
                    ->preload()
                    ->reactive()
                    ->hidden(fn ($get) =>
                        $get('delivery_boy_id') || $get('saler_id')
                    )
                    ->columnSpanFull(),

                // ✅ Delivery Boy
                Select::make('delivery_boy_id')
                    ->label('Delivery Boy')
                    ->relationship('delivery_boy', 'name')
                    ->searchable()
                    ->preload()
                    ->reactive()
                    ->hidden(fn ($get) =>
                        $get('vendor_id') || $get('saler_id')
                    )
                    ->columnSpanFull(),

                // ✅ Saler
                Select::make('saler_id')
                    ->label('Saler')
                    ->relationship('salers', 'seler_name')
                    ->searchable()
                    ->preload()
                    ->reactive()
                    ->hidden(fn ($get) =>
                        $get('vendor_id') || $get('delivery_boy_id')
                    )
                    ->columnSpanFull(),

            ]);
    }
}
