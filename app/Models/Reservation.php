<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'daily_basket_id', 'nom', 'prenom', 'telephone',
        'email', 'quantity', 'pickup_date', 'pickup_slot', 'status', 'message',
        'confirmation_token', 'confirmed_at',
    ];

    protected $casts = [
        'pickup_date'  => 'date',
        'confirmed_at' => 'datetime',
    ];

    public function dailyBasket(): BelongsTo
    {
        return $this->belongsTo(DailyBasket::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
