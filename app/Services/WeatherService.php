<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Clima atual via Open-Meteo (https://open-meteo.com).
 * - Sem chave: plano gratuito, uso não comercial.
 * - Com OPEN_METEO_API_KEY no .env: usa o servidor "customer-" (plano comercial).
 * Resultado fica em cache por 15 minutos por coordenada.
 */
class WeatherService
{
    /** Converte o código WMO em um dos climas que a cena sabe desenhar. */
    public static function condition(int $code): string
    {
        return match (true) {
            $code <= 1 => 'clear',
            in_array($code, [95, 96, 97, 99], true) => 'storm',
            ($code >= 51 && $code <= 67) || ($code >= 80 && $code <= 82) => 'rain',
            default => 'clouds', // 2, 3, neblina (45, 48) e neve (71–86) viram nublado
        };
    }

    /** @return array{condition: string, code: int, temperature: float|null, is_day: bool, sunrise: string|null, sunset: string|null, utc_offset: int}|null */
    public function current(float $lat, float $lon): ?array
    {
        $lat = round($lat, 2);
        $lon = round($lon, 2);

        return Cache::remember("weather:{$lat}:{$lon}", now()->addMinutes(15), function () use ($lat, $lon) {
            $key = config('services.open_meteo.key');
            $url = $key ? 'https://customer-api.open-meteo.com/v1/forecast' : 'https://api.open-meteo.com/v1/forecast';

            try {
                $res = Http::timeout(5)->retry(1, 300)->get($url, array_filter([
                    'latitude' => $lat,
                    'longitude' => $lon,
                    'current' => 'temperature_2m,weather_code,is_day,cloud_cover,precipitation',
                    'daily' => 'sunrise,sunset',
                    'timezone' => 'auto',
                    'forecast_days' => 1,
                    'apikey' => $key,
                ]));
            } catch (\Throwable $e) {
                Log::warning('Clima indisponível: '.$e->getMessage());

                return null;
            }

            if (! $res->ok() || ! $res->json('current')) {
                return null;
            }

            $code = (int) $res->json('current.weather_code', 3);

            return [
                'condition' => self::condition($code),
                'code' => $code,
                'temperature' => $res->json('current.temperature_2m'),
                'is_day' => (bool) $res->json('current.is_day', 1),
                'sunrise' => $res->json('daily.sunrise.0'),
                'sunset' => $res->json('daily.sunset.0'),
                'utc_offset' => (int) $res->json('utc_offset_seconds', 0),
            ];
        });
    }
}
