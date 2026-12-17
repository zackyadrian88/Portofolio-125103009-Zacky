<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Throwable;

class ExternalApiService
{
    private const WILAYAH_BASE_URL = 'https://emsifa.github.io/api-wilayah-indonesia/api';
    private const OPEN_METEO_URL = 'https://api.open-meteo.com/v1/forecast';

    /**
     * Fetch Indonesian provinces from Emsifa API with graceful offline fallback.
     */
    public function getProvinces(): array
    {
        return $this->fetchJsonArray(self::WILAYAH_BASE_URL . '/provinces.json');
    }

    /**
     * Fetch Indonesian regencies/cities for a given numeric province ID.
     */
    public function getRegencies(string $provinceId): array
    {
        if (! preg_match('/^\d+$/', $provinceId)) {
            return [];
        }

        return $this->fetchJsonArray(self::WILAYAH_BASE_URL . "/regencies/{$provinceId}.json");
    }

    /**
     * Fetch current Jakarta weather metrics from Open-Meteo, returning null on failure.
     */
    public function getJakartaWeather(): ?array
    {
        try {
            $response = Http::timeout(5)->get(self::OPEN_METEO_URL, [
                'latitude' => -6.21,
                'longitude' => 106.85,
                'current' => 'temperature_2m,wind_speed_10m',
            ]);

            if (! $response->successful()) {
                return null;
            }

            $temperature = $response->json('current.temperature_2m');
            if (! is_numeric($temperature)) {
                return null;
            }

            return [
                'lokasi' => 'Jakarta',
                'temperature' => $temperature,
                'wind_speed' => $response->json('current.wind_speed_10m'),
                'unit_temp' => $response->json('current_units.temperature_2m', '°C'),
                'unit_wind' => $response->json('current_units.wind_speed_10m', 'km/h'),
            ];
        } catch (Throwable) {
            return null;
        }
    }

    private function fetchJsonArray(string $url): array
    {
        try {
            $response = Http::timeout(5)->get($url);

            if (! $response->successful()) {
                return [];
            }

            $data = $response->json();

            return is_array($data) ? $data : [];
        } catch (Throwable) {
            return [];
        }
    }
}
