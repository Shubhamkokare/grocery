<?php

namespace App\Filament\Resources\Accounts\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class AccountInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('Amount')
                    ->numeric(),
                TextEntry::make('vendor_id')
                    ->numeric(),
                TextEntry::make('saler_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('delivery_boy_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->date(),
                TextEntry::make('updated_at')
                    ->date(),
            ]);
    }
}
