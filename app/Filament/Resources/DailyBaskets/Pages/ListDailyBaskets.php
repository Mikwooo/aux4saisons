<?php

namespace App\Filament\Resources\DailyBaskets\Pages;

use App\Filament\Resources\DailyBaskets\DailyBasketResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDailyBaskets extends ListRecords
{
    protected static string $resource = DailyBasketResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
