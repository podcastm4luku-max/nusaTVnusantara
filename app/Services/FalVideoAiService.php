<?php

namespace App\Services;

use App\Models\BroadcastSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class FalVideoAiService
{
    public function getApiKey(): string
    {
        $dbKey = trim((string) BroadcastSetting::getValue('fal_api_key', ''));
        if ($dbKey !== '') {
            return $dbKey;
        }

        return trim((string) config('services.fal.key', ''));
    }

    public function getPresenterModel(): string
    {
        $dbModel = trim((string) BroadcastSetting::getValue('fal_presenter_model', ''));
        if ($dbModel === 'fal-ai/kling-video/v1/standard/ai-avatar') {
            $dbModel = 'fal-ai/kling-video/ai-avatar/v2/standard';
        }

        return $dbModel !== ''
            ? $dbModel
            : (string) config('services.fal.presenter_model', 'fal-ai/kling-video/ai-avatar/v2/standard');
    }

    public function getVideoModel(): string
    {
        $dbModel = trim((string) BroadcastSetting::getValue('fal_video_model', ''));

        return $dbModel !== ''
            ? $dbModel
            : (string) config('services.fal.video_model', 'fal-ai/kling-video/v1.6/standard/image-to-video');
    }

    public function isConfigured(): bool
    {
        return $this->getApiKey() !== '';
    }

    public function cleanSpokenScript(string $rawText): string
    {
        $text = trim((string) preg_replace('/^\/[^\s]+\s*/', '', $rawText));
        $text = trim((string) preg_replace('/^(tolong\s+)?(buatkan|buat|bikinkan|bikin)\s+(vidio|video|klip|berita)\s*[:\-]?\s*/iu', '', $text));
        $text = trim($text, " \t\n\r\0\x0B\"'“”‘’");

        return trim((string) preg_replace('/\s+/', ' ', $text));
    }

    /**
     * Synthesize Indonesian voiceover MP3 bytes (used for talking presenter audio_url).
     */
    public function synthesizeIndonesianTtsMp3(string $rawText): ?string
    {
        $cleanText = $this->cleanSpokenScript($rawText);
        if ($cleanText === '') {
            return null;
        }

        $cleanText = mb_substr($cleanText, 0, 1400);
        $chunks = $this->splitTtsChunks($cleanText, 175);
        $audioBuffer = '';

        foreach ($chunks as $chunk) {
            try {
                $res = Http::timeout(10)
                    ->withHeaders([
                        'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/125.0.0.0 Safari/537.36',
                        'Referer' => 'https://translate.google.com/',
                    ])
                    ->get('https://translate.google.com/translate_tts', [
                        'ie' => 'UTF-8',
                        'tl' => 'id',
                        'client' => 'tw-ob',
                        'ttsspeed' => '1',
                        'q' => $chunk,
                    ]);

                if ($res->successful() && strlen($res->body()) > 128) {
                    $audioBuffer .= $res->body();
                }
            } catch (\Throwable) {
                return null;
            }
        }

        return $audioBuffer !== '' ? $audioBuffer : null;
    }

    public function splitTtsChunks(string $text, int $maxLength = 175): array
    {
        $sentences = preg_split('/(?<=[.!?])\s+/', $text) ?: [$text];
        $chunks = [];
        $current = '';

        foreach ($sentences as $sentence) {
            $sentence = trim($sentence);
            if ($sentence === '') {
                continue;
            }

            if (mb_strlen($sentence) > $maxLength) {
                if ($current !== '') {
                    $chunks[] = $current;
                    $current = '';
                }
                $words = preg_split('/\s+/', $sentence) ?: [$sentence];
                $part = '';
                foreach ($words as $word) {
                    $candidate = $part === '' ? $word : ($part . ' ' . $word);
                    if (mb_strlen($candidate) > $maxLength && $part !== '') {
                        $chunks[] = $part;
                        $part = $word;
                    } else {
                        $part = $candidate;
                    }
                }
                if ($part !== '') {
                    $chunks[] = $part;
                }
                continue;
            }

            $candidate = $current === '' ? $sentence : ($current . ' ' . $sentence);
            if (mb_strlen($candidate) > $maxLength && $current !== '') {
                $chunks[] = $current;
                $current = $sentence;
            } else {
                $current = $candidate;
            }
        }

        if ($current !== '') {
            $chunks[] = $current;
        }

        return $chunks ?: [mb_substr($text, 0, $maxLength)];
    }

    protected function publicBaseUrl(string $appHost): string
    {
        $isLocal = str_contains($appHost, '127.0.0.1') || str_contains($appHost, 'localhost');
        if ($isLocal) {
            return rtrim(url('/'), '/');
        }

        return 'https://' . trim($appHost, '/');
    }

    /**
     * Prepare image URL (or base64 data URI when running on localhost) for fal.ai.
     */
    protected function prepareImageForFal(string $imageSource, string $appHost): string
    {
        $isLocal = str_contains($appHost, '127.0.0.1') || str_contains($appHost, 'localhost');

        // Base64 Data URI uploaded from browser
        if (str_starts_with($imageSource, 'data:image/')) {
            if ($isLocal) {
                return $imageSource;
            }

            if (preg_match('/^data:image\/(png|jpeg|jpg|webp);base64,(.+)$/s', $imageSource, $m)) {
                $ext = $m[1] === 'jpeg' ? 'jpg' : $m[1];
                $bytes = base64_decode($m[2], true);
                if ($bytes !== false && strlen($bytes) > 64) {
                    $dir = public_path('media-ai');
                    if (! is_dir($dir)) {
                        @mkdir($dir, 0755, true);
                    }
                    $this->cleanupOldMediaFiles($dir);
                    $filename = 'img-' . Str::random(16) . '.' . $ext;
                    file_put_contents($dir . DIRECTORY_SEPARATOR . $filename, $bytes);

                    return $this->publicBaseUrl($appHost) . '/media-ai/' . $filename;
                }
            }

            return $imageSource;
        }

        // Local public asset path (e.g. /images/tv/program-sport-ekonomi.jpg)
        if (str_starts_with($imageSource, '/')) {
            if ($isLocal) {
                $abs = public_path(ltrim($imageSource, '/'));
                if (is_file($abs)) {
                    $mime = mime_content_type($abs) ?: 'image/jpeg';

                    return 'data:' . $mime . ';base64,' . base64_encode((string) file_get_contents($abs));
                }
            }

            return $this->publicBaseUrl($appHost) . $imageSource;
        }

        return $imageSource;
    }

    /**
     * Prepare Indonesian narration MP3 URL (or data URI on localhost) for talking presenter models.
     */
    protected function prepareAudioForFal(string $scriptText, string $appHost): ?string
    {
        $mp3 = $this->synthesizeIndonesianTtsMp3($scriptText);
        if (! $mp3) {
            return null;
        }

        $isLocal = str_contains($appHost, '127.0.0.1') || str_contains($appHost, 'localhost');
        if ($isLocal) {
            return 'data:audio/mpeg;base64,' . base64_encode($mp3);
        }

        $dir = public_path('media-ai');
        if (! is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        $this->cleanupOldMediaFiles($dir);
        $filename = 'tts-' . Str::random(16) . '.mp3';
        file_put_contents($dir . DIRECTORY_SEPARATOR . $filename, $mp3);

        return $this->publicBaseUrl($appHost) . '/media-ai/' . $filename;
    }

    protected function cleanupOldMediaFiles(string $dir): void
    {
        try {
            $cutoff = time() - 7200; // Keep temporary AI media for 2 hours
            foreach (glob($dir . DIRECTORY_SEPARATOR . '*') ?: [] as $file) {
                if (is_file($file) && basename($file) !== '.gitignore' && filemtime($file) < $cutoff) {
                    @unlink($file);
                }
            }
        } catch (\Throwable) {
            // Non-blocking cleanup
        }
    }

    /**
     * Submit an asynchronous Photo-to-Video or Talking Presenter job to fal.ai Queue API.
     */
    public function submitJob(array $params, string $appHost): array
    {
        $apiKey = $this->getApiKey();
        if ($apiKey === '') {
            return [
                'ok' => false,
                'configured' => false,
                'message' => 'FAL_KEY belum dikonfigurasi. Jalankan perintah php artisan nusatv:video-ai --key="KEY_ANDA" di Terminal cPanel atau atur di Admin -> Pengaturan Stasiun & Live.',
            ];
        }

        $mode = (string) ($params['animation_mode'] ?? 'auto');
        $prompt = trim((string) ($params['prompt'] ?? ''));
        $imageSource = (string) ($params['image_source'] ?? '/images/tv/studio-hero.jpg');
        $aspectRatio = (string) ($params['aspect_ratio'] ?? '16:9');
        $durationRaw = (string) ($params['duration'] ?? '5d');
        $cameraMovement = (string) ($params['camera_movement'] ?? 'Handheld Liputan');
        $focalRegion = (string) ($params['focal_region'] ?? 'Subjek Utama');

        if ($mode === 'auto') {
            $mode = preg_match('/(presenter|pembaca|anchor|pemirsa|naskah|membaca|berbicara|bicara|wawancara|perempuan|wanita|pria|host|bmkg|laporan|berita)/i', $prompt)
                ? 'presenter'
                : 'video';
        }

        $imageUrl = $this->prepareImageForFal($imageSource, $appHost);

        if ($mode === 'presenter') {
            $model = $this->getPresenterModel();
            $audioUrl = $this->prepareAudioForFal($prompt, $appHost);

            if (! $audioUrl) {
                return [
                    'ok' => false,
                    'configured' => true,
                    'message' => 'Gagal menyiapkan audio narasi Bahasa Indonesia untuk model presenter.',
                ];
            }

            $input = [
                'image_url' => $imageUrl,
                'audio_url' => $audioUrl,
                'prompt' => 'Professional Indonesian TV news anchor speaking naturally in broadcast studio, realistic lip sync, subtle head movement and natural blinking. ' . mb_substr($prompt, 0, 260),
            ];
        } else {
            $model = $this->getVideoModel();
            preg_match('/(\d+)/', $durationRaw, $dm);
            $sec = isset($dm[1]) && (int) $dm[1] >= 8 ? '10' : '5';

            $enrichedPrompt = trim($prompt)
                . " | Camera movement: {$cameraMovement}. Focus on: {$focalRegion}. Natural journalistic broadcast realism, smooth frame continuity.";

            $usesStartImage = str_contains($model, 'v2.6') || str_contains($model, 'v3');
            $input = [
                'prompt' => mb_substr($enrichedPrompt, 0, 900),
                'duration' => $sec,
                'aspect_ratio' => in_array($aspectRatio, ['16:9', '9:16', '1:1'], true) ? $aspectRatio : '16:9',
            ];
            if ($usesStartImage) {
                $input['start_image_url'] = $imageUrl;
            } else {
                $input['image_url'] = $imageUrl;
            }
        }

        $endpoint = 'https://queue.fal.run/' . ltrim($model, '/');

        try {
            $res = Http::timeout(25)
                ->withHeaders([
                    'Authorization' => 'Key ' . $apiKey,
                    'Content-Type' => 'application/json',
                ])
                ->post($endpoint, $input);

            if (! $res->successful()) {
                $errDetail = $res->json('detail') ?: $res->json('message') ?: mb_substr($res->body(), 0, 240);
                $errText = is_string($errDetail) ? $errDetail : json_encode($errDetail);
                $lowerErr = strtolower((string) $errText);

                if (str_contains($lowerErr, 'balance') || str_contains($lowerErr, 'credit') || $res->status() === 402) {
                    $friendly = 'Saldo kredit fal.ai belum terisi / habis. Silakan top up di https://fal.ai/dashboard/billing.';
                } elseif ($res->status() === 401 || $res->status() === 403) {
                    $friendly = 'API Key fal.ai ditolak (HTTP ' . $res->status() . '). Pastikan API Key asli dari fal.ai sudah disimpan di Admin → Pengaturan Stasiun & Live.';
                } else {
                    $friendly = 'fal.ai menolak permintaan (HTTP ' . $res->status() . ' • ' . $model . '): ' . $errText;
                }

                return [
                    'ok' => false,
                    'configured' => true,
                    'model' => $model,
                    'message' => $friendly,
                ];
            }

            $data = $res->json();

            return [
                'ok' => true,
                'configured' => true,
                'mode' => $mode,
                'model' => $model,
                'request_id' => $data['request_id'] ?? null,
                'status' => $data['status'] ?? 'IN_QUEUE',
                'status_url' => $data['status_url'] ?? null,
                'response_url' => $data['response_url'] ?? null,
            ];
        } catch (\Throwable $e) {
            return [
                'ok' => false,
                'configured' => true,
                'model' => $model,
                'message' => 'Gagal terhubung ke server fal.ai: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Poll a queued fal.ai job status and fetch the final MP4 video URL when complete.
     */
    public function pollJob(string $statusUrl, string $responseUrl): array
    {
        $apiKey = $this->getApiKey();
        if ($apiKey === '') {
            return ['ok' => false, 'status' => 'FAILED', 'message' => 'FAL_KEY belum diatur.'];
        }

        // Strict SSRF allowlist: only queue.fal.run URLs
        if (! str_starts_with($statusUrl, 'https://queue.fal.run/') || ! str_starts_with($responseUrl, 'https://queue.fal.run/')) {
            return ['ok' => false, 'status' => 'FAILED', 'message' => 'URL status fal.ai tidak valid.'];
        }

        try {
            $statusRes = Http::timeout(15)
                ->withHeaders(['Authorization' => 'Key ' . $apiKey])
                ->get($statusUrl, ['logs' => 1]);

            if (! $statusRes->successful()) {
                return [
                    'ok' => false,
                    'status' => 'FAILED',
                    'message' => 'Gagal memeriksa status render (HTTP ' . $statusRes->status() . ').',
                ];
            }

            $statusData = $statusRes->json();
            $status = strtoupper((string) ($statusData['status'] ?? 'IN_QUEUE'));

            if ($status === 'COMPLETED') {
                $resultRes = Http::timeout(20)
                    ->withHeaders(['Authorization' => 'Key ' . $apiKey])
                    ->get($responseUrl);

                if (! $resultRes->successful()) {
                    return [
                        'ok' => false,
                        'status' => 'FAILED',
                        'message' => 'Render selesai tetapi gagal mengambil hasil video (HTTP ' . $resultRes->status() . ').',
                    ];
                }

                $resultData = $resultRes->json();
                $videoUrl = $resultData['video']['url']
                    ?? $resultData['data']['video']['url']
                    ?? $resultData['output']['video']['url']
                    ?? null;

                if (! $videoUrl) {
                    return [
                        'ok' => false,
                        'status' => 'FAILED',
                        'message' => 'Respons fal.ai selesai tetapi URL video MP4 tidak ditemukan.',
                    ];
                }

                return [
                    'ok' => true,
                    'status' => 'COMPLETED',
                    'video_url' => $videoUrl,
                ];
            }

            $logs = collect($statusData['logs'] ?? [])
                ->pluck('message')
                ->filter()
                ->last();

            return [
                'ok' => true,
                'status' => $status,
                'queue_position' => $statusData['queue_position'] ?? null,
                'log' => $logs,
            ];
        } catch (\Throwable $e) {
            return [
                'ok' => false,
                'status' => 'FAILED',
                'message' => 'Kesalahan saat memeriksa status fal.ai: ' . $e->getMessage(),
            ];
        }
    }
}
