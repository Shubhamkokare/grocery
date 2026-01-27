<?php

namespace App\Filament\Resources\DeliveryBoys\Schemas;
use Filament\Forms\Components\TextInput;

use Filament\Schemas\Schema;

class DeliveryBoysForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                    TextInput::make('email')
                    ->required(),
                    TextInput::make('phone')
                    ->required()
                    ->numeric(),
                    TextInput::make('vehicle_type')
                    ->required()
                    ,
                    TextInput::make('vehicle_number')
                    ->required()
                    ,
            ]);
    }
}
