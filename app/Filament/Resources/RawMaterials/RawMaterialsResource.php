<?php

namespace App\Filament\Resources\RawMaterials;

use App\Filament\Resources\RawMaterials\Pages\CreateRawMaterials;
use App\Filament\Resources\RawMaterials\Pages\EditRawMaterials;
use App\Filament\Resources\RawMaterials\Pages\ListRawMaterials;
use App\Filament\Resources\RawMaterials\Pages\ViewRawMaterials;
use App\Filament\Resources\RawMaterials\Schemas\RawMaterialsForm;
use App\Filament\Resources\RawMaterials\Schemas\RawMaterialsInfolist;
use App\Filament\Resources\RawMaterials\Tables\RawMaterialsTable;
use App\Models\RawMaterials;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class RawMaterialsResource extends Resource
{
    protected static ?string $model = RawMaterials::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'RawMaterials';

    public static function form(Schema $schema): Schema
    {
        return RawMaterialsForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return RawMaterialsInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RawMaterialsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRawMaterials::route('/'),
            'create' => CreateRawMaterials::route('/create'),
            'view' => ViewRawMaterials::route('/{record}'),
            'edit' => EditRawMaterials::route('/{record}/edit'),
        ];
    }
}
