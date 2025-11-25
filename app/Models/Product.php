<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'main_category',
        'category',
        'name',
        'slug',
        'image',
        'price',
        'description',
        'specifications',
        'features',
        'is_featured',
        'is_active',
        'order',
    ];

    protected $casts = [
        'specifications' => 'array',
        'features' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Scope to filter by main category
     */
    public function scopeByMainCategory($query, $mainCategory)
    {
        return $query->where('main_category', $mainCategory);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
        });
    }
}
