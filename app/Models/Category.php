<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'description'];

    /**
     * Auto-generate slug from name before creating.
     */
    protected static function booted(): void
    {
        static::creating(function ($category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });

        static::updating(function ($category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });
    }

    /**
     * Get the Bootstrap icon for this category.
     */
    public function getIcon(): string
    {
        $icons = [
            'balsamos' => 'bi-droplet-half',
            'mascarillas-en-polvo' => 'bi-stars',
            'mascarillas_polvo' => 'bi-stars',
            'cremas-faciales' => 'bi-brightness-high',
            'cremas_faciales' => 'bi-brightness-high',
            'cremas-corporales' => 'bi-heart-pulse',
            'cremas_corporales' => 'bi-heart-pulse',
            'jabones' => 'bi-gem',
            'shampoo' => 'bi-wind',
            'perfumes' => 'bi-magic',
            'aceites' => 'bi-droplet',
        ];

        return $icons[$this->slug] ?? 'bi-tag-fill';
    }

    /**
     * Get the products in this category.
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
