<?php

namespace App\Console\Commands;

use App\Models\BroadcastSetting;
use App\Services\AiportVideoAiService;
use App\Services\FalVideoAiService;
use App\Services\IndonesianVoiceTtsService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;

class ConfigureVideoAiCommand extends Command
{
    protected $signature = 'nusatv:video-ai
        {--provider= : Provider Video AI aktif: auto | aiport | fal}
        {--aiport-key= : API Key AIport (AIPORT_API_KEY)}
        {--aiport-model= : Model Video AIport (default: minimax-h3-enhanced-img2video)}
        {--aiport-resolution= : Resolusi Video AIport: 480p | 720p | 1080p}
        {--key= : API Key fal.ai (FAL_KEY)}
        {--password= : Atur/reset password login menu Ruang Produksi (opsional)}
        {--presenter-model= : Model fal.ai untuk Presenter Lip-Sync (opsional)}
        {--video-model= : Model fal.ai untuk Foto ke Video Sinematik (opsional)}
        {--test : Uji koneksi ke provider Video AI aktif (AIport / fal.ai)}
        {--test-tts : Uji mesin suara Neural Bahasa Indonesia (Laki-laki & Perempuan)}
        {--status : Tampilkan status konfigurasi Video AI saat ini}';

    protected $description = 'Konfigurasi & uji integrasi API Video AI (AIport / fal.ai) dan Studio Suara Neural untuk Ruang Produksi NusaTV Detik Ambon';

    public function handle(AiportVideoAiService $aiport, FalVideoAiService $fal, IndonesianVoiceTtsService $tts): int
    {
        $providerOpt = strtolower(trim((string) $this->option('provider')));
        $aiportKey = trim((string) $this->option('aiport-key'));
        $aiportModel = trim((string) $this->option('aiport-model'));
        $aiportResolution = trim((string) $this->option('aiport-resolution'));
        $key = trim((string) $this->option('key'));
        $roomPassword = trim((string) $this->option('password'));
        $presenterModel = trim((string) $this->option('presenter-model'));
        $videoModel = trim((string) $this->option('video-model'));

        $envTouched = false;

        if ($roomPassword !== '') {
            BroadcastSetting::setValue('production_room_password', $roomPassword, 'security');
            $this->info('✓ Password login Ruang Produksi berhasil diatur ulang.');
        }

        if ($providerOpt !== '') {
            if (! in_array($providerOpt, ['auto', 'aiport', 'fal'], true)) {
                $this->error('Nilai --provider tidak valid. Gunakan: auto, aiport, atau fal.');

                return self::FAILURE;
            }
            BroadcastSetting::setValue('video_ai_provider', $providerOpt, 'video_ai');
            $this->updateEnvKey('VIDEO_AI_PROVIDER', $providerOpt);
            $envTouched = true;
            $this->info("✓ Provider Video AI diatur ke: {$providerOpt}");
        }

        if ($aiportKey !== '') {
            BroadcastSetting::setValue('aiport_api_key', $aiportKey, 'video_ai');
            $this->updateEnvKey('AIPORT_API_KEY', $aiportKey);
            $envTouched = true;
            $this->info('✓ AIPORT_API_KEY berhasil disimpan ke .env dan database (broadcast_settings).');
        }

        if ($aiportModel !== '') {
            BroadcastSetting::setValue('aiport_video_model', $aiportModel, 'video_ai');
            $this->updateEnvKey('AIPORT_VIDEO_MODEL', $aiportModel);
            $envTouched = true;
            $this->info("✓ AIPORT_VIDEO_MODEL diatur ke: {$aiportModel}");
        }

        if ($aiportResolution !== '') {
            if (! in_array($aiportResolution, ['480p', '720p', '1080p'], true)) {
                $this->error('Nilai --aiport-resolution tidak valid. Gunakan: 480p, 720p, atau 1080p.');

                return self::FAILURE;
            }
            BroadcastSetting::setValue('aiport_video_resolution', $aiportResolution, 'video_ai');
            $this->updateEnvKey('AIPORT_VIDEO_RESOLUTION', $aiportResolution);
            $envTouched = true;
            $this->info("✓ AIPORT_VIDEO_RESOLUTION diatur ke: {$aiportResolution}");
        }

        if ($key !== '') {
            BroadcastSetting::setValue('fal_api_key', $key, 'video_ai');
            $this->updateEnvKey('FAL_KEY', $key);
            $envTouched = true;
            $this->info('✓ FAL_KEY berhasil disimpan ke .env dan database (broadcast_settings).');
        }

        if ($presenterModel !== '') {
            BroadcastSetting::setValue('fal_presenter_model', $presenterModel, 'video_ai');
            $this->updateEnvKey('FAL_PRESENTER_MODEL', $presenterModel);
            $envTouched = true;
            $this->info("✓ FAL_PRESENTER_MODEL diatur ke: {$presenterModel}");
        }

        if ($videoModel !== '') {
            BroadcastSetting::setValue('fal_video_model', $videoModel, 'video_ai');
            $this->updateEnvKey('FAL_VIDEO_MODEL', $videoModel);
            $envTouched = true;
            $this->info("✓ FAL_VIDEO_MODEL diatur ke: {$videoModel}");
        }

        if ($envTouched) {
            BroadcastSetting::flushMemo();
            Artisan::call('config:clear');
            $this->line('✓ Cache konfigurasi Laravel dibersihkan.');
        }

        $configuredProvider = strtolower(trim((string) BroadcastSetting::getValue('video_ai_provider', (string) config('services.video_ai.provider', 'auto'))));
        if (! in_array($configuredProvider, ['auto', 'aiport', 'fal'], true)) {
            $configuredProvider = 'auto';
        }

        $resolvedProvider = match ($configuredProvider) {
            'aiport' => 'aiport',
            'fal' => 'fal',
            default => $aiport->isConfigured() ? 'aiport' : ($fal->isConfigured() ? 'fal' : 'aiport'),
        };

        $mask = static function (string $val): string {
            if ($val === '') {
                return '(belum diatur)';
            }

            return substr($val, 0, 6) . str_repeat('*', max(4, strlen($val) - 10)) . substr($val, -4);
        };

        $this->newLine();
        $this->line('=== Status Integrasi Video AI — Ruang Produksi NusaTV Detik Ambon ===');
        $this->line('Mode Provider    : ' . $configuredProvider . ' → Aktif: ' . strtoupper($resolvedProvider));
        $this->line('AIport Key       : ' . $mask($aiport->getApiKey()));
        $this->line('AIport Model     : ' . $aiport->getVideoModel() . ' (' . $aiport->getResolution() . ')');
        $this->line('fal.ai Key       : ' . $mask($fal->getApiKey()));
        $this->line('fal.ai Models    : ' . $fal->getPresenterModel() . ' | ' . $fal->getVideoModel());
        $isReady = $resolvedProvider === 'aiport' ? $aiport->isConfigured() : $fal->isConfigured();
        $this->line('Status           : ' . ($isReady ? 'AKTIF (Siap Render MP4 HD)' : 'BELUM AKTIF (Mode Preview Lokal)'));

        if ($this->option('test')) {
            if ($resolvedProvider === 'aiport') {
                if (! $aiport->isConfigured()) {
                    $this->error('Gagal uji koneksi: AIPORT_API_KEY belum diisi. Jalankan: php artisan nusatv:video-ai --provider=aiport --aiport-key="KEY_ANDA" --test');

                    return self::FAILURE;
                }

                $this->newLine();
                $this->line('Menguji koneksi & saldo ke ' . $aiport->getBaseUrl() . '/v1/balance ...');

                $balanceRes = $aiport->checkBalance();
                if (! ($balanceRes['ok'] ?? false)) {
                    $this->error('✗ ' . ($balanceRes['message'] ?? 'Gagal terhubung ke AIport.'));

                    return self::FAILURE;
                }

                $balanceData = $balanceRes['data'] ?? [];
                $balanceInfo = is_array($balanceData) ? json_encode($balanceData, JSON_UNESCAPED_UNICODE) : (string) $balanceData;
                $this->info('✓ Koneksi & autentikasi ke AIport BERHASIL! Info saldo: ' . $balanceInfo);
            } else {
                $activeKey = $fal->getApiKey();
                if (! $fal->isConfigured()) {
                    $this->error('Gagal uji koneksi: FAL_KEY belum diisi. Jalankan: php artisan nusatv:video-ai --provider=fal --key="KEY_ANDA" --test');

                    return self::FAILURE;
                }

                $this->newLine();
                $this->line('Menguji koneksi ke https://queue.fal.run ...');

                try {
                    $res = Http::timeout(10)
                        ->withHeaders(['Authorization' => 'Key ' . $activeKey])
                        ->get('https://queue.fal.run/fal-ai/kling-video/v1.6/standard/image-to-video/requests/status-check-ping');

                    if ($res->status() === 401 || $res->status() === 403) {
                        $this->error('✗ API Key ditolak oleh fal.ai (HTTP ' . $res->status() . '). Periksa kembali FAL_KEY Anda.');

                        return self::FAILURE;
                    }

                    $this->info('✓ Koneksi & autentikasi ke fal.ai BERHASIL (HTTP ' . $res->status() . '). Ruang Produksi siap merender Video AI HD!');
                } catch (\Throwable $e) {
                    $this->error('✗ Tidak dapat menghubungi server fal.ai: ' . $e->getMessage());

                    return self::FAILURE;
                }
            }
        }

        if ($this->option('test-tts')) {
            $this->newLine();
            $this->line('=== Uji Mesin Suara Neural — Ruang Produksi NusaTV Detik Ambon ===');
            foreach (['dub_male_marvin', 'anchor_male_rendy', 'anchor_female_nadya'] as $vid) {
                $res = $tts->synthesize('Selamat datang di Ruang Produksi NusaTV Detik Ambon.', $vid);
                $bytes = is_string($res['audio']) ? strlen($res['audio']) : 0;
                $engine = $res['engine'] ?? 'unknown';
                $label = $res['voice']['name'] ?? $vid;
                if ($engine === 'edge-neural' && $bytes > 512) {
                    $this->info("✓ {$label} ({$vid}) -> {$engine} ({$bytes} bytes MP3 Neural HD)");
                } else {
                    $err = $tts->getLastEdgeError() ?: 'edge-neural tidak merespons';
                    $this->warn("! {$label} ({$vid}) -> {$engine} ({$bytes} bytes) | Info Edge: {$err}");
                }
            }
        }

        return self::SUCCESS;
    }

    protected function updateEnvKey(string $key, string $value): void
    {
        $envPath = base_path('.env');
        if (! is_file($envPath) || ! is_writable($envPath)) {
            return;
        }

        $content = (string) file_get_contents($envPath);
        $escapedValue = preg_match('/\s/', $value) ? '"' . addslashes($value) . '"' : $value;
        $line = "{$key}={$escapedValue}";

        if (preg_match("/^{$key}=.*/m", $content)) {
            $content = (string) preg_replace("/^{$key}=.*/m", $line, $content);
        } else {
            $content = rtrim($content) . "\n{$line}\n";
        }

        file_put_contents($envPath, $content);
    }
}
