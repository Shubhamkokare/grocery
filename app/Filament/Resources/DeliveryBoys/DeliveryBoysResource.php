<?php

namespace App\Filament\Resources\DeliveryBoys;

use App\Filament\Resources\DeliveryBoys\Pages\CreateDeliveryBoys;
use App\Filament\Resources\DeliveryBoys\Pages\EditDeliveryBoys;
use App\Filament\Resources\DeliveryBoys\Pages\ListDeliveryBoys;
use App\Filament\Resources\DeliveryBoys\Pages\ViewDeliveryBoys;
use App\Filament\Resources\DeliveryBoys\Schemas\DeliveryBoysForm;
use App\Filament\Resources\DeliveryBoys\Schemas\DeliveryBoysInfolist;
use App\Filament\Resources\DeliveryBoys\Tables\DeliveryBoysTable;
use App\Models\Delivery_boys;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DeliveryBoysResource extends Resource
{
    protected static ?string $model = Delivery_boys::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Delivery_boys';

    public static function form(Schema $schema): Schema
    {
        return DeliveryBoysForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return DeliveryBoysInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DeliveryBoysTable::configure($table);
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
            'index' => ListDeliveryBoys::route('/'),
            'create' => CreateDeliveryBoys::route('/create'),
            'view' => ViewDeliveryBoys::route('/{record}'),
            'edit' => EditDeliveryBoys::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
