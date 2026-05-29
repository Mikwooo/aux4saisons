<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Photo')
                    ->circular(),
                TextColumn::make('name')
                    ->label('Produit')
                    ->searchable(),
                TextColumn::make('category.name')
                    ->label('Catégorie')
                    ->badge()
                    ->searchable(),
                TextColumn::make('price')
                    ->label('Prix')
                    ->money('EUR')
                    ->sortable(),
                TextColumn::make('unit')
                    ->label('Unité')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'kg' => 'Au kilo',
                        'piece' => 'À la pièce',
                        'botte' => 'À la botte',
                        'barquette' => 'À la barquette',
                        default => $state,
                    }),
                TextColumn::make('origin')
                    ->label('Origine')
                    ->searchable()
                    ->toggleable(),
                IconColumn::make('is_available')
                    ->label('Dispo')
                    ->boolean(),
                IconColumn::make('is_featured')
                    ->label('En avant')
                    ->boolean(),
                IconColumn::make('is_local')
                    ->label('Local')
                    ->boolean()
                    ->toggleable(isToggledHiddenByDefault: true),
                IconColumn::make('is_seasonal')
                    ->label('Saison')
                    ->boolean()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('name')
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}