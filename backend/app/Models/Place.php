<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Place extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'distance_km',
        'map_link',
        'lat',
        'lng',
        'opening_times',
        'entry_fee',
        'dress_code',
        'trail_difficulty',
        'photography_rules',
        'travel_tips',
        'thumbnail_path',
    ];

    protected $appends = ['thumbnail_url'];

    protected $casts = [
        'distance_km' => 'decimal:2',
        'lat'         => 'decimal:7',
        'lng'         => 'decimal:7',
    ];

    protected static function booted(): void
    {
        static::saving(function (Place $place) {
            if (empty($place->slug) || $place->isDirty('name')) {
                $base = Str::slug($place->name);
                $slug = $base;
                $count = 1;

                while (
                    static::where('slug', $slug)
                        ->when($place->exists, fn($q) => $q->where('id', '!=', $place->id))
                        ->exists()
                ) {
                    $slug = "{$base}-{$count}";
                    $count++;
                }

                $place->slug = $slug;
            }
        });
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        if (! $this->thumbnail_path) {
            return null;
        }

        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('public');

        return $disk->url($this->thumbnail_path);
    }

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
        return !empty($this->dress_code);
    }

    public function hasTrailDifficulty(): bool
    {
        return !empty($this->trail_difficulty);
    }

    public function allImages(): \Illuminate\Support\Collection
    {
        $main = $this->thumbnail_url
            ? collect([['image_url' => $this->thumbnail_url, 'caption' => $this->name, 'is_main' => true]])
            : collect();

        $gallery = $this->images->map(fn($img) => [
            'image_url' => $img->image_url,
            'caption' => $img->caption,
            'is_main' => false,
        ]);

        return $main->concat($gallery);
    }
}
