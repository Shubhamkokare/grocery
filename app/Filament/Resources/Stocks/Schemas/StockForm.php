<?php

namespace App\Filament\Resources\Stocks\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class StockForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                // SALER DROPDOWN
                Select::make('saler_id')
                    ->label('Saler')
                    ->relationship('saler', 'seler_name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->columnSpanFull(),

                // MATERIAL DROPDOWN
                Select::make('material_id')
                    ->label('Material')
                    ->relationship('material', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->columnSpanFull(),

                TextInput::make('quantity')
                    ->numeric()
                    ->required()
                    ->columnSpanFull(),

                TextInput::make('total')
                    ->numeric()
                    ->required()
                    ->columnSpanFull(),
            ]);
    }
}
