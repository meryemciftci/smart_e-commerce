<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'short_description',
        'description',
        'ai_generated_description',
        'price',
        'compare_price',
        'stock',
        'sku',
        'images',
        'ai_tags',
        'ai_suggested_category',
        'is_active'
    ];

    protected $casts = [
        'images' => 'array',
        'ai_tags' => 'array',
        'price' => 'decimal:2',
        'compare_price' => 'decimal:2',
        'is_active' => 'boolean'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function recommendations()
    {
        return $this->hasMany(ProductRecommendation::class);
    }

    // Ortalama rating hesaplama
    public function averageRating()
    {
        return $this->reviews()->avg('rating');
    }

    // Sentiment dağılımı
    public function sentimentDistribution()
    {
        return $this->reviews()
            ->selectRaw('sentiment, COUNT(*) as count')
            ->groupBy('sentiment')
            ->pluck('count', 'sentiment');
    }
}
