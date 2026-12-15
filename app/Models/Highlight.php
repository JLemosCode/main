<?php

namespace App\Models;

use App\Models\Concerns\ResolvesImage;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Highlight extends Model
{
    use ResolvesImage;

    protected $fillable = ['slug', 'name', 'icon_path', 'color', 'visible', 'sort'];

    protected function casts(): array
    {
        return ['visible' => 'boolean'];
    }

    public function slides(): HasMany
    {
        return $this->hasMany(HighlightSlide::class)->orderBy('sort');
    }

    protected function iconUrl(): Attribute
    {
        return Attribute::get(fn () => $this->resolveImage($this->icon_path));
    }
}
