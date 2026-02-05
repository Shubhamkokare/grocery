<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use Filament\Resources\Pages\EditRecord;
use App\Models\Stock;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected function afterSave(): void
    {
        $product = $this->record;

        Stock::updateOrCreate(
            [
                'material_id' => $product->material_id,
                'shop_id'     => $product->shop_id,
            ],
            [
                'quantity_product' => $product->quantity,
            ]
        );
    }
}
