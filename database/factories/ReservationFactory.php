<?php

namespace Database\Factories;

use App\Models\DailyBasket;
use App\Models\Reservation;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * Factory pour générer des réservations fictives lors des tests.
 */
class ReservationFactory extends Factory
{
    protected $model = Reservation::class;

    public function definition(): array
    {
        return [
            'daily_basket_id'    => DailyBasket::factory(),
            'user_id'            => null,
            'nom'                => $this->faker->lastName(),
            'prenom'             => $this->faker->firstName(),
            'telephone'          => '0612345678',
            'email'              => $this->faker->safeEmail(),
            'quantity'           => 1,
            'pickup_date'        => now()->format('Y-m-d'),
            'pickup_slot'        => '9h - 11h',
            'status'             => 'en_attente',
            'confirmation_token' => Str::random(64),
            'confirmed_at'       => null,
            'message'            => null,
        ];
    }
}
