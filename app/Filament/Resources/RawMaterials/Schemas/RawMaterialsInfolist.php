<?php

namespace App\Filament\Resources\RawMaterials\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class RawMaterialsInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name')
                    ->columnSpanFull(),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
                TextEntry::make('saler_id')
                    ->numeric(),
                TextEntry::make('status')
                    ->columnSpanFull(),
            ]);
    }
}
