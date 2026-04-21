<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Itinerary extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'plan_name',
        'plan_data',
        'ai_result',
        'start_time',
        'is_ai_generated',
    ];

    protected $casts = [
        'plan_data' => 'array',
        'ai_result' => 'array',
        'is_ai_generated' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function resolvedPlaces()
    {
        $placeIds = $this->plan_data ?? [];
        if (empty($placeIds)) {
            return collect();
        }

        $places = Place::whereIn('id', $placeIds)->get()->keyBy('id');

        return collect($placeIds)->map(function ($id) use ($places) {
            return $places->get($id);
        })->filter()->values();
    }
}
