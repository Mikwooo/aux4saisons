<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DailyBasket extends Model
{
    use HasFactory;

    protected $fillable = [
        'date', 'title', 'description', 'image', 'composition',
        'price', 'stock', 'reservation_deadline', 'is_active',
    ];

    protected $casts = [
        'date' => 'date',
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    // Combien de paniers déjà réservés (hors annulées)
    public function reservedCount(): int
    {
        return $this->reservations()
            ->where('status', '!=', 'annulee')
            ->sum('quantity');
    }

    // Stock restant réellement disponible
    public function remainingStock(): int
    {
        return max(0, $this->stock - $this->reservedCount());
    }
}