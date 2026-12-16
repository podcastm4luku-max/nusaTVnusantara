<?php

namespace App\Services;

use App\Models\BroadcastSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiportVideoAiService
{
    public function getBaseUrl(): string
    {
        $base = trim((string) config('services.aiport.base_url', 'https://aiport.id'));

        return rtrim($base !== '' ? $base : 'https://aiport.id', '/');
    }

    public function getApiKey(): string
    {
        $dbKey = trim((string) BroadcastSetting::getValue('aiport_api_key', ''));
        if ($dbKey !== '') {
            return $dbKey;
        }

        return trim((string) config('services.aiport.key', ''));
    }

    public function getVideoModel(): string
    {
        $dbModel = trim((string) BroadcastSetting::getValue('aiport_video_model', ''));

        return $dbModel !== ''
            ? $dbModel
            : (string) config('services.aiport.model', 'minimax-h3-enhanced-img2video');
    }

    public function getResolution(): string
    {
        $dbRes = trim((string) BroadcastSetting::getValue('aiport_video_resolution', ''));
        $res = $dbRes !== ''
            ? $dbRes
            : (string) config('services.aiport.resolution', '720p');

        return in_array($res, ['480p', '720p', '1080p'], true) ? $res : '720p';
    }

    public function isConfigured(): bool
    {
        return $this->getApiKey() !== '';
    }

    /**
     * Step 1: Upload first frame image to AIport (POST /v1/image/upload).
     *
     * @return array{ok: bool, url?: string, message?: string}
     */
    public function uploadFirstFrame(string $imageSource, string $apiKey): array
    {
        $baseUrl = $this->getBaseUrl();
        $trimmed = trim($imageSource);

        // Reuse URL directly if already hosted on AIport
        if (str_starts_with($trimmed, $baseUrl . '/')) {
            return ['ok' => true, 'url' => $trimmed];
        }

        $bytes = null;
        $filename = 'frame-' . Str::random(10) . '.jpg';

        if (str_starts_with($trimmed, 'data:image/')) {
            if (preg_match('/^data:image\/(png|jpeg|jpg|webp);base64,(.+)$/s', $trimmed, $m)) {
                $ext = $m[1] === 'jpeg' ? 'jpg' : $m[1];
                $decoded = base64_decode($m[2], true);
                if ($decoded !== false && strlen($decoded) > 64) {
                    $bytes = $decoded;
                    $filename = 'frame-' . Str::random(10) . '.' . $ext;
                }
            }
        } elseif (str_starts_with($trimmed, '/')) {
            $abs = public_path(ltrim($trimmed, '/'));
            if (is_file($abs)) {
                $bytes = (string) file_get_contents($abs);
                $ext = strtolower((string) pathinfo($abs, PATHINFO_EXTENSION)) ?: 'jpg';
                $filename = 'frame-' . Str::random(10) . '.' . $ext;
            }
        } elseif (preg_match('/^https?:\/\//i', $trimmed)) {
            try {
                $dl = Http::timeout(20)->get($trimmed);
                if ($dl->successful() && strlen($dl->body()) > 64) {
                    $bytes = $dl->body();
                    $ext = strtolower((string) pathinfo((string) parse_url($trimmed, PHP_URL_PATH), PATHINFO_EXTENSION));
                    if (! in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                        $ext = 'jpg';
                    }
                    $filename = 'frame-' . Str::random(10) . '.' . ($ext === 'jpeg' ? 'jpg' : $ext);
                } else {
                    // Fallback: let AIport fetch the public URL directly
                    return ['ok' => true, 'url' => $trimmed];
                }
            } catch (\Throwable) {
                return ['ok' => true, 'url' => $trimmed];
            }
        }

        if (! is_string($bytes) || strlen($bytes) <= 64) {
            return [
                'ok' => false,
                'message' => 'Foto sumber (First Frame) tidak ditemukan atau tidak valid untuk diunggah ke AIport.',
            ];
        }

        try {
            $res = Http::timeout(30)
                ->withToken($apiKey)
                ->attach('file', $bytes, $filename)
                ->post($baseUrl . '/v1/image/upload');

            if (! $res->successful()) {
                return [
                    'ok' => false,
                    'message' => $this->formatApiError($res->status(), $res->json(), $res->body(), 'upload first frame'),
                ];
            }

            $data = $res->json();
            $url = $data['url'] ?? $data['data']['url'] ?? null;

            if (! is_string($url) || trim($url) === '') {
                return [
                    'ok' => false,
                    'message' => 'Upload gambar ke AIport berhasil tetapi respons tidak mengembalikan field "url".',
                ];
            }

            return ['ok' => true, 'url' => trim($url)];
        } catch (\Throwable $e) {
            return [
                'ok' => false,
                'message' => 'Gagal mengunggah gambar ke AIport: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Step 2: Submit asynchronous Image-to-Video job to AIport (POST /v1/video/img2video).
     */
    public function submitJob(array $params): array
    {
        $apiKey = $this->getApiKey();
        if ($apiKey === '') {
            return [
                'ok' => false,
                'configured' => false,
                'provider' => 'aiport',
                'message' => 'AIPORT_API_KEY belum dikonfigurasi. Atur di Admin → Pengaturan Stasiun & Live atau jalankan: php artisan nusatv:video-ai --provider=aiport --aiport-key="KEY_ANDA" --test',
            ];
        }

        $mode = (string) ($params['animation_mode'] ?? 'auto');
        $prompt = trim((string) ($params['prompt'] ?? ''));
        $imageSource = (string) ($params['image_source'] ?? '/images/tv/studio-hero.jpg');
        $aspectRatio = (string) ($params['aspect_ratio'] ?? '16:9');
        $durationRaw = (string) ($params['duration'] ?? '5d');
        $resolution = (string) ($params['resolution'] ?? $this->getResolution());

        if (! in_array($resolution, ['480p', '720p', '1080p'], true)) {
            $resolution = $this->getResolution();
        }

        // Parse duration in seconds and clamp to AIport's supported 4s..15s range
        preg_match('/(\d+)/', $durationRaw, $dm);
        $durationSec = isset($dm[1]) ? (int) $dm[1] : 5;
        $durationSec = max(4, min(15, $durationSec));

        // Normalize aspect ratio for AIport
        $ratio = match ($aspectRatio) {
            '16:9', '9:16', '1:1', '4:3', '3:4' => $aspectRatio,
            '4:5' => '3:4',
            default => '16:9',
        };

        $upload = $this->uploadFirstFrame($imageSource, $apiKey);
        if (! ($upload['ok'] ?? false) || empty($upload['url'])) {
            return [
                'ok' => false,
                'configured' => true,
                'provider' => 'aiport',
                'message' => $upload['message'] ?? 'Gagal mengunggah gambar awal ke AIport.',
            ];
        }

        $model = $this->getVideoModel();
        $baseUrl = $this->getBaseUrl();

        $payload = [
            'prompt' => mb_substr($prompt !== '' ? $prompt : 'Presenter berita TV profesional berbicara natural di studio siaran.', 0, 19000),
            'model' => $model,
            'resolution' => $resolution,
            'duration' => $durationSec,
            'ratio' => $ratio,
            'first_frame_url' => $upload['url'],
        ];

        try {
            $res = Http::timeout(30)
                ->withToken($apiKey)
                ->acceptJson()
                ->post($baseUrl . '/v1/video/img2video', $payload);

            if (! $res->successful()) {
                return [
                    'ok' => false,
                    'configured' => true,
                    'provider' => 'aiport',
                    'model' => $model,
                    'message' => $this->formatApiError($res->status(), $res->json(), $res->body(), 'submit job ' . $model),
                ];
            }

            $data = $res->json();
            $jobId = $data['job_id']
                ?? $data['id']
                ?? $data['data']['job_id']
                ?? $data['data']['id']
                ?? null;

            if (! is_string($jobId) && ! is_int($jobId)) {
                return [
                    'ok' => false,
                    'configured' => true,
                    'provider' => 'aiport',
                    'model' => $model,
                    'message' => 'AIport menerima permintaan tetapi tidak mengembalikan job_id.',
                ];
            }

            $jobIdStr = trim((string) $jobId);
            $jobUrl = $baseUrl . '/v1/jobs/' . rawurlencode($jobIdStr);

            return [
                'ok' => true,
                'configured' => true,
                'provider' => 'aiport',
                'mode' => $mode === 'auto' ? 'presenter' : $mode,
                'model' => $model,
                'duration' => $durationSec,
                'resolution' => $resolution,
                'request_id' => $jobIdStr,
                'status' => 'IN_QUEUE',
                'status_url' => $jobUrl,
                'response_url' => $jobUrl,
            ];
        } catch (\Throwable $e) {
            return [
                'ok' => false,
                'configured' => true,
                'provider' => 'aiport',
                'model' => $model,
                'message' => 'Gagal terhubung ke server AIport: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Step 3: Poll job status (GET /v1/jobs/{job_id}) until done.
     */
    public function pollJob(string $statusUrl): array
    {
        $apiKey = $this->getApiKey();
        if ($apiKey === '') {
            return ['ok' => false, 'status' => 'FAILED', 'message' => 'AIPORT_API_KEY belum diatur.'];
        }

        $baseUrl = $this->getBaseUrl();
        $expectedPrefix = $baseUrl . '/v1/jobs/';

        // Strict SSRF allowlist: only configured AIport /v1/jobs/{id}
        if (! str_starts_with($statusUrl, $expectedPrefix)) {
            return ['ok' => false, 'status' => 'FAILED', 'message' => 'URL status AIport tidak valid.'];
        }

        $jobSegment = substr($statusUrl, strlen($expectedPrefix));
        if ($jobSegment === '' || ! preg_match('/^[A-Za-z0-9._%\-]+$/', $jobSegment)) {
            return ['ok' => false, 'status' => 'FAILED', 'message' => 'Format Job ID AIport tidak valid.'];
        }

        try {
            $res = Http::timeout(20)
                ->withToken($apiKey)
                ->acceptJson()
                ->get($expectedPrefix . $jobSegment);

            if (! $res->successful()) {
                return [
                    'ok' => false,
                    'status' => 'FAILED',
                    'message' => $this->formatApiError($res->status(), $res->json(), $res->body(), 'cek status job'),
                ];
            }

            $data = $res->json();
            $rawStatus = strtolower(trim((string) ($data['status'] ?? $data['data']['status'] ?? 'pending')));

            if (in_array($rawStatus, ['done', 'completed', 'succeeded', 'success', 'finished'], true)) {
                $videoUrl = $this->extractResultUrl($data);

                if (! $videoUrl) {
                    return [
                        'ok' => false,
                        'status' => 'FAILED',
                        'message' => 'Job AIport selesai tetapi result_url video tidak ditemukan di respons.',
                    ];
                }

                // Cache locally so the MP4 remains playable even after AIport's 24-hour URL expiry
                $localUrl = $this->cacheVideoLocally($videoUrl);

                return [
                    'ok' => true,
                    'provider' => 'aiport',
                    'status' => 'COMPLETED',
                    'video_url' => $localUrl ?: $videoUrl,
                    'remote_video_url' => $videoUrl,
                ];
            }

            if (in_array($rawStatus, ['failed', 'error', 'cancelled', 'canceled', 'rejected'], true)) {
                $errMsg = $data['error']
                    ?? $data['message']
                    ?? $data['data']['error']
                    ?? $data['data']['message']
                    ?? 'Render video gagal di server AIport.';

                if (! is_string($errMsg)) {
                    $errMsg = (string) json_encode($errMsg);
                }

                return [
                    'ok' => false,
                    'provider' => 'aiport',
                    'status' => 'FAILED',
                    'message' => $errMsg,
                ];
            }

            $progress = $data['progress'] ?? $data['data']['progress'] ?? null;
            $log = is_numeric($progress) ? ('Progres ' . (int) $progress . '%') : ($data['message'] ?? null);

            return [
                'ok' => true,
                'provider' => 'aiport',
                'status' => strtoupper($rawStatus),
                'queue_position' => $data['queue_position'] ?? null,
                'log' => is_string($log) ? $log : null,
            ];
        } catch (\Throwable $e) {
            return [
                'ok' => false,
                'status' => 'FAILED',
                'message' => 'Kesalahan saat memeriksa status AIport: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Check AIport account balance (GET /v1/balance) for connectivity & key validation.
     */
    public function checkBalance(): array
    {
        $apiKey = $this->getApiKey();
        if ($apiKey === '') {
            return ['ok' => false, 'message' => 'AIPORT_API_KEY belum diisi.'];
        }

        try {
            $res = Http::timeout(12)
                ->withToken($apiKey)
                ->acceptJson()
                ->get($this->getBaseUrl() . '/v1/balance');

            if ($res->status() === 401 || $res->status() === 403) {
                return [
                    'ok' => false,
                    'status' => $res->status(),
                    'message' => 'API Key ditolak oleh AIport (HTTP ' . $res->status() . '). Periksa kembali AIPORT_API_KEY Anda.',
                ];
            }

            if (! $res->successful()) {
                return [
                    'ok' => false,
                    'status' => $res->status(),
                    'message' => $this->formatApiError($res->status(), $res->json(), $res->body(), 'cek saldo'),
                ];
            }

            return [
                'ok' => true,
                'status' => $res->status(),
                'data' => $res->json(),
            ];
        } catch (\Throwable $e) {
            return [
                'ok' => false,
                'message' => 'Tidak dapat menghubungi server AIport: ' . $e->getMessage(),
            ];
        }
    }

    protected function extractResultUrl(mixed $data): ?string
    {
        if (! is_array($data)) {
            return null;
        }

        $candidates = [
            $data['result_url'] ?? null,
            $data['video_url'] ?? null,
            $data['url'] ?? null,
            $data['result_urls'][0] ?? null,
            $data['output']['result_url'] ?? null,
            $data['output']['video_url'] ?? null,
            $data['output']['url'] ?? null,
            $data['data']['result_url'] ?? null,
            $data['data']['video_url'] ?? null,
            $data['data']['result_urls'][0] ?? null,
            $data['result']['url'] ?? null,
            $data['result']['video_url'] ?? null,
        ];

        foreach ($candidates as $candidate) {
            if (is_string($candidate) && preg_match('/^https?:\/\//i', trim($candidate))) {
                return trim($candidate);
            }
        }

        return null;
    }

    protected function cacheVideoLocally(string $remoteUrl): ?string
    {
        try {
            $dl = Http::timeout(45)->get($remoteUrl);
            if (! $dl->successful() || strlen($dl->body()) < 1024) {
                return null;
            }

            $dir = public_path('media-ai-videos');
            if (! is_dir($dir)) {
                @mkdir($dir, 0755, true);
            }

            $filename = 'aiport-' . date('Ymd-His') . '-' . Str::random(8) . '.mp4';
            $target = $dir . DIRECTORY_SEPARATOR . $filename;
            if (file_put_contents($target, $dl->body()) === false) {
                return null;
            }

            return '/media-ai-videos/' . $filename;
        } catch (\Throwable) {
            return null;
        }
    }

    protected function formatApiError(int $status, mixed $json, string $rawBody, string $context): string
    {
        $detail = null;
        if (is_array($json)) {
            $detail = $json['error']['message']
                ?? (is_string($json['error'] ?? null) ? $json['error'] : null)
                ?? $json['message']
                ?? $json['detail']
                ?? null;
        }
        $errText = is_string($detail) && $detail !== '' ? $detail : mb_substr(trim($rawBody), 0, 240);
        $lower = strtolower($errText);

        if ($status === 402 || str_contains($lower, 'balance') || str_contains($lower, 'saldo') || str_contains($lower, 'insufficient') || str_contains($lower, 'credit')) {
            return 'Saldo AIport tidak mencukupi. Silakan Top Up saldo lewat QRIS/OVO di https://aiport.id/dashboard.';
        }

        if ($status === 401 || $status === 403) {
            return 'API Key AIport ditolak (HTTP ' . $status . '). Pastikan API Key asli dari menu API keys AIport sudah disimpan di Admin → Pengaturan Stasiun & Live.';
        }

        return 'AIport menolak permintaan (' . $context . ' • HTTP ' . $status . '): ' . ($errText !== '' ? $errText : 'Terjadi kesalahan pada server AIport.');
    }
}
