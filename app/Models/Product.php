<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug', 'description', 'image',
        'price', 'unit', 'origin', 'is_local', 'is_seasonal',
        'is_available', 'is_featured',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_local' => 'boolean',
        'is_seasonal' => 'boolean',
        'is_available' => 'boolean',
        'is_featured' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}