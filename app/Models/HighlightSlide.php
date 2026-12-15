<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HighlightSlide extends Model
{
    protected $fillable = ['highlight_id', 'title', 'body', 'sort'];

    public function highlight(): BelongsTo
    {
        return $this->belongsTo(Highlight::class);
    }
}
