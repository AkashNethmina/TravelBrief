<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Place extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'distance_km',
        'latitude',
        'longitude',
        'opening_times',
        'entry_fee',
        'dress_code',
        'trail_difficulty',
        'photography_rules',
        'travel_tips',
        'thumbnail_url',
    ];

    protected $casts = [
        'distance_km' => 'decimal:2',
        'latitude'    => 'decimal:7',
        'longitude'   => 'decimal:7',
    ];


    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }


    public function itineraries(): HasMany
    {
        return $this->hasMany(Itinerary::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(PlaceImage::class)->orderBy('sort_order');
    }


    public function scopeByCategory($query, $categoryName): \Illuminate\Database\Eloquent\Builder
    {
        return $query->whereHas('category', function ($q) use ($categoryName) {
            $q->whereIn('category_name', (array) $categoryName);
        });
    }

    public function requiresDressCode(): bool
    {
        return ! empty($this->dress_code);
    }

    public function hasTrailDifficulty(): bool
    {
        return ! empty($this->trail_difficulty);
    }

    public function allImages(): \Illuminate\Support\Collection
    {
        $main = $this->thumbnail_url
            ? collect([['image_url' => $this->thumbnail_url, 'caption' => $this->name, 'is_main' => true]])
            : collect();

        $gallery = $this->images->map(fn($img) => [
            'image_url' => $img->image_url,
            'caption'   => $img->caption,
            'is_main'   => false,
        ]);

        return $main->concat($gallery);
    }
}
