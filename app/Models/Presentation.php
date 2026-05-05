<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Presentation extends Model
{
    protected $fillable = [
        'title',
        'original_filename',
        'stored_filename',
        'file_type',
        'file_path',
        'total_slides',
        'status',
        'thumbnail_path',
    ];

    public function slides(): HasMany
    {
        return $this->hasMany(Slide::class)->orderBy('slide_number');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(Note::class);
    }

    public function getFileUrlAttribute(): string
    {
        return asset('storage/' . $this->file_path);
    }
}
