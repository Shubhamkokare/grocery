<?php

namespace App\Filament\Resources\Zones\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use Filament\Schemas\Schema;

class ZoneInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextEntry::make('shop.shop_name')
                ->label('Shop Name')
                ->columnSpanFull(),

            ViewEntry::make('polygon')
                ->label('Zone Map')
                ->state(fn ($record) => $record->polygon) // ✅ VERY IMPORTANT
                ->view('filament.infolists.zone-map')
                ->columnSpanFull(),
        ]);
    }
}
