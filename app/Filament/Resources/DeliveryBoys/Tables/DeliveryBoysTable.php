<?php

namespace App\Filament\Resources\DeliveryBoys\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class DeliveryBoysTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
             TextColumn::make('name')
                    ->numeric()
                    ->sortable(),
                     TextColumn::make('phone')
                    ->sortable(),
                    TextColumn::make('vehicle_type')
                    ->numeric()
                    ->sortable(),
                    TextColumn::make('vehicle_number')
                    ->numeric()
                    ->sortable(),
                    TextColumn::make('is_active')
                    ->label('status')
    ->formatStateUsing(fn ($state) => $state == 1 ? 'Active' : 'Inactive')
                    ->sortable(),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}

