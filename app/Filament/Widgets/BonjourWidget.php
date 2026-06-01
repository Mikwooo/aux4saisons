<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class BonjourWidget extends Widget
{
    /**
     * Vue Blade utilisée par ce widget
     */
    protected string $view = 'filament.widgets.bonjour';

    /**
     * Le widget prend toute la largeur (12 colonnes sur 12)
     */
    protected int|string|array $columnSpan = 'full';

    /**
     * Données envoyées à la vue
     */
    protected function getViewData(): array
    {
        $heure = (int) now()->format('H');

        // Salutation selon l'heure
        $salutation = match (true) {
            $heure < 12 => 'Bonjour',
            $heure < 18 => 'Bon après-midi',
            default     => 'Bonsoir',
        };

        return [
            'user'         => auth()->user(),
            'salutation'   => $salutation,
            'date_du_jour' => now()->locale('fr')->translatedFormat('l j F Y'),
        ];
    }
}
