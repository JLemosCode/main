<?php

namespace App\Models;

use App\Models\Concerns\ResolvesImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Post extends Model
{
    use ResolvesImage;

    protected $fillable = ['type', 'title', 'caption', 'image_path', 'likes', 'published', 'sort'];

    protected function casts(): array
    {
        return ['published' => 'boolean'];
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class)->where('approved', true)->latest();
    }

    public function allComments(): HasMany
    {
        return $this->hasMany(Comment::class)->latest();
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('published', true)->orderBy('sort')->orderByDesc('id');
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => $this->resolveImage($this->image_path));
    }

    public function toCard(array $liked = []): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'title' => $this->title,
            'caption' => $this->caption,
            'image' => $this->image_url,
            'likes' => $this->likes,
            'liked' => in_array($this->id, $liked, true),
            'comments_count' => $this->comments_count ?? 0,
        ];
    }
}
