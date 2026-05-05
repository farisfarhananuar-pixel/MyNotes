<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SlideLabel extends Model
{
    protected $fillable = [
        'slide_id',
        'label',
        'color',
    ];

    public function slide(): BelongsTo
    {
        return $this->belongsTo(Slide::class);
    }
}
