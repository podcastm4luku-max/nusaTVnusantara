<?php

/**
 * NUSA TV Indonesia – Media Digital Detik Ambon
 * 24/7 YouTube Live RTMP Auto Playout Encoder (PHP + FFmpeg)
 *
 * Cara kerja:
 * 1. Menghubungi Dashboard Hosting (https://nusatv.detikambon.com/api/playout/status).
 * 2. Mengambil URL RTMP & Stream Key YouTube serta klip video/MP3 yang sedang ON AIR sesuai Jam WIT.
 * 3. Mengunduh & menyimpan cache lokal MP4/MP3 dari website, lalu mendorong stream H.264 720p + AAC 44.1kHz
 *    langsung ke rtmp://a.rtmp.youtube.com/live2/<STREAM_KEY> agar YouTube Studio berubah ke LIVE.
 * 4. Mengirim heartbeat ke Admin Control Room & Playout Client dan mematuhi tombol Play/Pause/Next secara real-time.
 */

declare(strict_types=1);

date_default_timezone_set('Asia/Jayapura');

$apiBase = rtrim((string) (getenv('PLAYOUT_API_URL') ?: 'https://nusatv.detikambon.com/api/playout'), '/');
$apiToken = (string) (getenv('PLAYOUT_API_TOKEN') ?: 'nusatv-ambon-playout-2026');
$envRtmp = trim((string) (getenv('YOUTUBE_RTMP_URL') ?: ''));
$envKey = trim((string) (getenv('YOUTUBE_STREAM_KEY') ?: ''));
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
logMsg('NUSA TV INDONESIA — YOUTUBE LIVE RTMP AUTO PLAYOUT ENCODER');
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
    $ytCfg = is_array($status['youtube'] ?? null) ? $status['youtube'] : [];

    $ytEnabled = array_key_exists('enabled', $ytCfg) ? (bool) $ytCfg['enabled'] : true;
    $rtmpBase = rtrim($envRtmp !== '' ? $envRtmp : (string) ($ytCfg['rtmp_url'] ?? 'rtmp://a.rtmp.youtube.com/live2'), '/');
    $streamKey = $envKey !== '' ? $envKey : trim((string) ($ytCfg['stream_key'] ?? ''));

    if ($streamKey === '') {
        logMsg('Stream Key YouTube masih kosong. Isi di Admin -> Playlist & Playout Client -> Tab "Output YouTube Live", lalu klik Simpan. Cek ulang 10 dtk...');
        sleep(10);
        continue;
    }

    if (! $ytEnabled) {
        logMsg('Push YouTube Live sedang dinonaktifkan di Admin. Menunggu 10 dtk...');
        sleep(10);
        continue;
    }

    if ($playoutStatus !== 'PLAY' || $emergencyLive) {
        logMsg("Status Playout: {$playoutStatus}" . ($emergencyLive ? ' (EMERGENCY LIVE)' : '') . '. Standby 8 dtk...');
        apiPost($apiBase . '/heartbeat', $apiToken, [
            'program_name' => 'YouTube RTMP Encoder',
            'metrics_summary' => "Encoder standby ({$playoutStatus})",
        ]);
        sleep(8);
        continue;
    }

    $rtmpTarget = $rtmpBase . '/' . $streamKey;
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
            logMsg("Slot [{$title}] bertipe embed ({$vType}), tidak perlu di-push balik ke YouTube. Menayangkan standby 20 dtk...");
            streamStandbySlide($ffmpegBin, $studioImage, $rtmpTarget, 20, $apiBase, $apiToken, $title);
            continue;
        }

        $localMedia = ($vType === 'hls') ? $vUrl : downloadMediaToCache($vUrl, $cacheDir);
        if (! $localMedia) {
            logMsg("Gagal mengunduh media untuk [{$title}] ({$vUrl}). Menayangkan standby 15 dtk...");
            streamStandbySlide($ffmpegBin, $studioImage, $rtmpTarget, 15, $apiBase, $apiToken, $title);
            continue;
        }

        apiPost($apiBase . '/heartbeat', $apiToken, [
            'current_item_id' => $itemId,
            'program_name' => $title,
            'metrics_summary' => "LIVE ke YouTube RTMP: {$title} ({$vType})",
        ]);

        logMsg("▶ PUSH YOUTUBE LIVE: [{$title}] ({$vType}) | seek={$elapsed}s | sisa={$remaining}s");

        if ($vType === 'audio') {
            $cmd = buildAudioToYoutubeCommand($ffmpegBin, $studioImage, $localMedia, $rtmpTarget, $elapsed, $remaining);
        } else {
            $hasAudio = probeHasAudioStream($ffmpegBin, $localMedia);
            $cmd = buildVideoToYoutubeCommand($ffmpegBin, $localMedia, $rtmpTarget, $elapsed, $remaining, $hasAudio);
        }

        runFfmpegWatched($cmd, $apiBase, $apiToken, $itemId, $title);
    } else {
        logMsg('Belum ada klip terjadwal saat ini. Mengirim layar standby NUSA TV ke YouTube Live (25 dtk)...');
        streamStandbySlide($ffmpegBin, $studioImage, $rtmpTarget, 25, $apiBase, $apiToken, 'Standby NUSA TV Indonesia');
    }

    usleep(500000);
}

function logMsg(string $msg): void
{
    $now = date('Y-m-d H:i:s');
    echo "[{$now} WIT] {$msg}" . PHP_EOL;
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
            'header' => "X-Playout-Token: {$token}\r\nAccept: application/json\r\nUser-Agent: NusaTV-Playout-Encoder/1.0\r\n",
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
            'header' => "X-Playout-Token: {$token}\r\nAccept: application/json\r\nContent-Type: application/json\r\nUser-Agent: NusaTV-Playout-Encoder/1.0\r\n",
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
            'header' => "User-Agent: NusaTV-Playout-Encoder/1.0\r\n",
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

function buildAudioToYoutubeCommand(string $ffmpegBin, string $bgImage, string $audioFile, string $rtmpTarget, int $seekSec, int $durationCap): string
{
    $bin = escapeshellarg($ffmpegBin);
    $audio = escapeshellarg($audioFile);
    $target = escapeshellarg($rtmpTarget);

    $videoInput = ($bgImage !== '' && is_file($bgImage))
        ? '-re -loop 1 -framerate 30 -i ' . escapeshellarg($bgImage)
        : '-re -f lavfi -i color=c=#0b2156:s=1280x720:r=30';

    $seekFlag = $seekSec > 1 ? "-ss {$seekSec} " : '';

    return "{$bin} -hide_banner -loglevel warning {$videoInput} {$seekFlag}-re -i {$audio} "
        . '-map 0:v:0 -map 1:a:0 -shortest -t ' . max(10, $durationCap) . ' '
        . '-vf "scale=1280:720:force_original_aspect_ratio=decrease,pad=1280:720:(ow-iw)/2:(oh-ih)/2,format=yuv420p" '
        . '-c:v libx264 -preset veryfast -tune stillimage -pix_fmt yuv420p -b:v 1500k -maxrate 1500k -bufsize 3000k -g 60 -keyint_min 60 -sc_threshold 0 -r 30 '
        . '-c:a aac -b:a 128k -ar 44100 -ac 2 -flvflags no_duration_filesize -f flv ' . $target;
}

function buildVideoToYoutubeCommand(string $ffmpegBin, string $videoFile, string $rtmpTarget, int $seekSec, int $durationCap, bool $hasAudio): string
{
    $bin = escapeshellarg($ffmpegBin);
    $video = escapeshellarg($videoFile);
    $target = escapeshellarg($rtmpTarget);
    $seekFlag = $seekSec > 1 ? "-ss {$seekSec} " : '';

    if ($hasAudio) {
        return "{$bin} -hide_banner -loglevel warning {$seekFlag}-re -i {$video} -t " . max(10, $durationCap) . ' '
            . '-vf "scale=1280:720:force_original_aspect_ratio=decrease,pad=1280:720:(ow-iw)/2:(oh-ih)/2,fps=30,format=yuv420p" '
            . '-c:v libx264 -preset veryfast -pix_fmt yuv420p -b:v 2500k -maxrate 2500k -bufsize 5000k -g 60 -keyint_min 60 -sc_threshold 0 '
            . '-c:a aac -b:a 128k -ar 44100 -ac 2 -flvflags no_duration_filesize -f flv ' . $target;
    }

    return "{$bin} -hide_banner -loglevel warning {$seekFlag}-re -i {$video} -f lavfi -i anullsrc=channel_layout=stereo:sample_rate=44100 "
        . '-map 0:v:0 -map 1:a:0 -shortest -t ' . max(10, $durationCap) . ' '
        . '-vf "scale=1280:720:force_original_aspect_ratio=decrease,pad=1280:720:(ow-iw)/2:(oh-ih)/2,fps=30,format=yuv420p" '
        . '-c:v libx264 -preset veryfast -pix_fmt yuv420p -b:v 2500k -maxrate 2500k -bufsize 5000k -g 60 -keyint_min 60 -sc_threshold 0 '
        . '-c:a aac -b:a 128k -ar 44100 -ac 2 -flvflags no_duration_filesize -f flv ' . $target;
}

function streamStandbySlide(string $ffmpegBin, string $bgImage, string $rtmpTarget, int $seconds, string $apiBase, string $apiToken, string $title): void
{
    apiPost($apiBase . '/heartbeat', $apiToken, [
        'program_name' => $title,
        'metrics_summary' => "YouTube Live RTMP Standby ({$title})",
    ]);

    $bin = escapeshellarg($ffmpegBin);
    $target = escapeshellarg($rtmpTarget);
    $videoInput = ($bgImage !== '' && is_file($bgImage))
        ? '-re -loop 1 -framerate 30 -i ' . escapeshellarg($bgImage)
        : '-re -f lavfi -i color=c=#0b2156:s=1280x720:r=30';

    $cmd = "{$bin} -hide_banner -loglevel warning {$videoInput} -f lavfi -i anullsrc=channel_layout=stereo:sample_rate=44100 "
        . "-map 0:v:0 -map 1:a:0 -t {$seconds} "
        . '-vf "scale=1280:720:force_original_aspect_ratio=decrease,pad=1280:720:(ow-iw)/2:(oh-ih)/2,format=yuv420p" '
        . '-c:v libx264 -preset veryfast -tune stillimage -pix_fmt yuv420p -b:v 1500k -maxrate 1500k -bufsize 3000k -g 60 -keyint_min 60 -sc_threshold 0 -r 30 '
        . '-c:a aac -b:a 128k -ar 44100 -ac 2 -flvflags no_duration_filesize -f flv ' . $target;

    runFfmpegWatched($cmd, $apiBase, $apiToken, 0, $title);
}

function runFfmpegWatched(string $cmd, string $apiBase, string $apiToken, int $expectedItemId, string $title): void
{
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

                if ($remoteStatus !== 'PLAY' || ! empty($remote['emergency_live'])) {
                    logMsg("Perintah Admin diterima ({$remoteStatus}). Menghentikan klip saat ini...");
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
                'metrics_summary' => "LIVE ke YouTube RTMP: {$title}",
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
