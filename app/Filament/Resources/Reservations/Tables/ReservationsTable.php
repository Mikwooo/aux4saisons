<?php

namespace App\Filament\Resources\Reservations\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\Action;

class ReservationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('prenom')
                    ->label('Prénom')
                    ->searchable(),
                TextColumn::make('nom')
                    ->label('Nom')
                    ->searchable(),
                TextColumn::make('telephone')
                    ->label('Téléphone')
                    ->searchable(),
                TextColumn::make('dailyBasket.title')
                    ->label('Panier')
                    ->searchable(),
                TextColumn::make('quantity')
                    ->label('Qté')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('pickup_date')
                    ->label('Retrait')
                    ->date('d/m/Y')
                    ->sortable(),
                TextColumn::make('pickup_slot')
                    ->label('Créneau'),
                TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'en_attente' => 'En attente',
                        'confirmee'  => 'Confirmée',
                        'annulee'    => 'Annulée',
                        'recuperee'  => 'Récupérée',
                        'absente'    => 'Absente',
                        default      => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'en_attente' => 'warning',
                        'confirmee'  => 'success',
                        'annulee'    => 'danger',
                        'recuperee'  => 'info',
                        'absente'    => 'gray',
                        default      => 'gray',
                    }),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->label('Reçue le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('confirmer')
                    ->label('Confirmer')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn ($record): bool => $record->status === 'en_attente')
                    ->requiresConfirmation()
                    ->action(fn ($record) => $record->update(['status' => 'confirmee'])),
                    ViewAction::make(),
                    EditAction::make(),
])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}