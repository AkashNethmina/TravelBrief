<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Itinerary extends Model
{
    protected $fillable = [
        'user_id',
        'plan_name',
        'plan_data',
        'is_ai_generated',
    ];

    protected $casts = [
        'plan_data'      => 'array',
        'is_ai_generated' => 'boolean',
    ];


    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }


    public function resolvedPlaces(): \Illuminate\Database\Eloquent\Collection
    {
        $ids    = $this->plan_data ?? [];
        $places = Place::with('category')->whereIn('id', $ids)->get()->keyBy('id');

        // Return in the original tourist-selected order
        return collect($ids)
            ->map(fn($id) => $places->get($id))
            ->filter()
            ->values();
    }


    public function isAiGenerated(): bool
    {
        return $this->is_ai_generated;
    }
}
