<?php

namespace App\Filament\Resources\DailyBaskets;

use App\Filament\Resources\DailyBaskets\Pages\CreateDailyBasket;
use App\Filament\Resources\DailyBaskets\Pages\EditDailyBasket;
use App\Filament\Resources\DailyBaskets\Pages\ListDailyBaskets;
use App\Filament\Resources\DailyBaskets\Schemas\DailyBasketForm;
use App\Filament\Resources\DailyBaskets\Tables\DailyBasketsTable;
use App\Models\DailyBasket;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DailyBasketResource extends Resource
{
    protected static ?string $model = DailyBasket::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return DailyBasketForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DailyBasketsTable::configure($table);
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
            'index' => ListDailyBaskets::route('/'),
            'create' => CreateDailyBasket::route('/create'),
            'edit' => EditDailyBasket::route('/{record}/edit'),
        ];
    }
}
