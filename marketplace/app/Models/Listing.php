<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Listing extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'category_id', 'title', 'slug', 'description', 'price',
        'original_price', 'condition', 'is_featured', 'status', 'county', 'town',
        'has_warranty', 'warranty_months', 'has_delivery', 'views_count',
        'part_number', 'published_at', 'expires_at',
    ];

    protected $casts = [
        'is_featured'  => 'boolean',
        'has_warranty' => 'boolean',
        'has_delivery' => 'boolean',
        'price'         => 'float',
        'original_price' => 'float',
        'published_at'  => 'datetime',
        'expires_at'    => 'datetime',
    ];

    protected static function boot(): void
    {
        parent::boot();
        static::creating(function (Listing $listing) {
            if (empty($listing->slug)) {
                $listing->slug = Str::slug($listing->title) . '-' . Str::random(6);
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ListingImage::class)->orderBy('sort_order');
    }

    public function coverImage(): ?ListingImage
    {
        return $this->images->firstWhere('is_cover', true) ?? $this->images->first();
    }

    public function compatibility(): HasMany
    {
        return $this->hasMany(ListingVehicleCompatibility::class);
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getUrlAttribute(): string
    {
        return route('listings.show', $this->slug);
    }

    public function getFormattedPriceAttribute(): string
    {
        return '€' . number_format($this->price, 0, '.', ',');
    }

    public function getFormattedOriginalPriceAttribute(): ?string
    {
        return $this->original_price
            ? '€' . number_format($this->original_price, 0, '.', ',')
            : null;
    }
}
