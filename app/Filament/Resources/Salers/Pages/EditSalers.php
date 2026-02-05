<?php

namespace App\Filament\Resources\Salers\Pages;

use App\Filament\Resources\Salers\SalersResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditSalers extends EditRecord
{
    protected static string $resource = SalersResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
