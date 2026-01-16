<?php

namespace App\Filament\Resources\DeliveryBoys\Pages;

use App\Filament\Resources\DeliveryBoys\DeliveryBoysResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewDeliveryBoys extends ViewRecord
{
    protected static string $resource = DeliveryBoysResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
