<?php

namespace App\Filament\Resources\Salers\Pages;

use App\Filament\Resources\Salers\SalersResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSalers extends ListRecords
{
    protected static string $resource = SalersResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
