<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class WeatherController extends Controller
{
    public function index()
    {
        try {
            $data = Cache::remember('nganjuk_weather', 900, function () {
                $response = Http::timeout(20)->get(
                    'https://api.open-meteo.com/v1/forecast',
                    [
                        'latitude' => (float) env('NGANJUK_LATITUDE', -7.60),
                        'longitude' => (float) env('NGANJUK_LONGITUDE', 111.90),
                        'current' => 'temperature_2m,relative_humidity_2m,precipitation,wind_speed_10m,weather_code',
                        'daily' => 'temperature_2m_max,temperature_2m_min,precipitation_sum,relative_humidity_2m_mean',
                        'timezone' => 'Asia/Jakarta',
                        'forecast_days' => 3,
                    ]
                );

                $response->throw();

                return $response->json();
            });

            return response()->json([
                'success' => true,
                'location' => 'Kabupaten Nganjuk',
                'source' => 'Open-Meteo',
                'data' => $data,
            ]);

        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data cuaca.',
            ], 503);
        }
    }

    public function currentLocation(Request $request)
    {
        $validated = $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        try {
            $response = Http::timeout(20)->get(
                'https://api.open-meteo.com/v1/forecast',
                [
                    'latitude' => $validated['latitude'],
                    'longitude' => $validated['longitude'],
                    'current' => 'temperature_2m,relative_humidity_2m,precipitation,wind_speed_10m,weather_code',
                    'timezone' => 'Asia/Jakarta',
                ]
            );

            $response->throw();

            return response()->json([
                'success' => true,
                'source' => 'Open-Meteo',
                'data' => $response->json(),
            ]);

        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Data cuaca lokasi saat ini belum tersedia.',
            ], 503);
        }
    }
}
