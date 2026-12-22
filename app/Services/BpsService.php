<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class BpsService
{
    public function getStatistics(int $variableId, int $periodId): array
    {
        $apiKey = config('services.bps.api_key');
        $domain = config('services.bps.domain');
        $baseUrl = rtrim(config('services.bps.base_url'), '/') . '/';

        if (empty($apiKey)) {
            throw new RuntimeException('BPS API Key belum dikonfigurasi.');
        }

        $url = $baseUrl
            . "list/model/data/domain/{$domain}"
            . "/var/{$variableId}"
            . "/th/{$periodId}"
            . "/key/{$apiKey}";

        $response = Http::timeout(30)
            ->acceptJson()
            ->get($url, [
                'lang' => 'ind',
            ]);

        if ($response->failed()) {
            Log::error('BPS HTTP error', [
                'status' => $response->status(),
                'body' => $response->body(),
                'variable_id' => $variableId,
                'period_id' => $periodId,
            ]);

            throw new RuntimeException(
                'BPS mengembalikan HTTP ' . $response->status()
            );
        }

        $data = $response->json();

        if (!is_array($data)) {
            throw new RuntimeException('Respons BPS bukan JSON valid.');
        }

        if (($data['status'] ?? null) !== 'OK') {
            throw new RuntimeException(
                $data['message'] ?? 'Status respons BPS tidak OK.'
            );
        }

        // Respons BPS langsung berada di root JSON.
        if (
            !isset($data['vervar']) ||
            !isset($data['datacontent'])
        ) {
            Log::error('Struktur respons BPS tidak sesuai', [
                'variable_id' => $variableId,
                'period_id' => $periodId,
                'response' => $data,
            ]);

            throw new RuntimeException(
                'Data vervar atau datacontent tidak ditemukan.'
            );
        }

        return $data;
    }
}
