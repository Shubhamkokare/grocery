<?php

namespace App\Filament\Resources\DeliveryBoys\Pages;

use App\Filament\Resources\DeliveryBoys\DeliveryBoysResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDeliveryBoys extends ListRecords
{
    protected static string $resource = DeliveryBoysResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
