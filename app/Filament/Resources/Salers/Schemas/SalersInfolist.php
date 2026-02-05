<?php

namespace App\Filament\Resources\Salers\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class SalersInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('seler_name')
                    ->columnSpanFull(),
                TextEntry::make('number')
                    ->columnSpanFull(),
                TextEntry::make('status')
                    ->columnSpanFull(),
                TextEntry::make('address')
                    ->columnSpanFull(),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
