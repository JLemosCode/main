<?php

namespace App\Models;

use App\Models\Concerns\ResolvesImage;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use ResolvesImage;

    protected $fillable = [
        'handle', 'name', 'category', 'bio', 'link_label', 'link_url', 'avatar_path',
        'followers', 'following', 'dm_keyword', 'contact_email', 'verified',
        'weather_city', 'weather_lat', 'weather_lon',
    ];

    protected function casts(): array
    {
        return ['verified' => 'boolean'];
    }

    public static function current(): self
    {
        return static::query()->firstOrCreate([], [
            'handle' => 'jlemos',
            'name' => 'J. Lemos',
            'dm_keyword' => 'BUILD',
        ]);
    }

    protected function avatarUrl(): Attribute
    {
        return Attribute::get(fn () => $this->resolveImage($this->avatar_path) ?? asset('images/scene/avatar.png'));
    }

    /** @return list<string> */
    public function bioLines(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $this->bio))));
    }
}
