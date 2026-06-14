<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class WeatherService
{
    // Koordinat presisi Pelabuhan Sleko, Cilacap
    private const LAT = -7.72639;
    private const LON = 109.00944;
    private const CACHE_MINUTES = 30;

    private string $apiKey;

    public function __construct()
    {
        $this->apiKey = config('services.weather.api_key', '');
    }

    /**
     * Ambil data cuaca perairan Cilacap.
     * Cache 30 menit agar tidak spam API.
     */
    public function getCuacaPerairan(): array
    {
        if (empty($this->apiKey)) {
            return $this->dataDummy();
        }

        return Cache::remember('cuaca_cilacap', self::CACHE_MINUTES * 60, function () {
            try {
                $response = Http::timeout(8)->get('https://api.openweathermap.org/data/2.5/weather', [
                    'lat'   => self::LAT,
                    'lon'   => self::LON,
                    'appid' => $this->apiKey,
                    'units' => 'metric',
                    'lang'  => 'id',
                ]);

                if ($response->failed()) {
                    Log::warning('WeatherService: API gagal', ['status' => $response->status()]);
                    return $this->dataDummy();
                }

                $w = $response->json();
                return $this->parseData($w);

            } catch (\Exception $e) {
                Log::error('WeatherService: Exception', ['message' => $e->getMessage()]);
                return $this->dataDummy();
            }
        });
    }

    private function parseData(array $w): array
    {
        $suhu       = round($w['main']['temp'] ?? 28);
        $windSpeed  = round($w['wind']['speed'] ?? 0, 1);
        $windDeg    = $w['wind']['deg'] ?? 0;
        $kondisi    = ucfirst($w['weather'][0]['description'] ?? 'Tidak diketahui');
        $ikon       = $w['weather'][0]['icon'] ?? '01d';
        $kelembapan = $w['main']['humidity'] ?? 0;

        return [
            'suhu'             => $suhu,
            'kondisi'          => $kondisi,
            'ikon'             => $ikon,
            'ikon_url'         => 'https://openweathermap.org/img/wn/' . $ikon . '@2x.png',
            'kecepatan_angin'  => $windSpeed,
            'arah_angin'       => $this->arahAngin($windDeg),
            'kelembapan'       => $kelembapan,
            'tinggi_ombak'     => $this->estimasiOmbak($windSpeed),
            'status_layar'     => $this->statusLayar($windSpeed),
            'terakhir_update'  => now()->format('H:i'),
            'lokasi'           => 'Perairan Cilacap',
            'koordinat'        => self::LAT . ', ' . self::LON,
            'error'            => false,
        ];
    }

    private function arahAngin(int $deg): string
    {
        $arah = ['U', 'TL', 'T', 'TG', 'S', 'BD', 'B', 'BL'];
        return $arah[round($deg / 45) % 8];
    }

    private function estimasiOmbak(float $kecAngin): string
    {
        if ($kecAngin < 3)  return '0.1 – 0.3 m';
        if ($kecAngin < 6)  return '0.3 – 0.6 m';
        if ($kecAngin < 10) return '0.6 – 1.0 m';
        if ($kecAngin < 15) return '1.0 – 2.0 m';
        return '> 2.0 m';
    }

    private function statusLayar(float $kecAngin): array
    {
        if ($kecAngin < 10) {
            return ['label' => 'Aman Berlayar',  'class' => 'success', 'icon' => 'check-circle-fill',       'color' => '#15803D', 'bg' => 'var(--accent-light)'];
        }
        if ($kecAngin < 15) {
            return ['label' => 'Waspada',         'class' => 'warning', 'icon' => 'exclamation-triangle-fill','color' => '#92400E', 'bg' => 'var(--warning-light)'];
        }
        return     ['label' => 'Berbahaya',       'class' => 'danger',  'icon' => 'x-circle-fill',           'color' => '#991B1B', 'bg' => 'var(--danger-light)'];
    }

    private function dataDummy(): array
    {
        return [
            'suhu'             => 29,
            'kondisi'          => 'Cerah berawan',
            'ikon'             => '02d',
            'ikon_url'         => 'https://openweathermap.org/img/wn/02d@2x.png',
            'kecepatan_angin'  => 4.8,
            'arah_angin'       => 'TL',
            'kelembapan'       => 78,
            'tinggi_ombak'     => '0.3 – 0.6 m',
            'status_layar'     => ['label' => 'Aman Berlayar', 'class' => 'success', 'icon' => 'check-circle-fill', 'color' => '#15803D', 'bg' => 'var(--accent-light)'],
            'terakhir_update'  => now()->format('H:i'),
            'lokasi'           => 'Perairan Cilacap',
            'koordinat'        => self::LAT . ', ' . self::LON,
            'error'            => true, // true = data dummy karena API error
        ];
    }
}
