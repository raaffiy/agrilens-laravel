<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Ai\AnalyzeImageRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;
use Throwable;

class AiController extends Controller
{
    /**
     * Analyze a plant or soil image via Groq Vision API.
     */
    public function analyzeImage(AnalyzeImageRequest $request): JsonResponse
    {
        $apiKey = config('services.groq.api_key');

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $base64 = base64_encode($file->getContent());
            $mediaType = $file->getMimeType() ?: 'image/jpeg';
        } else {
            $base64 = $request->validated('base64');
            $mediaType = $request->validated('mediaType');
        }

        if (! $apiKey) {
            return response()->json([
                'success' => false,
                'error' => 'GROQ_API_KEY belum dikonfigurasi pada server.',
            ], 500);
        }

        try {
            $response = Http::timeout(30)
                ->withToken($apiKey)
                ->post('https://api.groq.com/openai/v1/chat/completions', [
                    'model' => 'meta-llama/llama-4-scout-17b-16e-instruct',
                    'messages' => [
                        [
                            'role' => 'user',
                            'content' => [
                                [
                                    'type' => 'image_url',
                                    'image_url' => [
                                        'url' => "data:{$mediaType};base64,{$base64}",
                                    ],
                                ],
                                [
                                    'type' => 'text',
                                    'text' => "Analisis gambar ini dengan aturan ketat:\n"
                                        . "1. Validasi: Periksa apakah objek utama adalah tanaman (pohon, sayur, bunga, daun) atau tanah.\n"
                                        . "2. Jika objek utama BUKAN tanaman atau tanah (misalnya manusia, kendaraan, bangunan, hewan, barang elektronik, atau objek lainnya), berikan jawaban persis seperti ini: \"ERROR: BUKAN_TANAMAN_ATAU_TANAH\".\n"
                                        . "3. Jika objek utama adalah TANAH: Berikan deskripsi detail tentang jenis tanah tersebut, kondisinya, dan berikan rekomendasi tanaman apa saja yang cocok ditanam di tanah tersebut.\n"
                                        . "4. Jika objek utama adalah TANAMAN: Berikan deskripsi detail tentang jenis tanaman tersebut, kondisinya (sehat/sakit), dan berikan solusi atau masukan perawatan yang tepat untuk tanaman tersebut.\n"
                                        . '5. Berikan jawaban dalam Bahasa Indonesia yang ramah dan profesional.',
                                ],
                            ],
                        ],
                    ],
                    'max_tokens' => 1000,
                ]);

            if (! $response->successful()) {
                $errorMsg = $response->json('error.message') ?? 'Gagal menganalisis gambar melalui Groq AI.';

                return response()->json([
                    'success' => false,
                    'error' => $errorMsg,
                ], 502);
            }

            $text = $response->json('choices.0.message.content', '');

            return response()->json([
                'success' => true,
                'text' => $text,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'error' => 'Koneksi layanan AI gagal: ' . $e->getMessage(),
            ], 502);
        }
    }

    /**
     * Generate 5 agricultural multiple-choice quiz questions via Groq AI with reliable fallback.
     */
    public function generateQuiz(): JsonResponse
    {
        $apiKey = config('services.groq.api_key');

        if ($apiKey) {
            try {
                $response = Http::timeout(20)
                    ->withToken($apiKey)
                    ->post('https://api.groq.com/openai/v1/chat/completions', [
                        'model' => 'llama-3.3-70b-versatile',
                        'messages' => [
                            [
                                'role' => 'system',
                                'content' => 'Anda adalah pakar pertanian dan edukasi. Tugas Anda adalah membuat soal kuis yang edukatif dan menarik.',
                            ],
                            [
                                'role' => 'user',
                                'content' => 'Buatlah 5 soal kuis pilihan ganda tentang pertanian (budidaya tanaman, teknologi pertanian, pupuk, hama, dll) dalam format JSON murni dengan key "questions" berisi array of objects: {"q": "Pertanyaan", "a": ["A", "B", "C", "D"], "correct": 0, "emoji": "🌿"}.',
                            ],
                        ],
                        'response_format' => ['type' => 'json_object'],
                    ]);

                if ($response->successful()) {
                    $content = $response->json('choices.0.message.content', '');
                    $parsed = json_decode($content, true);

                    if (is_array($parsed)) {
                        $quizData = isset($parsed[0])
                            ? $parsed
                            : ($parsed['questions'] ?? $parsed['quizzes'] ?? reset($parsed));

                        if (is_array($quizData) && count($quizData) > 0) {
                            return response()->json([
                                'success' => true,
                                'source' => 'ai',
                                'data' => array_values($quizData),
                            ]);
                        }
                    }
                }
            } catch (Throwable) {
                // Fall back to curated questions when offline or rate-limited
            }
        }

        return response()->json([
            'success' => true,
            'source' => 'fallback',
            'data' => $this->fallbackQuizQuestions(),
        ]);
    }

    /**
     * Curated Indonesian agriculture quiz questions used when AI API is unavailable.
     *
     * @return list<array<string, mixed>>
     */
    private function fallbackQuizQuestions(): array
    {
        return [
            [
                'q' => 'Unsur hara makro apa yang paling berperan penting dalam merangsang pertumbuhan daun dan batang tanaman?',
                'a' => ['Nitrogen (N)', 'Fosfor (P)', 'Kalium (K)', 'Kalsium (Ca)'],
                'correct' => 0,
                'emoji' => '🌿',
            ],
            [
                'q' => 'Mikroorganisme starter yang umum digunakan untuk mempercepat fermentasi kompos daun kering adalah?',
                'a' => ['EM4', 'Urea', 'Fungisida', 'NPK 16-16-16'],
                'correct' => 0,
                'emoji' => '♻️',
            ],
            [
                'q' => 'Berapa lama rata-rata kebutuhan sinar matahari langsung harian untuk tanaman cabai agar tumbuh produktif?',
                'a' => ['1–2 jam', '6–8 jam', '14–16 jam', 'Tanpa sinar matahari'],
                'correct' => 1,
                'emoji' => '🌶️',
            ],
            [
                'q' => 'Perbandingan pengenceran yang umum dianjurkan sebelum menyemprotkan Pupuk Organik Cair (POC) ke tanaman adalah?',
                'a' => ['1:1', '1:2', '1:10', 'Tanpa pengenceran'],
                'correct' => 2,
                'emoji' => '💧',
            ],
            [
                'q' => 'Teknologi pertanian yang memanfaatkan sensor kelembapan tanah dan drone pemetaan lahan termasuk dalam konsep?',
                'a' => ['Smart Farming', 'Tebang Bakar', 'Monokultur Tradisional', 'Ladang Berpindah'],
                'correct' => 0,
                'emoji' => '🚁',
            ],
        ];
    }
}

