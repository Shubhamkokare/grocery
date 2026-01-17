<?php

namespace App\Filament\Resources\Zones\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\ViewField;
use Filament\Schemas\Schema;

class ZoneForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->required(),

            Hidden::make('polygon')
                ->reactive(), 

            ViewField::make('map')
                ->view('filament.zones.map')
                ->columnSpanFull(),
        ]);
    }
}
