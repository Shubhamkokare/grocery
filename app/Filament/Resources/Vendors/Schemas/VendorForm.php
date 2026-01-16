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
                    ->numeric(),
                    TextInput::make('location')
                    ->required()
                    ->numeric(),
                     TextInput::make('account_no')
                    ->required()
                    ->numeric(),
                    TextInput::make('phone')
                    ->required()
                    ->numeric(),
                    TextInput::make('status')
                    ->required()
                    ->numeric(),
            ]);
            
    }
}
