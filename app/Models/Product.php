<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        "name",
        "description",
        "category",
        "category_id",
        "price",
        "cost_price",
        "stock",
        "image",
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            "id"         => "integer",
            "price"      => "decimal:2",
            "cost_price" => "decimal:2",
            "stock"      => "integer",
        ];
    }

    /**
     * Relationship: product has many images.
     */
    public function images(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    /**
     * Get all image URLs (legacy + gallery).
     */
    public function getAllImagesAttribute(): array
    {
        $urls = [];
        if ($this->image) {
            $urls[] = asset("storage/" . $this->image);
        }
        foreach ($this->images as $img) {
            $urls[] = $img->url;
        }
        return $urls;
    }

    /**
     * Relationship: product belongs to many categories.
     */
    public function categories(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    /**
     * Get the display category name (from Category model or fallback text).
     */
    public function getCategoryNameAttribute(): string
    {
        if ($this->categories->count() > 0) {
            return $this->categories->pluck('name')->implode(', ');
        }
        return ucfirst(str_replace('_', ' ', $this->attributes['category'] ?? 'Sin categoría'));
    }

    /**
     * Get the image URL attribute
     *
     * @return string|null
     */
    public function getImageUrlAttribute(): ?string
    {
        if ($this->image) {
            return asset("storage/" . $this->image);
        }
        return null;
    }

    /**
     * Check if product has image
     *
     * @return bool
     */
    public function hasImage(): bool
    {
        return !empty($this->image) &&
            Storage::disk("public")->exists($this->image);
    }

    /**
     * Calculate the profit margin percentage.
     */
    public function getMarginAttribute(): ?float
    {
        if ($this->cost_price && $this->cost_price > 0 && $this->price > 0) {
            return round((($this->price - $this->cost_price) / $this->price) * 100, 1);
        }
        return null;
    }
}
