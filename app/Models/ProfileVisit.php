<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class ProfileVisit extends Model
{
    public $timestamps = false;

    protected $fillable = ['day', 'count'];

    public static function record(): void
    {
        $visit = static::query()->firstOrCreate(['day' => Carbon::today()->toDateString()], ['count' => 0]);
        $visit->increment('count');
    }

    /** @return array<int, array{day: string, count: int}> */
    public static function lastDays(int $days = 30): array
    {
        $from = Carbon::today()->subDays($days - 1);
        $rows = static::query()->where('day', '>=', $from->toDateString())->get()
            ->keyBy(fn ($v) => substr((string) $v->day, 0, 10));

        return collect(range(0, $days - 1))->map(function ($i) use ($from, $rows) {
            $d = $from->copy()->addDays($i)->toDateString();

            return ['day' => $d, 'count' => (int) ($rows[$d]->count ?? 0)];
        })->all();
    }
}
