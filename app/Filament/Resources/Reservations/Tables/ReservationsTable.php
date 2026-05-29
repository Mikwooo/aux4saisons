<?php

namespace App\Filament\Resources\Reservations\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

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

                IconColumn::make('confirmed_at')
                    ->label('Email confirmé')
                    ->icon(fn ($state): string => $state ? 'heroicon-o-check-circle' : 'heroicon-o-clock')
                    ->color(fn ($state): string => $state ? 'success' : 'warning')
                    ->tooltip(fn ($record): string => $record->confirmed_at
                        ? 'Confirmé le ' . $record->confirmed_at->format('d/m/Y à H:i')
                        : 'En attente de confirmation par email'
                    ),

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

                TextColumn::make('confirmed_at')
                    ->label('Confirmé le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->placeholder('Pas encore')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->label('Reçue le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Filter::make('email_confirme')
                    ->label('Confirmé par email')
                    ->query(fn (Builder $query): Builder => $query->whereNotNull('confirmed_at')),

                Filter::make('email_non_confirme')
                    ->label('En attente de confirmation email')
                    ->query(fn (Builder $query): Builder => $query->whereNull('confirmed_at')),

                SelectFilter::make('status')
                    ->label('Statut')
                    ->options([
                        'en_attente' => 'En attente',
                        'confirmee'  => 'Confirmée',
                        'annulee'    => 'Annulée',
                        'recuperee'  => 'Récupérée',
                        'absente'    => 'Absente',
                    ]),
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
