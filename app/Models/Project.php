<?php

namespace App\Models;

use App\Models\Concerns\ResolvesImage;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Project extends Model
{
    use ResolvesImage;

    /** Cores de destaque usadas quando o projeto não define a sua. */
    public const PALETTE = ['#ff8a2a', '#3d82ff', '#34d399', '#c084fc', '#f472b6', '#facc15'];

    protected $fillable = [
        'slug', 'title', 'tagline', 'category', 'year', 'client', 'role', 'description', 'body',
        'features', 'stack', 'tags', 'image_path', 'gallery', 'accent', 'url', 'sort',
    ];

    protected function casts(): array
    {
        return ['tags' => 'array', 'features' => 'array', 'stack' => 'array', 'gallery' => 'array'];
    }

    protected static function booted(): void
    {
        // o endereço (slug) nasce do título e nunca se repete
        static::saving(function (Project $p) {
            if ($p->slug && ! $p->isDirty('slug')) {
                return;
            }
            $base = Str::slug($p->slug ?: $p->title) ?: 'projeto';
            $slug = $base;
            for ($i = 2; static::query()->where('slug', $slug)->where('id', '!=', $p->id ?? 0)->exists(); $i++) {
                $slug = "{$base}-{$i}";
            }
            $p->slug = $slug;
        });
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => $this->resolveImage($this->image_path));
    }

    /** @return list<string> */
    public function galleryUrls(): array
    {
        return array_values(array_filter(array_map(fn ($g) => $this->resolveImage($g), $this->gallery ?? [])));
    }

    /** Dados que a página do site usa para montar o cartão e a ficha do projeto. */
    public function showcase(int $index = 0): array
    {
        $tags = array_values($this->tags ?? []);

        return [
            'slug' => $this->slug ?: Str::slug($this->title).'-'.$this->id,
            'title' => $this->title,
            'tagline' => $this->tagline ?: $this->description,
            'category' => $this->category ?: ($tags[0] ?? 'Projeto'),
            'year' => $this->year,
            'client' => $this->client,
            'role' => $this->role,
            'description' => $this->description,
            'body' => $this->body,
            'features' => array_values($this->features ?? []),
            'stack' => array_values($this->stack ?: $tags),
            'tags' => $tags,
            'url' => $this->url,
            'image' => $this->image_url,
            'gallery' => $this->galleryUrls(),
            'accent' => $this->accent ?: self::PALETTE[$index % count(self::PALETTE)],
        ];
    }
}
