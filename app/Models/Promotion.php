<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Promotion extends Model
{
    protected $fillable = [
        'product_id', 'title', 'description', 'image',
        'price', 'old_price', 'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'old_price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // Pourcentage de réduction calculé (si les deux prix existent)
    public function discountPercent(): ?int
    {
        if ($this->old_price && $this->price && $this->old_price > 0) {
            return (int) round(100 - ($this->price / $this->old_price * 100));
        }
        return null;
    }
}