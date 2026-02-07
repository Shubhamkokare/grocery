<?php

namespace App\Filament\Resources\Vendors\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;


class VendorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ,
                    TextInput::make('location')
                    ->required()
                    ,
                    
                    TextInput::make('phone')
                    ->required()
                    ->numeric(),
                    TextInput::make('status')
                    ->required()
                    ,
                    TextInput::make('addhar_number')
                    ->required()
                    ->columnSpanFull(),
                    TextInput::make('account_number')
                    ->required()
                    ->columnSpanFull(),
            ]);
            
    }
}
