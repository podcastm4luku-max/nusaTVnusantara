<?php

/**
 * NUSA TV Indonesia – Media Digital Detik Ambon
 * 24/7 Multi-Stream Auto Playout Encoder: YouTube Live (RTMP) + Facebook Live (RTMPS)
 *
 * Cara kerja:
 * 1. Menghubungi Dashboard Hosting (https://nusatv.detikambon.com/api/playout/status).
 * 2. Membaca Stream Key YouTube dan/atau Facebook Live serta klip video/MP3 yang sedang ON AIR sesuai Jam WIT.
 * 3. Mengunduh & menyimpan cache lokal MP4/MP3 dari website, lalu mendorong stream H.264 720p + AAC 44.1kHz
 *    ke YouTube Live, Facebook Live, atau KEDUANYA BERSAMAAN (Simulcast via FFmpeg tee muxer).
 * 4. Mengirim heartbeat ke Admin Control Room & Playout Client dan mematuhi perubahan jadwal/stream key secara real-time.
 */

declare(strict_types=1);

date_default_timezone_set('Asia/Jayapura');

$apiBase = rtrim((string) (getenv('PLAYOUT_API_URL') ?: 'https://nusatv.detikambon.com/api/playout'), '/');
$apiToken = (string) (getenv('PLAYOUT_API_TOKEN') ?: 'nusatv-ambon-playout-2026');
$envYtRtmp = trim((string) (getenv('YOUTUBE_RTMP_URL') ?: ''));
$envYtKey = trim((string) (getenv('YOUTUBE_STREAM_KEY') ?: ''));
$envFbRtmp = trim((string) (getenv('FACEBOOK_RTMP_URL') ?: ''));
$envFbKey = trim((string) (getenv('FACEBOOK_STREAM_KEY') ?: ''));
$ffmpegBin = findFfmpegBinary();

$rootDir = dirname(__DIR__);
$cacheDir = __DIR__ . DIRECTORY_SEPARATOR . 'cache';
if (! is_dir($cacheDir)) {
    mkdir($cacheDir, 0775, true);
}

$studioImage = $rootDir . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . 'tv' . DIRECTORY_SEPARATOR . 'studio-hero.jpg';
if (! is_file($studioImage)) {
    $studioImage = '';
}

logMsg('====================================================================');
logMsg('NUSA TV INDONESIA — MULTI-STREAM LIVE ENCODER (YOUTUBE + FACEBOOK)');
logMsg("API Dashboard : {$apiBase}");
logMsg("FFmpeg Binary : {$ffmpegBin}");
logMsg('Tekan Ctrl+C untuk menghentikan siaran.');
logMsg('====================================================================');

if (! $ffmpegBin) {
    logMsg('ERROR: FFmpeg tidak ditemukan di PATH. Install FFmpeg terlebih dahulu.');
    exit(1);
}

while (true) {
    $status = apiGet($apiBase . '/status', $apiToken);
    if (! is_array($status) || empty($status['ok'])) {
        logMsg('Dashboard tidak terjangkau. Mencoba lagi dalam 8 detik...');
        sleep(8);
        continue;
    }

    $playoutStatus = strtoupper((string) ($status['playout_status'] ?? 'PLAY'));
    $emergencyLive = ! empty($status['emergency_live']);
    $targets = resolveStreamTargets($status, $envYtRtmp, $envYtKey, $envFbRtmp, $envFbKey);

    if (empty($targets['urls'])) {
        logMsg('Belum ada Stream Key aktif (YouTube / Facebook). Isi di Admin -> Playlist & Playout Client -> Tab "Output Live YouTube & Facebook", lalu klik Simpan. Cek ulang 10 dtk...');
        sleep(10);
        continue;
    }

    if ($playoutStatus !== 'PLAY' || $emergencyLive) {
        logMsg("Status Playout: {$playoutStatus}" . ($emergencyLive ? ' (EMERGENCY LIVE)' : '') . '. Standby 8 dtk...');
        apiPost($apiBase . '/heartbeat', $apiToken, [
            'program_name' => 'Multi-Stream Encoder',
            'metrics_summary' => "Encoder standby ({$playoutStatus})",
        ]);
        sleep(8);
        continue;
    }

    $targetUrls = $targets['urls'];
    $targetLabel = implode(' + ', $targets['labels']);
    $targetHash = $targets['hash'];
    $siteUrl = rtrim((string) ($status['site_url'] ?? preg_replace('#/api/playout$#', '', $apiBase)), '/');
    $currentItem = is_array($status['current_playout_item'] ?? null) ? $status['current_playout_item'] : null;

    if ($currentItem && ! empty($currentItem['has_video']) && ! empty($currentItem['video_url'])) {
        $itemId = (int) ($currentItem['id'] ?? 0);
        $title = (string) ($currentItem['title'] ?? 'Program NUSA TV');
        $vType = (string) ($currentItem['video_type'] ?? 'mp4');
        $vUrl = (string) $currentItem['video_url'];
        if (str_starts_with($vUrl, '/')) {
            $vUrl = $siteUrl . $vUrl;
        }

        $elapsed = max(0, (int) ($currentItem['elapsed_seconds'] ?? 0));
        $remaining = max(15, (int) ($currentItem['remaining_seconds'] ?? 300));

        if ($vType === 'youtube' || $vType === 'iframe') {
            logMsg("Slot [{$title}] bertipe embed ({$vType}). Menayangkan standby ke {$targetLabel} (20 dtk)...");
            streamStandbySlide($ffmpegBin, $studioImage, $targetUrls, 20, $apiBase, $apiToken, $title, $targetLabel, $targetHash, $envYtRtmp, $envYtKey, $envFbRtmp, $envFbKey);
            continue;
        }

        $localMedia = ($vType === 'hls') ? $vUrl : downloadMediaToCache($vUrl, $cacheDir);
        if (! $localMedia) {
            logMsg("Gagal mengunduh media untuk [{$title}] ({$vUrl}). Menayangkan standby 15 dtk...");
            streamStandbySlide($ffmpegBin, $studioImage, $targetUrls, 15, $apiBase, $apiToken, $title, $targetLabel, $targetHash, $envYtRtmp, $envYtKey, $envFbRtmp, $envFbKey);
            continue;
        }

        apiPost($apiBase . '/heartbeat', $apiToken, [
            'current_item_id' => $itemId,
            'program_name' => $title,
            'metrics_summary' => "LIVE ke {$targetLabel}: {$title} ({$vType})",
        ]);

        logMsg("▶ PUSH {$targetLabel}: [{$title}] ({$vType}) | seek={$elapsed}s | sisa={$remaining}s");

        if ($vType === 'audio') {
            $cmd = buildAudioCommand($ffmpegBin, $studioImage, $localMedia, $targetUrls, $elapsed, $remaining);
        } else {
            $hasAudio = probeHasAudioStream($ffmpegBin, $localMedia);
            $cmd = buildVideoCommand($ffmpegBin, $localMedia, $targetUrls, $elapsed, $remaining, $hasAudio);
        }

        runFfmpegWatched($cmd, $apiBase, $apiToken, $itemId, $title, $targetLabel, $targetHash, $envYtRtmp, $envYtKey, $envFbRtmp, $envFbKey);
    } else {
        logMsg("Belum ada klip terjadwal saat ini. Mengirim layar standby NUSA TV ke {$targetLabel} (25 dtk)...");
        streamStandbySlide($ffmpegBin, $studioImage, $targetUrls, 25, $apiBase, $apiToken, 'Standby NUSA TV Indonesia', $targetLabel, $targetHash, $envYtRtmp, $envYtKey, $envFbRtmp, $envFbKey);
    }

    usleep(500000);
}

function logMsg(string $msg): void
{
    $now = date('Y-m-d H:i:s');
    echo "[{$now} WIT] {$msg}" . PHP_EOL;
}

function resolveStreamTargets(array $status, string $envYtRtmp, string $envYtKey, string $envFbRtmp, string $envFbKey): array
{
    $urls = [];
    $labels = [];

    $ytCfg = is_array($status['youtube'] ?? null) ? $status['youtube'] : [];
    $ytEnabled = array_key_exists('enabled', $ytCfg) ? (bool) $ytCfg['enabled'] : true;
    $ytRtmp = rtrim($envYtRtmp !== '' ? $envYtRtmp : (string) ($ytCfg['rtmp_url'] ?? 'rtmp://a.rtmp.youtube.com/live2'), '/');
    $ytKey = $envYtKey !== '' ? $envYtKey : trim((string) ($ytCfg['stream_key'] ?? ''));

    if ($ytEnabled && $ytKey !== '') {
        $urls[] = $ytRtmp . '/' . $ytKey;
        $labels[] = 'YouTube Live';
    }

    $fbCfg = is_array($status['facebook'] ?? null) ? $status['facebook'] : [];
    $fbEnabled = array_key_exists('enabled', $fbCfg) ? (bool) $fbCfg['enabled'] : ($envFbKey !== '');
    $fbRtmp = rtrim($envFbRtmp !== '' ? $envFbRtmp : (string) ($fbCfg['rtmp_url'] ?? 'rtmps://live-api-s.facebook.com:443/rtmp'), '/');
    $fbKey = $envFbKey !== '' ? $envFbKey : trim((string) ($fbCfg['stream_key'] ?? ''));

    if ($fbEnabled && $fbKey !== '') {
        $urls[] = $fbRtmp . '/' . $fbKey;
        $labels[] = 'Facebook Live';
    }

    return [
        'urls' => $urls,
        'labels' => $labels,
        'hash' => md5(implode('|', $urls)),
    ];
}

function buildOutputArgs(array $targetUrls): string
{
    if (count($targetUrls) === 1) {
        return '-flvflags no_duration_filesize -f flv ' . escapeshellarg($targetUrls[0]);
    }

    $teeOutputs = [];
    foreach ($targetUrls as $url) {
        $teeOutputs[] = '[f=flv:flvflags=no_duration_filesize:onfail=ignore]' . $url;
    }

    return '-flags +global_header -f tee ' . escapeshellarg(implode('|', $teeOutputs));
}

function findFfmpegBinary(): string
{
    $env = trim((string) (getenv('FFMPEG_BIN') ?: ''));
    if ($env !== '') {
        return $env;
    }

    if (PHP_OS_FAMILY === 'Windows') {
        $where = trim((string) @shell_exec('where ffmpeg 2>NUL'));
        if ($where !== '') {
            $lines = preg_split('/\r?\n/', $where);
            if (! empty($lines[0]) && is_file(trim($lines[0]))) {
                return trim($lines[0]);
            }
        }
        $wingetGlob = glob(getenv('LOCALAPPDATA') . '\\Microsoft\\WinGet\\Packages\\Gyan.FFmpeg*\\*\\bin\\ffmpeg.exe') ?: [];
        if (! empty($wingetGlob[0])) {
            return $wingetGlob[0];
        }
    } else {
        $which = trim((string) @shell_exec('which ffmpeg 2>/dev/null'));
        if ($which !== '') {
            return $which;
        }
    }

    return 'ffmpeg';
}

function apiGet(string $url, string $token): ?array
{
    $ctx = stream_context_create([
        'http' => [
            'method' => 'GET',
            'timeout' => 10,
            'ignore_errors' => true,
            'header' => "X-Playout-Token: {$token}\r\nAccept: application/json\r\nUser-Agent: NusaTV-Playout-Encoder/2.0\r\n",
        ],
        'ssl' => [
            'verify_peer' => false,
            'verify_peer_name' => false,
        ],
    ]);

    $raw = @file_get_contents($url, false, $ctx);
    if ($raw === false) {
        return null;
    }

    $decoded = json_decode($raw, true);

    return is_array($decoded) ? $decoded : null;
}

function apiPost(string $url, string $token, array $payload): ?array
{
    $body = json_encode($payload);
    $ctx = stream_context_create([
        'http' => [
            'method' => 'POST',
            'timeout' => 8,
            'ignore_errors' => true,
            'header' => "X-Playout-Token: {$token}\r\nAccept: application/json\r\nContent-Type: application/json\r\nUser-Agent: NusaTV-Playout-Encoder/2.0\r\n",
            'content' => $body ?: '{}',
        ],
        'ssl' => [
            'verify_peer' => false,
            'verify_peer_name' => false,
        ],
    ]);

    $raw = @file_get_contents($url, false, $ctx);
    if ($raw === false) {
        return null;
    }

    $decoded = json_decode($raw, true);

    return is_array($decoded) ? $decoded : null;
}

function downloadMediaToCache(string $url, string $cacheDir): ?string
{
    $pathPart = (string) parse_url($url, PHP_URL_PATH);
    $ext = strtolower(pathinfo($pathPart, PATHINFO_EXTENSION)) ?: 'mp4';
    $safeName = substr(md5($url), 0, 12) . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', basename($pathPart));
    if (! str_ends_with(strtolower($safeName), '.' . $ext)) {
        $safeName .= '.' . $ext;
    }

    $dest = $cacheDir . DIRECTORY_SEPARATOR . $safeName;
    if (is_file($dest) && filesize($dest) > 2048) {
        return $dest;
    }

    logMsg('Mengunduh media ke cache lokal: ' . basename($pathPart) . '...');
    $tmp = $dest . '.part';

    $ctx = stream_context_create([
        'http' => [
            'timeout' => 120,
            'header' => "User-Agent: NusaTV-Playout-Encoder/2.0\r\n",
        ],
        'ssl' => [
            'verify_peer' => false,
            'verify_peer_name' => false,
        ],
    ]);

    $in = @fopen($url, 'rb', false, $ctx);
    if (! $in) {
        return null;
    }

    $out = @fopen($tmp, 'wb');
    if (! $out) {
        fclose($in);

        return null;
    }

    stream_copy_to_stream($in, $out);
    fclose($in);
    fclose($out);

    if (! is_file($tmp) || filesize($tmp) < 1024) {
        @unlink($tmp);

        return null;
    }

    @rename($tmp, $dest);

    return $dest;
}

function probeHasAudioStream(string $ffmpegBin, string $filePath): bool
{
    $ffprobe = preg_replace('/ffmpeg(\.exe)?$/i', 'ffprobe$1', $ffmpegBin);
    if (! $ffprobe || ! is_file($ffprobe)) {
        return true;
    }

    $cmd = escapeshellarg($ffprobe) . ' -v error -select_streams a -show_entries stream=codec_type -of csv=p=0 ' . escapeshellarg($filePath);
    $out = trim((string) @shell_exec($cmd));

    return str_contains($out, 'audio');
}

function buildAudioCommand(string $ffmpegBin, string $bgImage, string $audioFile, array $targetUrls, int $seekSec, int $durationCap): string
{
    $bin = escapeshellarg($ffmpegBin);
    $audio = escapeshellarg($audioFile);
    $outputArgs = buildOutputArgs($targetUrls);

    $videoInput = ($bgImage !== '' && is_file($bgImage))
        ? '-re -loop 1 -framerate 30 -i ' . escapeshellarg($bgImage)
        : '-re -f lavfi -i color=c=#0b2156:s=1280x720:r=30';

    $seekFlag = $seekSec > 1 ? "-ss {$seekSec} " : '';

    return "{$bin} -hide_banner -loglevel warning {$videoInput} {$seekFlag}-re -i {$audio} "
        . '-map 0:v:0 -map 1:a:0 -shortest -t ' . max(10, $durationCap) . ' '
        . '-vf "scale=1280:720:force_original_aspect_ratio=decrease,pad=1280:720:(ow-iw)/2:(oh-ih)/2,format=yuv420p" '
        . '-c:v libx264 -preset veryfast -tune stillimage -pix_fmt yuv420p -b:v 1500k -maxrate 1500k -bufsize 3000k -g 60 -keyint_min 60 -sc_threshold 0 -r 30 '
        . '-c:a aac -b:a 128k -ar 44100 -ac 2 ' . $outputArgs;
}

function buildVideoCommand(string $ffmpegBin, string $videoFile, array $targetUrls, int $seekSec, int $durationCap, bool $hasAudio): string
{
    $bin = escapeshellarg($ffmpegBin);
    $video = escapeshellarg($videoFile);
    $outputArgs = buildOutputArgs($targetUrls);
    $seekFlag = $seekSec > 1 ? "-ss {$seekSec} " : '';

    if ($hasAudio) {
        return "{$bin} -hide_banner -loglevel warning {$seekFlag}-re -i {$video} -t " . max(10, $durationCap) . ' '
            . '-map 0:v:0 -map 0:a:0 '
            . '-vf "scale=1280:720:force_original_aspect_ratio=decrease,pad=1280:720:(ow-iw)/2:(oh-ih)/2,fps=30,format=yuv420p" '
            . '-c:v libx264 -preset veryfast -pix_fmt yuv420p -b:v 2500k -maxrate 2500k -bufsize 5000k -g 60 -keyint_min 60 -sc_threshold 0 '
            . '-c:a aac -b:a 128k -ar 44100 -ac 2 ' . $outputArgs;
    }

    return "{$bin} -hide_banner -loglevel warning {$seekFlag}-re -i {$video} -f lavfi -i anullsrc=channel_layout=stereo:sample_rate=44100 "
        . '-map 0:v:0 -map 1:a:0 -shortest -t ' . max(10, $durationCap) . ' '
        . '-vf "scale=1280:720:force_original_aspect_ratio=decrease,pad=1280:720:(ow-iw)/2:(oh-ih)/2,fps=30,format=yuv420p" '
        . '-c:v libx264 -preset veryfast -pix_fmt yuv420p -b:v 2500k -maxrate 2500k -bufsize 5000k -g 60 -keyint_min 60 -sc_threshold 0 '
        . '-c:a aac -b:a 128k -ar 44100 -ac 2 ' . $outputArgs;
}

function streamStandbySlide(
    string $ffmpegBin,
    string $bgImage,
    array $targetUrls,
    int $seconds,
    string $apiBase,
    string $apiToken,
    string $title,
    string $targetLabel,
    string $targetHash,
    string $envYtRtmp,
    string $envYtKey,
    string $envFbRtmp,
    string $envFbKey
): void {
    apiPost($apiBase . '/heartbeat', $apiToken, [
        'program_name' => $title,
        'metrics_summary' => "Standby {$targetLabel} ({$title})",
    ]);

    $bin = escapeshellarg($ffmpegBin);
    $outputArgs = buildOutputArgs($targetUrls);
    $videoInput = ($bgImage !== '' && is_file($bgImage))
        ? '-re -loop 1 -framerate 30 -i ' . escapeshellarg($bgImage)
        : '-re -f lavfi -i color=c=#0b2156:s=1280x720:r=30';

    $cmd = "{$bin} -hide_banner -loglevel warning {$videoInput} -f lavfi -i anullsrc=channel_layout=stereo:sample_rate=44100 "
        . "-map 0:v:0 -map 1:a:0 -t {$seconds} "
        . '-vf "scale=1280:720:force_original_aspect_ratio=decrease,pad=1280:720:(ow-iw)/2:(oh-ih)/2,format=yuv420p" '
        . '-c:v libx264 -preset veryfast -tune stillimage -pix_fmt yuv420p -b:v 1500k -maxrate 1500k -bufsize 3000k -g 60 -keyint_min 60 -sc_threshold 0 -r 30 '
        . '-c:a aac -b:a 128k -ar 44100 -ac 2 ' . $outputArgs;

    runFfmpegWatched($cmd, $apiBase, $apiToken, 0, $title, $targetLabel, $targetHash, $envYtRtmp, $envYtKey, $envFbRtmp, $envFbKey);
}

function runFfmpegWatched(
    string $cmd,
    string $apiBase,
    string $apiToken,
    int $expectedItemId,
    string $title,
    string $targetLabel,
    string $expectedTargetHash,
    string $envYtRtmp,
    string $envYtKey,
    string $envFbRtmp,
    string $envFbKey
): void {
    $descriptors = [
        0 => ['pipe', 'r'],
        1 => STDOUT,
        2 => STDERR,
    ];

    $proc = @proc_open($cmd, $descriptors, $pipes);
    if (! is_resource($proc)) {
        logMsg('ERROR: Gagal menjalankan proses FFmpeg.');
        sleep(5);

        return;
    }

    if (isset($pipes[0]) && is_resource($pipes[0])) {
        fclose($pipes[0]);
    }

    $startedAt = time();
    $lastCheck = time();
    $lastHeartbeat = time();

    while (true) {
        $st = proc_get_status($proc);
        if (! $st['running']) {
            break;
        }

        $now = time();
        if ($now - $lastCheck >= 8) {
            $lastCheck = $now;
            $remote = apiGet($apiBase . '/status', $apiToken);
            if (is_array($remote) && ! empty($remote['ok'])) {
                $remoteStatus = strtoupper((string) ($remote['playout_status'] ?? 'PLAY'));
                $remoteItemId = (int) ($remote['current_playout_item']['id'] ?? 0);
                $remoteTargets = resolveStreamTargets($remote, $envYtRtmp, $envYtKey, $envFbRtmp, $envFbKey);

                if ($remoteStatus !== 'PLAY' || ! empty($remote['emergency_live'])) {
                    logMsg("Perintah Admin diterima ({$remoteStatus}). Menghentikan klip saat ini...");
                    terminateProcess($proc, (int) $st['pid']);
                    break;
                }

                if ($remoteTargets['hash'] !== $expectedTargetHash) {
                    logMsg('Perubahan target Live (YouTube/Facebook) terdeteksi! Menyambungkan ulang encoder...');
                    terminateProcess($proc, (int) $st['pid']);
                    break;
                }

                if ($expectedItemId > 0 && $remoteItemId > 0 && $remoteItemId !== $expectedItemId) {
                    logMsg("Pergantian jadwal/klip terdeteksi (ID {$expectedItemId} -> {$remoteItemId}). Berpindah klip...");
                    terminateProcess($proc, (int) $st['pid']);
                    break;
                }
            }
        }

        if ($now - $lastHeartbeat >= 25) {
            $lastHeartbeat = $now;
            apiPost($apiBase . '/heartbeat', $apiToken, [
                'current_item_id' => $expectedItemId > 0 ? $expectedItemId : null,
                'program_name' => $title,
                'metrics_summary' => "LIVE ke {$targetLabel}: {$title}",
            ]);
        }

        usleep(400000);
    }

    $exitCode = proc_close($proc);
    if (time() - $startedAt < 3) {
        logMsg("FFmpeg berhenti cepat (exit={$exitCode}). Menunggu 4 detik sebelum coba ulang...");
        sleep(4);
    }
}

function terminateProcess($proc, int $pid): void
{
    if (PHP_OS_FAMILY === 'Windows' && $pid > 0) {
        @exec("taskkill /F /T /PID {$pid} >NUL 2>&1");
    } else {
        @proc_terminate($proc);
    }
}
