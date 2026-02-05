<?php

namespace App\Filament\Resources\ProductStocks\Pages;

use App\Filament\Resources\ProductStocks\ProductStockResource;
use Filament\Resources\Pages\CreateRecord;
use App\Models\Stock;


class CreateProductStock extends CreateRecord
{
    protected static string $resource = ProductStockResource::class;
        protected function afterCreate(): void
    {
        $record = $this->record;

        Stock::create([
            'material_id'   => $record->raw_id,
            'quantity_product' => $record->quantity,
            'shop_id' => $record->shop_id,
            
        ]);
    }
}
