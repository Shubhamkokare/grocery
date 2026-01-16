<?php

namespace App\Filament\Resources\DeliveryBoys\Pages;

use App\Filament\Resources\DeliveryBoys\DeliveryBoysResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditDeliveryBoys extends EditRecord
{
    protected static string $resource = DeliveryBoysResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
