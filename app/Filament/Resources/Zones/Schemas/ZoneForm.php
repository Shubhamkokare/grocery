<?php

namespace App\Filament\Resources\Zones\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ZoneForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->columnSpanFull(),
                    TextInput::make('status')
                    ->required()
                    ->columnSpanFull(),
                    TextInput::make('longitude')
                    ->required()
                    ->columnSpanFull(),
                    TextInput::make('latitude')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }
}
