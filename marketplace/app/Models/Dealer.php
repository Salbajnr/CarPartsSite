<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dealer extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'business_name', 'slug', 'logo', 'description',
        'address', 'phone', 'opening_hours', 'county', 'town', 'website',
    ];

    protected $casts = [
        'opening_hours' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function listings(): HasMany
    {
        return $this->hasMany(Listing::class, 'user_id', 'user_id');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
