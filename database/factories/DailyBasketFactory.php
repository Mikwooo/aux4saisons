<?php

namespace Database\Factories;

use App\Models\DailyBasket;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factory pour générer des paniers du jour fictifs lors des tests.
 */
class DailyBasketFactory extends Factory
{
    protected $model = DailyBasket::class;

    public function definition(): array
    {
        return [
            'date'                 => now()->format('Y-m-d'),
            'title'                => 'Panier de saison',
            'description'          => 'Une sélection de fruits et légumes frais.',
            'composition'          => null,
            'image'                => null,
            'price'                => 25.00,
            'stock'                => 10,
            'reservation_deadline' => '16:00',
            'is_active'            => true,
        ];
    }
}
