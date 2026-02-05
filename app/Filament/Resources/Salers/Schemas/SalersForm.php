<?php

namespace App\Filament\Resources\Salers\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class SalersForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Textarea::make('seler_name')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('number')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('status')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('address')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }
}
