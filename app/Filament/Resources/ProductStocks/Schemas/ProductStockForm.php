<?php

namespace App\Filament\Resources\ProductStocks\Schemas;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;

use Filament\Schemas\Schema;

class ProductStockForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                  Select::make('raw_id')
                    ->label('Material')
                    ->relationship('material', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->columnSpanFull(),

                Select::make('shop_id')
                    ->label('Shop')
                    ->relationship('shop', 'shop_name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->columnSpanFull(),
                    Select::make('product_id')
                    ->label('Product')
                    ->relationship('product', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->columnSpanFull(),
                    TextInput::make('quantity')
                    ->label('Quantity')
                    ->numeric()
                    ->required()
                    ->columnSpanFull(),

            ]);
    }
}
