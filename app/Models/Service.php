<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    public const ICONS = ['code', 'api', 'layers', 'gear', 'layout', 'rocket', 'palette', 'phone', 'trend', 'bulb', 'users', 'bars'];

    protected $fillable = ['category', 'icon', 'title', 'description', 'tags', 'sort'];

    protected function casts(): array
    {
        return ['tags' => 'array'];
    }
}
