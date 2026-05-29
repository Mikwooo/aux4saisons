<?php

namespace App\Filament\Resources\Reservations\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ReservationInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('user.name')
                    ->label('User')
                    ->placeholder('-'),
                TextEntry::make('dailyBasket.title')
                    ->label('Daily basket'),
                TextEntry::make('nom'),
                TextEntry::make('prenom'),
                TextEntry::make('telephone'),
                TextEntry::make('email')
                    ->label('Email address'),
                TextEntry::make('quantity')
                    ->numeric(),
                TextEntry::make('pickup_date')
                    ->date(),
                TextEntry::make('pickup_slot'),
                TextEntry::make('status')
                    ->badge(),
                TextEntry::make('message')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
