<?php

namespace App\Filament\Resources\Vendors\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables;
use Filament\Tables\Table;


class VendorsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('vendor Name')
                    ->sortable(),
                      
                    Tables\Columns\TextColumn::make('phone')
                    ->label('Number')
                    ->searchable()
                    ->sortable(),
                     Tables\Columns\TextColumn::make('phone')
                    ->label('email')
                    ->searchable()
                    ->sortable(),
                     Tables\Columns\TextColumn::make('phone')
                    ->label('address')
                    ->searchable()
                    ->sortable(),
                    Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->searchable()
                    ->sortable(),
                    Tables\Columns\TextColumn::make('addhar_number')
                    ->label('Addhar Number')
                    ->searchable()
                    ->sortable(),
                     Tables\Columns\TextColumn::make('account_number')
                    ->label('Account Number')
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
