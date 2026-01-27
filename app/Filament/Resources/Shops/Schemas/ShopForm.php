<?php

namespace App\Filament\Resources\Shops\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use App\Models\Vendor;

class ShopForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            TextInput::make('shop_name')
                ->required()
                ->maxLength(255),
            TextInput::make('address')
                ->required()
                ->maxLength(255),
                Select::make('vendor_id')
                ->label('Vendor')
                ->options(
                    Vendor::pluck('name', 'id')->toArray()
                )
                ->searchable()
                ->required(),
            
        ]);
    }
}
