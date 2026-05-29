<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category_id')
                    ->label('Catégorie')
                    ->relationship('category', 'name')
                    ->required(),
                TextInput::make('name')
                    ->label('Nom du produit')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (string $state, callable $set) => $set('slug', Str::slug($state))),
                TextInput::make('slug')
                    ->label('Slug (URL)')
                    ->required()
                    ->helperText('Généré automatiquement à partir du nom.'),
                Textarea::make('description')
                    ->label('Description')
                    ->default(null)
                    ->columnSpanFull(),
                FileUpload::make('image')
                    ->label('Photo')
                    ->image()
                    ->disk('public')
                    ->directory('produits')
                    ->imageEditor(),
                TextInput::make('price')
                    ->label('Prix')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->prefix('€'),
                Select::make('unit')
                    ->label('Unité')
                    ->options([
                        'kg' => 'Au kilo',
                        'piece' => 'À la pièce',
                        'botte' => 'À la botte',
                        'barquette' => 'À la barquette',
                    ])
                    ->default('kg')
                    ->required(),
                TextInput::make('origin')
                    ->label('Origine')
                    ->placeholder('Ex : Producteur local, Sedan')
                    ->default(null),
                Toggle::make('is_local')->label('Local'),
                Toggle::make('is_seasonal')->label('De saison'),
                Toggle::make('is_available')->label('Disponible')->default(true),
                Toggle::make('is_featured')->label('Mis en avant'),
            ]);
    }
}