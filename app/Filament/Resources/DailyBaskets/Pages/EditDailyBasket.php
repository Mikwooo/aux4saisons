<?php

namespace App\Filament\Resources\DailyBaskets\Pages;

use App\Filament\Resources\DailyBaskets\DailyBasketResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDailyBasket extends EditRecord
{
    protected static string $resource = DailyBasketResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
