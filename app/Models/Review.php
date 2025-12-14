<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'product_id',
        'user_id',
        'rating',
        'comment',
        'sentiment',
        'sentiment_score',
        'ai_analysis',
        'is_verified_purchase',
        'is_approved'
    ];

    protected $casts = [
        'rating' => 'integer',
        'sentiment_score' => 'decimal:2',
        'ai_analysis' => 'array',
        'is_verified_purchase' => 'boolean',
        'is_approved' => 'boolean'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
