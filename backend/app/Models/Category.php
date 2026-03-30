<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
     public $timestamps = false;

    /**
     * The five predefined attraction categories (FR-003).
     */
    public const NATURE_ADVENTURE = 'Nature/Adventure';
    public const WILDLIFE         = 'Wildlife';
    public const RELIGIOUS        = 'Religious';
    public const HISTORY          = 'History';
    public const INDUSTRIAL       = 'Industrial';

    protected $fillable = [
        'category_name',
        'slug',
    ];

    public function places(): HasMany
    {
        return $this->hasMany(Place::class);
    }
}
