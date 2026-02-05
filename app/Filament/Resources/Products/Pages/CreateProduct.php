<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use Filament\Resources\Pages\CreateRecord;
use App\Models\Stock;

class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;

    protected function afterCreate(): void
    {
        $product = $this->record;

        Stock::create([
            'material_id' => $product->material_id,
            'shop_id'     => $product->shop_id,
            'quantity_product'    => $product->quantity,
        ]);
    }
}
