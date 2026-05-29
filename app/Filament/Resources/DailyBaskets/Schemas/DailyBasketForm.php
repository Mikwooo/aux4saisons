<?php

namespace App\Filament\Resources\DailyBaskets\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class DailyBasketForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                DatePicker::make('date')
                    ->label('Date du panier')
                    ->required(),
                TextInput::make('title')
                    ->label('Titre')
                    ->required()
                    ->default('Le panier de saison'),
                Textarea::make('description')
                    ->label('Description')
                    ->default(null)
                    ->columnSpanFull(),
                FileUpload::make('image')
                    ->label('Photo du panier')
                    ->image()
                    ->disk('public')
                    ->directory('paniers')
                    ->imageEditor(),
                Textarea::make('composition')
                    ->label('Composition du jour')
                    ->placeholder('Ex : Tomates, salade, fraises, courgettes...')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('price')
                    ->label('Prix')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->default(25.0)
                    ->prefix('€'),
                TextInput::make('stock')
                    ->label('Stock disponible')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->default(0),
                TimePicker::make('reservation_deadline')
                    ->label('Heure limite de réservation'),
                Toggle::make('is_active')
                    ->label('Panier actif')
                    ->default(true),
            ]);
    }
}