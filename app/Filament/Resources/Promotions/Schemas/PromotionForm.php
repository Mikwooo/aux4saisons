<?php

namespace App\Filament\Resources\Promotions\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PromotionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('product_id')
                    ->label('Produit lié (optionnel)')
                    ->relationship('product', 'name')
                    ->searchable()
                    ->helperText('Laisse vide pour une offre libre.'),
                TextInput::make('title')
                    ->label('Titre de la promo')
                    ->required(),
                Textarea::make('description')
                    ->label('Description')
                    ->columnSpanFull(),
                FileUpload::make('image')
                    ->label('Photo')
                    ->image()
                    ->disk('public')
                    ->directory('promotions')
                    ->imageEditor(),
                TextInput::make('old_price')
                    ->label('Prix initial')
                    ->numeric()
                    ->prefix('€'),
                TextInput::make('price')
                    ->label('Prix promo')
                    ->numeric()
                    ->prefix('€'),
                Toggle::make('is_active')
                    ->label('Promo active')
                    ->default(true),
            ]);
    }
}