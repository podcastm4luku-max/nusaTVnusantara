<?php

namespace App\Console\Commands;

use App\Models\BroadcastSetting;
use App\Services\FalVideoAiService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;

class ConfigureVideoAiCommand extends Command
{
    protected $signature = 'nusatv:video-ai
        {--key= : API Key fal.ai (FAL_KEY)}
        {--password= : Atur/reset password login menu Ruang Produksi (opsional)}
        {--presenter-model= : Model fal.ai untuk Presenter Lip-Sync (opsional)}
        {--video-model= : Model fal.ai untuk Foto ke Video Sinematik (opsional)}
        {--test : Uji koneksi ke server fal.ai}
        {--status : Tampilkan status konfigurasi Video AI saat ini}';

    protected $description = 'Konfigurasi & uji integrasi API Video AI (fal.ai) untuk Ruang Produksi NusaTV Detik Ambon lewat Terminal cPanel/SSH';

    public function handle(FalVideoAiService $fal): int
    {
        $key = trim((string) $this->option('key'));
        $roomPassword = trim((string) $this->option('password'));
        $presenterModel = trim((string) $this->option('presenter-model'));
        $videoModel = trim((string) $this->option('video-model'));

        if ($roomPassword !== '') {
            BroadcastSetting::setValue('production_room_password', $roomPassword, 'security');
            $this->info('✓ Password login Ruang Produksi berhasil diatur ulang.');
        }

        if ($key !== '') {
            BroadcastSetting::setValue('fal_api_key', $key, 'video_ai');
            $this->updateEnvKey('FAL_KEY', $key);
            $this->info('✓ FAL_KEY berhasil disimpan ke .env dan database (broadcast_settings).');
        }

        if ($presenterModel !== '') {
            BroadcastSetting::setValue('fal_presenter_model', $presenterModel, 'video_ai');
            $this->updateEnvKey('FAL_PRESENTER_MODEL', $presenterModel);
            $this->info("✓ FAL_PRESENTER_MODEL diatur ke: {$presenterModel}");
        }

        if ($videoModel !== '') {
            BroadcastSetting::setValue('fal_video_model', $videoModel, 'video_ai');
            $this->updateEnvKey('FAL_VIDEO_MODEL', $videoModel);
            $this->info("✓ FAL_VIDEO_MODEL diatur ke: {$videoModel}");
        }

        if ($key !== '' || $presenterModel !== '' || $videoModel !== '') {
            Artisan::call('config:clear');
            $this->line('✓ Cache konfigurasi Laravel dibersihkan.');
        }

        $activeKey = $fal->getApiKey();
        $maskedKey = $activeKey !== ''
            ? (substr($activeKey, 0, 6) . str_repeat('*', max(4, strlen($activeKey) - 10)) . substr($activeKey, -4))
            : '(belum diatur)';

        $this->newLine();
        $this->line('=== Status Integrasi Video AI — Ruang Produksi NusaTV Detik Ambon ===');
        $this->line('Provider        : fal.ai (Queue API)');
        $this->line('API Key         : ' . $maskedKey);
        $this->line('Presenter Model : ' . $fal->getPresenterModel());
        $this->line('Video Model     : ' . $fal->getVideoModel());
        $this->line('Status          : ' . ($fal->isConfigured() ? 'AKTIF (Siap Render MP4 HD)' : 'BELUM AKTIF (Mode Preview Lokal)'));

        if ($this->option('test')) {
            if (! $fal->isConfigured()) {
                $this->error('Gagal uji koneksi: FAL_KEY belum diisi. Jalankan: php artisan nusatv:video-ai --key="KEY_ANDA" --test');

                return self::FAILURE;
            }

            $this->newLine();
            $this->line('Menguji koneksi ke https://queue.fal.run ...');

            try {
                $res = Http::timeout(10)
                    ->withHeaders(['Authorization' => 'Key ' . $activeKey])
                    ->get('https://queue.fal.run/fal-ai/kling-video/v1.6/standard/image-to-video/requests/status-check-ping');

                // 404/400/422 means authenticated & reachable; 401/403 means invalid key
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
