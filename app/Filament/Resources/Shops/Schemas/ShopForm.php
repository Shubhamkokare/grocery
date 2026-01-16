<?php

namespace App\Filament\Resources\Shops\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use App\Models\Zone;

class ShopForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            TextInput::make('shop_name')
                ->required()
                ->maxLength(255),

            Select::make('zone_id')
                ->label('Zone')
                ->options(Zone::pluck('name', 'id'))
                ->searchable()
                ->required(),
        ]);
    }
}
