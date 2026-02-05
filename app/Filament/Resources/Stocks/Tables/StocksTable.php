<?php

namespace App\Filament\Resources\Stocks\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use App\Models\Stock;

class StocksTable
{
    public static function configure(Table $table): Table
    {
        $salerId = request()->get('saler_id');

        return $table
            ->query(
                $salerId
                // 🔹 DETAIL VIEW
                ? Stock::query()
                    ->whereNotNull('saler_id')
                    ->where('saler_id', $salerId)
                    ->with(['material', 'saler'])

                // 🔹 SUMMARY VIEW WITH FINAL STOCK
             : Stock::query()
    ->leftJoin('salers', 'salers.id', '=', 'stock.saler_id')
    ->selectRaw('
        MIN(stock.id) as id,
        stock.material_id,

        GROUP_CONCAT(DISTINCT salers.id) as saler_ids,
        GROUP_CONCAT(DISTINCT salers.seler_name SEPARATOR ", ") as saler_names,

        SUM(CASE WHEN stock.saler_id IS NOT NULL THEN stock.quantity ELSE 0 END) as quantity,
        SUM(COALESCE(stock.quantity_product, 0)) as quantity_product,

        (
            SUM(CASE WHEN stock.saler_id IS NOT NULL THEN stock.quantity ELSE 0 END)
            -
            SUM(COALESCE(stock.quantity_product, 0))
        ) as final_count,

        SUM(stock.total) as total
    ')
    ->groupBy('stock.material_id')
            )

            ->columns([
              /*  TextColumn::make('saler.seler_name')
                    ->label('Saler')
                    ->sortable()
                    ->searchable()
                    ->url(
                        fn($record) =>
                        request()->has('saler_id')
                        ? null
                        : route('filament.admin.resources.stocks.index', [
                            'saler_id' => $record->saler_id,
                        ])
                    ),*/
TextColumn::make('saler_names')
    ->label('Salers')
    ->html()
    ->formatStateUsing(function ($state, $record) {
        $names = explode(', ', $state);
        $ids   = explode(',', $record->saler_ids);

        $links = [];

        foreach ($names as $index => $name) {
            $links[] = '<a href="' .
                route('filament.admin.resources.stocks.index', [
                    'saler_id' => $ids[$index] ?? null,
                ]) .
                '" class="text-primary-600 underline">' .
                e($name) .
                '</a>';
        }
        return implode(', ', $links);
    }),

                TextColumn::make('material.name')
                    ->label('Material')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('final_count')
                    ->label('Final Stock')
                    ->sortable()
                    ->visible(fn() => request()->missing('saler_id')),

                TextColumn::make('quantity')
                    ->label('Quantity')
                    ->sortable()
                    ->visible(fn() => request()->has('saler_id')),

                TextColumn::make('total')
                    ->label('Amount')
                    ->money('INR')
                    ->sortable(),
            ])


            ->recordActions([])
            ->recordUrl(null);
    }
}
