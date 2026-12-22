<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class BpsService
{
    /**
     * Mengambil data statistik dari API BPS.
     *
     * @param int $variableId ID variabel BPS
     * @param int $periodId   ID periode BPS
     * @return array
     */
    public function getStatistics(
        int $variableId,
        int $periodId
    ): array {
        $apiKey = config('services.bps.api_key');
        $domain = config('services.bps.domain');
        $baseUrl = config('services.bps.base_url');

        if (empty($apiKey)) {
            throw new RuntimeException(
                'BPS API Key belum dikonfigurasi.'
            );
        }

        if (empty($domain) || empty($baseUrl)) {
            throw new RuntimeException(
                'Konfigurasi domain atau URL API BPS belum lengkap.'
            );
        }

        $baseUrl = rtrim($baseUrl, '/') . '/';

        $url = $baseUrl
            . "list/model/data/domain/{$domain}"
            . "/var/{$variableId}"
            . "/th/{$periodId}"
            . "/key/{$apiKey}";

        try {
            $response = Http::connectTimeout(10)
                ->timeout(30)
                ->acceptJson()
                ->get($url, [
                    'lang' => 'ind',
                ]);

            if ($response->failed()) {
                Log::error('BPS HTTP request failed', [
                    'status' => $response->status(),
                    'variable_id' => $variableId,
                    'period_id' => $periodId,
                ]);

                throw new RuntimeException(
                    'BPS mengembalikan HTTP '
                    . $response->status()
                );
            }

            $data = $response->json();

            if (!is_array($data)) {
                throw new RuntimeException(
                    'Respons API BPS bukan JSON yang valid.'
                );
            }

            if (($data['status'] ?? null) !== 'OK') {
                $message = $data['message']
                    ?? 'Status respons API BPS tidak OK.';

                Log::warning('BPS API returned non-OK status', [
                    'variable_id' => $variableId,
                    'period_id' => $periodId,
                    'message' => $message,
                ]);

                throw new RuntimeException($message);
            }

            if (
                !isset($data['vervar']) ||
                !is_array($data['vervar']) ||
                !isset($data['datacontent']) ||
                !is_array($data['datacontent'])
            ) {
                Log::error('Invalid BPS response structure', [
                    'variable_id' => $variableId,
                    'period_id' => $periodId,
                    'has_vervar' => isset($data['vervar']),
                    'has_datacontent' => isset($data['datacontent']),
                ]);

                throw new RuntimeException(
                    'Struktur respons BPS tidak sesuai. '
                    . 'Data vervar atau datacontent tidak ditemukan.'
                );
            }

            return $data;

        } catch (Throwable $e) {
            Log::error('BPS service error', [
                'variable_id' => $variableId,
                'period_id' => $periodId,
                'message' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
