<?php

namespace App\Filament\Resources\Salers\Pages;

use App\Filament\Resources\Salers\SalersResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewSalers extends ViewRecord
{
    protected static string $resource = SalersResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
