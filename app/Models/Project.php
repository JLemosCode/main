<?php

namespace App\Models;

use App\Models\Concerns\ResolvesImage;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use ResolvesImage;

    protected $fillable = ['title', 'description', 'tags', 'image_path', 'url', 'sort'];

    protected function casts(): array
    {
        return ['tags' => 'array'];
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => $this->resolveImage($this->image_path));
    }
}
