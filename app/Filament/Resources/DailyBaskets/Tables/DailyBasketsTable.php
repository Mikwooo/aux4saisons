<?php

namespace App\Filament\Resources\DailyBaskets\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DailyBasketsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('date')
                    ->label('Date')
                    ->date('d/m/Y')
                    ->sortable(),
                ImageColumn::make('image')
                    ->label('Photo'),
                TextColumn::make('title')
                    ->label('Titre')
                    ->searchable(),
                TextColumn::make('price')
                    ->label('Prix')
                    ->money('EUR')
                    ->sortable(),
                TextColumn::make('stock')
                    ->label('Stock total')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('remaining_stock')
                    ->label('Restant')
                    ->badge()
                    ->state(fn ($record): int => $record->remainingStock())
                    ->color(fn ($record): string => $record->remainingStock() > 0 ? 'success' : 'danger'),
                TextColumn::make('reservation_deadline')
                    ->label('Limite résa')
                    ->time('H:i')
                    ->sortable(),
                IconColumn::make('is_active')
                    ->label('Actif')
                    ->boolean(),
            ])
            ->defaultSort('date', 'desc')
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