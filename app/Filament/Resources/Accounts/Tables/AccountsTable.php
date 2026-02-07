<?php

namespace App\Filament\Resources\Accounts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AccountsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                // 💰 Amount
                TextColumn::make('amount')
                    ->label('Amount')
                    ->money('INR')
                    ->sortable(),

                // 👤 Name (Vendor / Saler / Delivery Boy)
                TextColumn::make('person_name')
                    ->label('Name')
                    ->getStateUsing(function ($record) {
                        return $record->vendor?->name
                            ?? $record->saler?->seler_name
                            ?? $record->delivery_boy?->name
                            ?? '-';
                    })
                    ->searchable(),

                // 🏷️ Role column
                TextColumn::make('role')
                    ->label('Role')
                    ->badge()
                    ->getStateUsing(function ($record) {
                        if ($record->vendor_id) {
                            return 'Vendor';
                        }

                        if ($record->saler_id) {
                            return 'Saler';
                        }

                        if ($record->delivery_boy_id) {
                            return 'Delivery Boy';
                        }

                        return '-';
                    })
                    ->colors([
                        'success' => 'Vendor',
                        'warning' => 'Saler',
                        'info'    => 'Delivery Boy',
                    ]),
 TextColumn::make('payment_type')
                    ->label('Payment Type')
                    ->sortable(),
                // 📅 Date
                TextColumn::make('created_at')
                    ->label('Date')
                    ->date('d M Y')
                    ->sortable(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
