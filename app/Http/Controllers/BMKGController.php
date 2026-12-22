<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class BMKGController extends Controller
{
    /**
     * Mengambil prakiraan cuaca BMKG berdasarkan kode ADM4 desa.
     *
     * Contoh:
     * /api/weather/bmkg?adm4=35.18.01.2001
     *
     * Catatan:
     * Kode di atas hanya contoh format, bukan kode desa
     * yang sudah diverifikasi untuk Nganjuk.
     */
    public function forecast(Request $request)
    {
        $validated = $request->validate([
            'adm4' => [
                'required',
                'string',
                'regex:/^\d{2}\.\d{2}\.\d{2}\.\d{4}$/',
            ],
        ]);

        $adm4 = $validated['adm4'];

        $cacheKey = 'bmkg_forecast_' . str_replace('.', '_', $adm4);

        try {
            $data = Cache::remember(
                $cacheKey,
                now()->addMinutes(30),
                function () use ($adm4) {
                    $response = Http::acceptJson()
                        ->timeout(20)
                        ->retry(2, 500)
                        ->get(
                            'https://api.bmkg.go.id/publik/prakiraan-cuaca',
                            ['adm4' => $adm4]
                        );

                    $response->throw();

                    return $response->json();
                }
            );

            return response()->json([
                'success' => true,
                'location' => $data['lokasi'] ?? null,
                'adm4' => $adm4,
                'source' => 'BMKG',
                'attribution' => 'BMKG (Badan Meteorologi, Klimatologi, dan Geofisika)',
                'updated_at' => now()->toIso8601String(),
                'data' => $data,
            ]);

        } catch (\Throwable $e) {
            Log::error('BMKG forecast error', [
                'adm4' => $adm4,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'source' => 'BMKG',
                'message' => 'Prakiraan cuaca BMKG belum tersedia. Periksa kode desa atau coba kembali nanti.',
            ], 503);
        }
    }
}
