<?php

namespace App\Filament\Resources\Reservations\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ReservationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->label('Client (si inscrit)')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->default(null),
                Select::make('daily_basket_id')
                    ->label('Panier du jour')
                    ->relationship('dailyBasket', 'title')
                    ->required(),
                TextInput::make('prenom')
                    ->label('Prénom')
                    ->required(),
                TextInput::make('nom')
                    ->label('Nom')
                    ->required(),
                TextInput::make('telephone')
                    ->label('Téléphone')
                    ->tel()
                    ->required(),
                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required(),
                TextInput::make('quantity')
                    ->label('Quantité de paniers')
                    ->required()
                    ->numeric()
                    ->minValue(1)
                    ->default(1),
                DatePicker::make('pickup_date')
                    ->label('Date de retrait')
                    ->required(),
                Select::make('pickup_slot')
                    ->label('Créneau de retrait')
                    ->options([
                        '9h - 12h' => '9h - 12h',
                        '12h - 14h' => '12h - 14h',
                        '16h - 19h' => '16h - 19h',
                    ])
                    ->required(),
                Select::make('status')
                    ->label('Statut')
                    ->options([
                        'en_attente' => 'En attente',
                        'confirmee' => 'Confirmée',
                        'annulee' => 'Annulée',
                        'recuperee' => 'Récupérée',
                        'absente' => 'Absente',
                    ])
                    ->default('en_attente')
                    ->required(),
                Textarea::make('message')
                    ->label('Message')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}