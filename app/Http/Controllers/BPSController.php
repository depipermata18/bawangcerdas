<?php

namespace App\Http\Controllers;

use App\Services\BpsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Throwable;

class BPSController extends Controller
{
    private const VAR_HARVEST_AREA = 249;
    private const VAR_PRODUCTION = 250;

    private const PERIODS = [
        2023 => 123,
        2024 => 124,
        2025 => 125,
    ];

    public function __construct(
        private BpsService $bpsService
    ) {}

    /**
     * Endpoint umum untuk mengambil data mentah BPS.
     *
     * Contoh:
     * /api/bps/statistics?var_id=249&period_id=124
     */
    public function statistics(Request $request)
    {
        $validated = $request->validate([
            'var_id' => 'required|integer|in:249,250',
            'period_id' => 'required|integer|in:123,124,125',
        ]);

        try {
            $data = $this->getBpsResponse(
                (int) $validated['var_id'],
                (int) $validated['period_id']
            );

            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        } catch (Throwable $e) {
            Log::error('BPS statistics error', [
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data dari API BPS.',
                'error' => $e->getMessage(),
            ], 502);
        }
    }

    /**
     * Endpoint data luas panen dan produksi bawang merah.
     *
     * Contoh:
     * /api/bps/shallot-statistics?year=2024
     */
    public function shallotStatistics(Request $request)
    {
        $validated = $request->validate([
            'year' => 'nullable|integer|in:2023,2024,2025',
        ]);

        $year = (int) ($validated['year'] ?? 2024);
        $periodId = self::PERIODS[$year];

        try {
            $result = Cache::remember(
                "bps_shallot_v3_{$year}",
                now()->addHours(12),
                function () use ($periodId, $year) {
                    $areaData = $this->getBpsResponse(
                        self::VAR_HARVEST_AREA,
                        $periodId
                    );

                    $productionData = $this->getBpsResponse(
                        self::VAR_PRODUCTION,
                        $periodId
                    );

                    return $this->formatShallotData(
                        $areaData,
                        $productionData,
                        $year
                    );
                }
            );

            return response()->json([
                'success' => true,
                'year' => $year,
                'source' => 'Badan Pusat Statistik (BPS)',
                'units' => [
                    'harvest_area' => 'Ha',
                    'production' => 'Kuintal',
                    'production_ton' => 'Ton',
                    'productivity' => 'Kuintal/Ha',
                ],
                'total_districts' => count($result),
                'data' => $result,
            ]);
        } catch (Throwable $e) {
            Log::error('BPS shallot statistics error', [
                'year' => $year,
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'year' => $year,
                'message' => 'Gagal mengambil data statistik bawang merah dari BPS.',
                'error' => $e->getMessage(),
            ], 502);
        }
    }

    /**
     * Mengambil data mentah BPS dengan cache.
     */
    private function getBpsResponse(
        int $variableId,
        int $periodId
    ): array {
        $cacheKey = "bps_raw_v1_{$variableId}_{$periodId}";

        return Cache::remember(
            $cacheKey,
            now()->addHours(12),
            function () use ($variableId, $periodId) {
                return $this->bpsService->getStatistics(
                    $variableId,
                    $periodId
                );
            }
        );
    }

    /**
     * Menggabungkan data luas panen dan produksi
     * berdasarkan kode kecamatan pada datacontent BPS.
     */
    private function formatShallotData(
        array $areaData,
        array $productionData,
        int $year
    ): array {
        $districts = $areaData['vervar'] ?? [];

        $areaContent = $areaData['datacontent'] ?? [];
        $productionContent = $productionData['datacontent'] ?? [];

        $periodId = self::PERIODS[$year];

        $results = [];

        foreach ($districts as $district) {
            $districtId = (int) ($district['val'] ?? 0);

            // Lewati data tidak valid dan baris agregat Kabupaten.
            if ($districtId <= 0 || $districtId === 21) {
                continue;
            }

            /*
             * FORMAT KUNCI DATACONTENT BPS YANG BENAR:
             *
             * Kecamatan + ID Variabel + turvar(0)
             * + ID Periode + turtahun(0)
             *
             * Contoh Sawahan tahun 2024:
             * Luas panen    = 1 + 249 + 0 + 124 + 0
             *               = 124901240
             *
             * Produksi      = 1 + 250 + 0 + 124 + 0
             *               = 125001240
             */

            $areaKey = "{$districtId}2490{$periodId}0";

            $productionKey = "{$districtId}2500{$periodId}0";

            $areaRaw = $areaContent[$areaKey] ?? null;

            $productionRaw = $productionContent[$productionKey] ?? null;

            $area = $this->parseBpsValue($areaRaw);

            $production = $this->parseBpsValue($productionRaw);

            // Produktivitas = produksi kuintal / luas panen hektare.
            $productivity = null;

            if (
                $area !== null &&
                $area > 0 &&
                $production !== null
            ) {
                $productivity = round($production / $area, 2);
            }

            // 1 ton = 10 kuintal.
            $productionTon = $production !== null
                ? round($production / 10, 2)
                : null;

            $results[] = [
                'district_id' => $districtId,

                'district_name' => strip_tags(
                    (string) ($district['label'] ?? '')
                ),

                'harvest_area_ha' => $area,

                'production_quintal' => $production,

                'production_ton' => $productionTon,

                'productivity_quintal_per_ha' => $productivity,
            ];

            // Log untuk memastikan kunci dan nilai berhasil dibaca.
            Log::debug('BPS district data check', [
                'year' => $year,
                'district' => $district['label'] ?? null,
                'area_key' => $areaKey,
                'area_raw' => $areaRaw,
                'production_key' => $productionKey,
                'production_raw' => $productionRaw,
            ]);
        }

        return $results;
    }

    /**
     * Mengubah nilai BPS menjadi angka.
     * Nilai "-", null, atau kosong tetap dianggap tidak tersedia.
     */
    private function parseBpsValue(mixed $value): ?float
    {
        if (
            $value === null ||
            $value === '' ||
            $value === '-'
        ) {
            return null;
        }

        if (!is_numeric($value)) {
            return null;
        }

        return (float) $value;
    }
}
