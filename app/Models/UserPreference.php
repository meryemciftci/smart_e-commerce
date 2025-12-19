<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserPreference extends Model
{
    protected $fillable = [
        'user_id',
        'viewed_products',
        'favorite_categories',
        'search_history',
        'avg_price_range'
    ];

    protected $casts = [
        'viewed_products' => 'array',
        'favorite_categories' => 'array',
        'search_history' => 'array',
        'avg_price_range' => 'decimal:2'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}