<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Slide extends Model
{
    protected $fillable = [
        'presentation_id',
        'slide_number',
        'thumbnail_path',
        'image_path',
        'is_bookmarked',
        'tags',
    ];

    protected $casts = [
        'is_bookmarked' => 'boolean',
        'tags' => 'array',
    ];

    public function presentation(): BelongsTo
    {
        return $this->belongsTo(Presentation::class);
    }

    public function note(): HasOne
    {
        return $this->hasOne(Note::class);
    }

    public function labels(): HasMany
    {
        return $this->hasMany(SlideLabel::class);
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        return $this->thumbnail_path ? asset('storage/' . $this->thumbnail_path) : null;
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image_path ? asset('storage/' . $this->image_path) : null;
    }
}
