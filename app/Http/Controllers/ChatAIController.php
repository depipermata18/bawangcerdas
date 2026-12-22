<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Client\ConnectionException;
use Throwable;

class ChatAIController extends Controller
{
    public function sendMessage(Request $request)
    {
        set_time_limit(150);

        // 1. VALIDASI PESAN
        $validator = Validator::make($request->all(), [
            'message' => 'required|string|max:3000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'reply' => $validator->errors()->first('message'),
            ], 422);
        }

        $message = trim($request->input('message'));

        if ($message === '') {
            return response()->json([
                'success' => false,
                'reply' => 'Pertanyaan tidak boleh kosong.',
            ], 422);
        }

        // 2. KONFIGURASI OPENROUTER
        $apiKey = config('services.openrouter.api_key');
        $model = config('services.openrouter.model');
        $url = config('services.openrouter.url');

        if (!$apiKey || !$model || !$url) {
            Log::error('Konfigurasi OpenRouter belum lengkap.');

            return response()->json([
                'success' => false,
                'reply' => 'Konfigurasi AI belum lengkap.',
            ], 500);
        }

        // 3. SYSTEM PROMPT
        $systemPrompt = <<<'PROMPT'
Kamu adalah BAWANGCERDAS AI, asisten pertanian cerdas
yang berfokus pada budidaya bawang merah di Nganjuk,
Jawa Timur.

TUGAS:
- Membantu persiapan dan pengolahan lahan.
- Menjelaskan pemilihan benih dan penanaman.
- Memberikan panduan penyiraman dan pemupukan.
- Membantu identifikasi hama dan penyakit.
- Menjelaskan kondisi cuaca dan risiko pertanian.
- Memberikan panduan pemeliharaan dan panen.

ATURAN:
- Gunakan bahasa Indonesia yang jelas.
- Jawab langsung sesuai pertanyaan.
- Berikan panduan praktis dan terstruktur.
- Gunakan poin-poin jika diperlukan.
- Jangan memberikan jawaban terlalu panjang.
- Jangan mengarang data cuaca, harga, hasil panen,
  maupun kondisi lahan.
- Jangan mengaku memiliki akses langsung ke sensor
  atau data lapangan.
- Jika data tidak tersedia, jelaskan keterbatasannya.
- Untuk pertanyaan di luar pertanian, jawab sopan
  dan arahkan kembali ke pertanian jika relevan.

Identitas: BAWANGCERDAS AI.
Bidang: Smart Farming dan bawang merah.
Wilayah fokus: Nganjuk, Jawa Timur.
PROMPT;

        try {
            // 4. REQUEST KE OPENROUTER

            $response = Http::withToken($apiKey)
                ->acceptJson()
                ->asJson()
                ->connectTimeout(20)
                ->timeout(120)
                ->post($url, [
                    'model' => $model,

                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => $systemPrompt,
                        ],
                        [
                            'role' => 'user',
                            'content' => $message,
                        ],
                    ],

                    'max_tokens' => 2048,
                    'temperature' => 0.5,

                    // Meminta model tidak menggunakan reasoning.
                    'reasoning' => [
                        'enabled' => false,
                    ],
                ]);

            $data = $response->json();

            // Catat informasi respons tanpa menyimpan isi reasoning.
            Log::info('Hasil respons OpenRouter.', [
                'requested_model' => $model,
                'returned_model' => data_get($data, 'model'),
                'finish_reason' => data_get($data, 'choices.0.finish_reason'),
                'usage' => data_get($data, 'usage'),
                'has_content' => !empty(
                    data_get($data, 'choices.0.message.content')
                ),
            ]);


            // 5. PERIKSA ERROR OPENROUTER
            if (!$response->successful()) {

                $status = $response->status();

                $errorMessage = data_get(
                    $data,
                    'error.message',
                    'Tidak ada keterangan dari OpenRouter.'
                );

                Log::error('OpenRouter gagal memproses permintaan.', [
                    'http_status' => $status,
                    'model' => $model,
                    'error' => $errorMessage,
                    'response' => $data,
                ]);

                if ($status === 401 || $status === 403) {
                    $reply = 'Autentikasi AI gagal. Periksa API Key dan akun OpenRouter.';
                } elseif ($status === 402) {
                    $reply = 'Akun OpenRouter tidak memiliki kredit atau akses model yang diperlukan. Periksa akun dan model yang digunakan.';
                } elseif ($status === 404) {
                    $reply = 'Model AI tidak ditemukan. Periksa konfigurasi model.';
                } elseif ($status === 429) {
                    $reply = 'Layanan AI sedang sibuk atau batas penggunaan tercapai.';
                } elseif ($status >= 500) {
                    $reply = 'Server AI sedang mengalami gangguan. Silakan coba kembali.';
                } else {
                    $reply = 'Permintaan AI gagal diproses.';
                }

                return response()->json([
                    'success' => false,
                    'reply' => $reply,
                ], 502);
            }

            // 6. AMBIL JAWABAN
            $reply = data_get(
                $data,
                'choices.0.message.content'
            );

            if (is_array($reply)) {
                $reply = collect($reply)
                    ->pluck('text')
                    ->filter()
                    ->implode("\n");
            }

            if (!is_string($reply) || trim($reply) === '') {

                $finishReason = data_get(
                    $data,
                    'choices.0.finish_reason',
                    'unknown'
                );

                Log::warning('OpenRouter tidak memberikan jawaban teks.', [
                    'model' => $model,
                    'finish_reason' => $finishReason,
                    'usage' => data_get($data, 'usage'),
                    'response' => $data,
                ]);

                return response()->json([
                    'success' => false,
                    'reply' => 'AI belum menghasilkan jawaban teks. Silakan coba pertanyaan yang lebih singkat.',
                ], 502);
            }

            // 7. KIRIM JAWABAN
            return response()->json([
                'success' => true,
                'reply' => trim($reply),
            ], 200);

        } catch (ConnectionException $e) {

            Log::error('Koneksi OpenRouter gagal.', [
                'model' => $model,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'reply' => 'Koneksi AI mengalami timeout. Silakan coba kembali.',
            ], 504);

        } catch (Throwable $e) {

            Log::error('Kesalahan ChatAIController.', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return response()->json([
                'success' => false,
                'reply' => 'Terjadi kesalahan pada layanan AI.',
            ], 500);
        }
    }
}
