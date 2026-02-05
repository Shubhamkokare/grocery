<?php

namespace App\Filament\Resources\Salers;

use App\Filament\Resources\Salers\Pages\CreateSalers;
use App\Filament\Resources\Salers\Pages\EditSalers;
use App\Filament\Resources\Salers\Pages\ListSalers;
use App\Filament\Resources\Salers\Pages\ViewSalers;
use App\Filament\Resources\Salers\Schemas\SalersForm;
use App\Filament\Resources\Salers\Schemas\SalersInfolist;
use App\Filament\Resources\Salers\Tables\SalersTable;
use App\Models\Salers;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SalersResource extends Resource
{
    protected static ?string $model = Salers::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Salers';

    public static function form(Schema $schema): Schema
    {
        return SalersForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return SalersInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SalersTable::configure($table);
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
            'index' => ListSalers::route('/'),
            'create' => CreateSalers::route('/create'),
            'view' => ViewSalers::route('/{record}'),
            'edit' => EditSalers::route('/{record}/edit'),
        ];
    }
}
