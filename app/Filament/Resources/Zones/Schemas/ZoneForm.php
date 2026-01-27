<?php

namespace App\Filament\Resources\Zones\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\ViewField;
use Filament\Schemas\Schema;
use App\Models\Shop;

class ZoneForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Select::make('shop_id')
                ->label('Shop')
                ->options(
                    Shop::pluck('shop_name', 'id')->toArray()
                )
                ->searchable()
                ->required(),

            Hidden::make('polygon')
                ->required()    
                ->dehydrated(),

            ViewField::make('map')
                ->view('filament.zones.map')
                ->columnSpanFull(),
        ]);
    }
}
