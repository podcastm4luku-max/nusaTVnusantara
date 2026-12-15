<?php

namespace App\Services;

use App\Models\BroadcastSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class IndonesianVoiceTtsService
{
    private const TRUSTED_CLIENT_TOKEN = '6A5AA1D4EAFF4E9FB37E23D68491D6F4';
    private const CHROMIUM_FULL_VERSION = '143.0.3650.75';
    private const SEC_MS_GEC_VERSION = '1-143.0.3650.75';
    private const CLONES_STORE = 'voice-clones.json';

    protected ?string $lastEdgeError = null;
    protected int $clockSkewSec = 0;

    public function getLastEdgeError(): ?string
    {
        return $this->lastEdgeError;
    }

    /**
     * Built-in catalog of 8 natural, distinctly characterized Indonesian voices (Male & Female, News Anchor & Dubbing).
     * All pitch/rate prosody values stay inside the natural human sweet spot so voices sound warm, authentic, and pleasant.
     */
    public static function builtInCatalog(): array
    {
        return [
            'anchor_female_nadya' => [
                'id' => 'anchor_female_nadya',
                'name' => 'Nadya Latuconsina',
                'gender' => 'female',
                'gender_label' => 'Perempuan',
                'role' => 'news_anchor',
                'role_label' => 'Pembaca Berita',
                'style' => 'Dewasa, tegas & jernih (Studio Berita Utama)',
                'edge_voice' => 'id-ID-GadisNeural',
                'ssml_pitch' => '-4Hz',
                'ssml_rate' => '+0%',
                'fallback_rate' => 0.99,
                'fallback_pitch' => 0.95,
                'dsp_profile' => 'anchor_warm',
                'bass_db' => 2.5,
                'mid_db' => 1.8,
                'treble_db' => 2.0,
                'is_cloned' => false,
            ],
            'anchor_male_rendy' => [
                'id' => 'anchor_male_rendy',
                'name' => 'Rendy Pattinama',
                'gender' => 'male',
                'gender_label' => 'Laki-laki',
                'role' => 'news_anchor',
                'role_label' => 'Pembaca Berita',
                'style' => 'Bariton studio tegas & berwibawa (Berita Utama)',
                'edge_voice' => 'id-ID-ArdiNeural',
                'ssml_pitch' => '-3Hz',
                'ssml_rate' => '+1%',
                'fallback_rate' => 0.95,
                'fallback_pitch' => 0.87,
                'dsp_profile' => 'baritone_anchor',
                'bass_db' => 2.8,
                'mid_db' => 2.2,
                'treble_db' => 1.6,
                'is_cloned' => false,
            ],
            'anchor_female_siti' => [
                'id' => 'anchor_female_siti',
                'name' => 'Siti Ohorella',
                'gender' => 'female',
                'gender_label' => 'Perempuan',
                'role' => 'news_anchor',
                'role_label' => 'Pembaca Berita',
                'style' => 'Lincah, aktual & vokal reporter lapangan',
                'edge_voice' => 'id-ID-GadisNeural',
                'ssml_pitch' => '+10Hz',
                'ssml_rate' => '+9%',
                'fallback_rate' => 1.09,
                'fallback_pitch' => 1.05,
                'dsp_profile' => 'field_reporter',
                'bass_db' => -3.0,
                'mid_db' => 4.2,
                'treble_db' => 2.5,
                'is_cloned' => false,
            ],
            'anchor_male_kevin' => [
                'id' => 'anchor_male_kevin',
                'name' => 'Kevin Tahapary',
                'gender' => 'male',
                'gender_label' => 'Laki-laki',
                'role' => 'news_anchor',
                'role_label' => 'Pembaca Berita',
                'style' => 'Tenor muda, segar & enerjik (Sport & Breaking)',
                'edge_voice' => 'id-ID-ArdiNeural',
                'ssml_pitch' => '+10Hz',
                'ssml_rate' => '+9%',
                'fallback_rate' => 1.03,
                'fallback_pitch' => 0.95,
                'dsp_profile' => 'sport_energy',
                'bass_db' => -2.0,
                'mid_db' => 3.5,
                'treble_db' => 3.0,
                'is_cloned' => false,
            ],
            'dub_male_marvin' => [
                'id' => 'dub_male_marvin',
                'name' => 'Marvin Soumokil',
                'gender' => 'male',
                'gender_label' => 'Laki-laki',
                'role' => 'dubbing',
                'role_label' => 'Dubbing',
                'style' => 'Hangat, halus & natural (Dubbing Dokumenter)',
                'edge_voice' => 'id-ID-ArdiNeural',
                'ssml_pitch' => '-8Hz',
                'ssml_rate' => '-5%',
                'fallback_rate' => 0.92,
                'fallback_pitch' => 0.85,
                'dsp_profile' => 'cinema_warm',
                'bass_db' => 4.0,
                'mid_db' => -1.2,
                'treble_db' => 1.2,
                'is_cloned' => false,
            ],
            'dub_female_clara' => [
                'id' => 'dub_female_clara',
                'name' => 'Clara Pattipeilohy',
                'gender' => 'female',
                'gender_label' => 'Perempuan',
                'role' => 'dubbing',
                'role_label' => 'Dubbing',
                'style' => 'Lembut, hangat & ramah (Iklan, Promo & Narasi)',
                'edge_voice' => 'id-ID-GadisNeural',
                'ssml_pitch' => '-9Hz',
                'ssml_rate' => '-6%',
                'fallback_rate' => 0.93,
                'fallback_pitch' => 0.90,
                'dsp_profile' => 'velvet_promo',
                'bass_db' => 3.5,
                'mid_db' => -1.0,
                'treble_db' => 2.5,
                'is_cloned' => false,
            ],
            'dub_male_hendrik' => [
                'id' => 'dub_male_hendrik',
                'name' => 'Bapak Hendrik',
                'gender' => 'male',
                'gender_label' => 'Laki-laki',
                'role' => 'dubbing',
                'role_label' => 'Dubbing',
                'style' => 'Berat matang, tenang & berwibawa (Narator Senior)',
                'edge_voice' => 'id-ID-ArdiNeural',
                'ssml_pitch' => '-13Hz',
                'ssml_rate' => '-9%',
                'fallback_rate' => 0.88,
                'fallback_pitch' => 0.82,
                'dsp_profile' => 'senior_elder',
                'bass_db' => 5.0,
                'mid_db' => 1.5,
                'treble_db' => -1.8,
                'is_cloned' => false,
            ],
            'dub_female_maya' => [
                'id' => 'dub_female_maya',
                'name' => 'Maya Souissa',
                'gender' => 'female',
                'gender_label' => 'Perempuan',
                'role' => 'dubbing',
                'role_label' => 'Dubbing',
                'style' => 'Muda, ceria & ringan (Hiburan & Konten Digital)',
                'edge_voice' => 'id-ID-GadisNeural',
                'ssml_pitch' => '+16Hz',
                'ssml_rate' => '+6%',
                'fallback_rate' => 1.07,
                'fallback_pitch' => 1.11,
                'dsp_profile' => 'bright_youth',
                'bass_db' => -2.2,
                'mid_db' => 2.0,
                'treble_db' => 3.8,
                'is_cloned' => false,
            ],
        ];
    }

    /**
     * Full catalog including saved cloned voices.
     */
    public static function voiceCatalog(): array
    {
        $all = self::builtInCatalog();
        foreach (self::getClonedVoices() as $clone) {
            if (! empty($clone['id'])) {
                $all[$clone['id']] = $clone;
            }
        }

        return $all;
    }

    public static function getClonedVoices(): array
    {
        $path = storage_path('app/' . self::CLONES_STORE);
        if (! is_file($path)) {
            return [];
        }
        $decoded = json_decode((string) file_get_contents($path), true);

        return is_array($decoded) ? $decoded : [];
    }

    public function saveClonedVoice(array $payload, string $appHost): array
    {
        $name = trim((string) ($payload['name'] ?? 'Suara Kloning'));
        $gender = ($payload['gender'] ?? 'female') === 'male' ? 'male' : 'female';
        $role = ($payload['role'] ?? 'dubbing') === 'news_anchor' ? 'news_anchor' : 'dubbing';
        $detectedPitchHz = max(75, min(340, (int) ($payload['detected_pitch_hz'] ?? ($gender === 'male' ? 125 : 215))));
        $bassDb = max(-8.0, min(12.0, (float) ($payload['bass_db'] ?? ($gender === 'male' ? 6.0 : 1.5))));
        $midDb = max(-8.0, min(12.0, (float) ($payload['mid_db'] ?? 1.5)));
        $trebleDb = max(-8.0, min(12.0, (float) ($payload['treble_db'] ?? ($gender === 'male' ? 0.5 : 3.5))));

        $id = 'clone_' . strtolower(Str::random(8));
        $sampleRelativePath = null;
        $samplePublicUrl = null;

        if (! empty($payload['audio_data']) && preg_match('/^data:audio\/([a-zA-Z0-9.+-]+);base64,(.+)$/s', (string) $payload['audio_data'], $m)) {
            $rawMime = strtolower($m[1]);
            $ext = match (true) {
                str_contains($rawMime, 'mpeg'), str_contains($rawMime, 'mp3') => 'mp3',
                str_contains($rawMime, 'wav') => 'wav',
                str_contains($rawMime, 'ogg') => 'ogg',
                str_contains($rawMime, 'mp4'), str_contains($rawMime, 'm4a'), str_contains($rawMime, 'aac') => 'm4a',
                default => 'webm',
            };
            $bytes = base64_decode($m[2], true);
            if ($bytes !== false && strlen($bytes) > 256) {
                $dir = public_path('media-ai/voices');
                if (! is_dir($dir)) {
                    @mkdir($dir, 0755, true);
                }
                $filename = $id . '.' . $ext;
                file_put_contents($dir . DIRECTORY_SEPARATOR . $filename, $bytes);
                $sampleRelativePath = '/media-ai/voices/' . $filename;
                $isLocal = str_contains($appHost, '127.0.0.1') || str_contains($appHost, 'localhost');
                $samplePublicUrl = $isLocal
                    ? (rtrim(url('/'), '/') . $sampleRelativePath)
                    : ('https://' . trim($appHost, '/') . $sampleRelativePath);
            }
        }

        // Map detected human F0 (Hz) into natural Edge Neural SSML pitch offset & fallback pitch multiplier
        $baseRefHz = $gender === 'male' ? 125 : 215;
        $ssmlPitchDelta = max(-16, min(18, (int) round(($detectedPitchHz - $baseRefHz) * 0.32)));
        $ssmlPitchStr = ($ssmlPitchDelta >= 0 ? '+' : '') . $ssmlPitchDelta . 'Hz';

        // Keep fallback pitch inside natural intelligible bounds (never distorted slow-motion)
        $fallbackPitch = $gender === 'male'
            ? round(max(0.82, min(0.96, 0.80 + (($detectedPitchHz - 90) / 80) * 0.14)), 2)
            : round(max(0.92, min(1.14, $detectedPitchHz / 205.0)), 2);

        $entry = [
            'id' => $id,
            'name' => mb_substr($name, 0, 48),
            'gender' => $gender,
            'gender_label' => $gender === 'male' ? 'Laki-laki' : 'Perempuan',
            'role' => $role,
            'role_label' => $role === 'news_anchor' ? 'Pembaca Berita' : 'Dubbing',
            'style' => "Cloning Suara Asli ({$detectedPitchHz} Hz • Profil Akustik)",
            'edge_voice' => $gender === 'male' ? 'id-ID-ArdiNeural' : 'id-ID-GadisNeural',
            'ssml_pitch' => $ssmlPitchStr,
            'ssml_rate' => $role === 'news_anchor' ? '+2%' : '-4%',
            'fallback_rate' => $role === 'news_anchor' ? 0.98 : 0.92,
            'fallback_pitch' => $fallbackPitch,
            'dsp_profile' => 'cloned_custom',
            'detected_pitch_hz' => $detectedPitchHz,
            'bass_db' => round($bassDb, 1),
            'mid_db' => round($midDb, 1),
            'treble_db' => round($trebleDb, 1),
            'sample_path' => $sampleRelativePath,
            'sample_url' => $samplePublicUrl,
            'is_cloned' => true,
            'created_at' => now()->toIso8601String(),
        ];

        $clones = self::getClonedVoices();
        array_unshift($clones, $entry);
        $clones = array_slice($clones, 0, 20);

        $storePath = storage_path('app/' . self::CLONES_STORE);
        if (! is_dir(dirname($storePath))) {
            @mkdir(dirname($storePath), 0755, true);
        }
        file_put_contents($storePath, json_encode($clones, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        return $entry;
    }

    public function deleteClonedVoice(string $voiceId): bool
    {
        $clones = self::getClonedVoices();
        $found = false;
        $remaining = [];

        foreach ($clones as $item) {
            if (($item['id'] ?? '') === $voiceId) {
                $found = true;
                if (! empty($item['sample_path'])) {
                    $abs = public_path(ltrim((string) $item['sample_path'], '/'));
                    if (is_file($abs)) {
                        @unlink($abs);
                    }
                }
                continue;
            }
            $remaining[] = $item;
        }

        if ($found) {
            file_put_contents(
                storage_path('app/' . self::CLONES_STORE),
                json_encode($remaining, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
            );
        }

        return $found;
    }

    public function resolveVoice(?string $voiceId): array
    {
        $catalog = self::voiceCatalog();
        $key = trim((string) $voiceId);

        return $catalog[$key] ?? $catalog['anchor_female_nadya'];
    }

    public function cleanSpokenScript(string $rawText): string
    {
        $text = trim((string) preg_replace('/^\/[^\s]+\s*/', '', $rawText));
        $text = trim((string) preg_replace('/^(tolong\s+)?(buatkan|buat|bikinkan|bikin)\s+(vidio|video|klip|berita|suara|audio|dubbing)\s*[:\-]?\s*/iu', '', $text));
        $text = trim($text, " \t\n\r\0\x0B\"'“”‘’");

        return trim((string) preg_replace('/\s+/', ' ', $text));
    }

    /**
     * Synthesize Indonesian audio with optional Neural Voice Cloning (fal.ai Chatterbox) for cloned voices,
     * Microsoft Edge Neural TTS (real distinct voices), and Google TTS fallback.
     *
     * @return array{audio: string|null, content_type: string, engine: string, voice: array}
     */
    public function synthesize(string $rawText, ?string $voiceId = null, ?int $rateOffsetPct = null, ?int $pitchOffsetHz = null): array
    {
        $voice = $this->resolveVoice($voiceId);
        $cleanText = $this->cleanSpokenScript($rawText);

        if ($cleanText === '') {
            return ['audio' => null, 'content_type' => 'audio/mpeg', 'engine' => 'none', 'voice' => $voice];
        }

        $cleanText = mb_substr($cleanText, 0, 1500);

        // 0. If this is a CLONED voice with a real audio sample AND fal.ai key has balance, try Neural Zero-Shot Voice Cloning first!
        if (! empty($voice['is_cloned']) && ! empty($voice['sample_url'])) {
            $clonedAudio = $this->tryFalNeuralVoiceClone($cleanText, (string) $voice['sample_url']);
            if ($clonedAudio !== null) {
                return [
                    'audio' => $clonedAudio['bytes'],
                    'content_type' => $clonedAudio['content_type'],
                    'engine' => 'fal-voice-clone',
                    'voice' => $voice,
                ];
            }
        }

        $baseRate = (int) preg_replace('/[^-\d]/', '', (string) $voice['ssml_rate']);
        $basePitch = (int) preg_replace('/[^-\d]/', '', (string) $voice['ssml_pitch']);
        $finalRate = max(-22, min(24, $baseRate + (int) ($rateOffsetPct ?? 0)));
        $finalPitch = max(-18, min(22, $basePitch + (int) ($pitchOffsetHz ?? 0)));

        $rateStr = ($finalRate >= 0 ? '+' : '') . $finalRate . '%';
        $pitchStr = ($finalPitch >= 0 ? '+' : '') . $finalPitch . 'Hz';

        // 1. Primary: Pure-PHP Microsoft Edge Neural TTS (real natural id-ID-ArdiNeural male & id-ID-GadisNeural female)
        $this->lastEdgeError = null;
        $edgeMp3 = $this->synthesizeViaEdgeNeural($cleanText, (string) $voice['edge_voice'], $rateStr, $pitchStr);
        if ($edgeMp3 !== null && strlen($edgeMp3) > 512) {
            return [
                'audio' => $edgeMp3,
                'content_type' => 'audio/mpeg',
                'engine' => 'edge-neural',
                'voice' => $voice,
            ];
        }

        // 2. Fallback: Google Translate TTS MP3 (browser applies distinct pitch + formant EQ DSP per voice)
        $googleMp3 = $this->synthesizeViaGoogleTts($cleanText);
        if ($googleMp3 !== null && strlen($googleMp3) > 256) {
            return [
                'audio' => $googleMp3,
                'content_type' => 'audio/mpeg',
                'engine' => 'google-fallback',
                'voice' => $voice,
            ];
        }

        return ['audio' => null, 'content_type' => 'audio/mpeg', 'engine' => 'failed', 'voice' => $voice];
    }

    /**
     * Optional Zero-Shot Neural Voice Cloning via fal.ai Chatterbox when FAL_KEY has credit.
     */
    protected function tryFalNeuralVoiceClone(string $text, string $sampleUrl): ?array
    {
        $apiKey = trim((string) BroadcastSetting::getValue('fal_api_key', ''));
        if ($apiKey === '') {
            $apiKey = trim((string) config('services.fal.key', ''));
        }
        if ($apiKey === '' || str_contains($sampleUrl, '127.0.0.1') || str_contains($sampleUrl, 'localhost')) {
            return null;
        }

        try {
            $res = Http::timeout(22)
                ->withHeaders([
                    'Authorization' => 'Key ' . $apiKey,
                    'Content-Type' => 'application/json',
                ])
                ->post('https://fal.run/fal-ai/chatterbox/text-to-speech', [
                    'text' => mb_substr($text, 0, 500),
                    'audio_url' => $sampleUrl,
                    'exaggeration' => 0.45,
                    'cfg' => 0.5,
                ]);

            if (! $res->successful()) {
                return null;
            }

            $audioUrl = $res->json('audio.url') ?? $res->json('audio_url') ?? null;
            if (! $audioUrl) {
                return null;
            }

            $audioRes = Http::timeout(15)->get($audioUrl);
            if ($audioRes->successful() && strlen($audioRes->body()) > 512) {
                return [
                    'bytes' => $audioRes->body(),
                    'content_type' => $audioRes->header('Content-Type') ?: 'audio/wav',
                ];
            }
        } catch (\Throwable) {
            return null;
        }

        return null;
    }

    /**
     * Pure-PHP WebSocket client for Microsoft Edge Read Aloud Neural TTS
     * (with MUID cookie header, updated Chromium build, and automatic clock-skew retry).
     */
    protected function synthesizeViaEdgeNeural(string $text, string $edgeVoiceName, string $rateStr, string $pitchStr): ?string
    {
        $hosts = [
            'api.msedgeservices.com',
            'speech.platform.bing.com',
        ];

        foreach ($hosts as $host) {
            for ($attempt = 0; $attempt < 2; $attempt++) {
                $secMsGec = $this->generateSecMsGec();
                $connectionId = strtolower(str_replace('-', '', (string) Str::uuid()));
                $path = '/consumer/speech/synthesize/readaloud/edge/v1'
                    . '?TrustedClientToken=' . self::TRUSTED_CLIENT_TOKEN
                    . '&ConnectionId=' . $connectionId
                    . '&Sec-MS-GEC=' . $secMsGec
                    . '&Sec-MS-GEC-Version=' . self::SEC_MS_GEC_VERSION;

                $skewRetry = false;
                $audio = $this->runEdgeWebSocket($host, $path, $text, $edgeVoiceName, $rateStr, $pitchStr, $skewRetry);
                if ($audio !== null && strlen($audio) > 512) {
                    return $audio;
                }
                if (! $skewRetry) {
                    break;
                }
            }
        }

        return null;
    }

    protected function generateSecMsGec(): string
    {
        $unixNow = time() + $this->clockSkewSec;
        $ticks = (int) floor(($unixNow + 11644473600) / 300) * 300;
        $ticks100ns = number_format($ticks * 10000000, 0, '', '');

        return strtoupper(hash('sha256', $ticks100ns . self::TRUSTED_CLIENT_TOKEN));
    }

    protected function generateMuid(): string
    {
        return strtoupper(bin2hex(random_bytes(16)));
    }

    protected function runEdgeWebSocket(string $host, string $path, string $text, string $edgeVoiceName, string $rateStr, string $pitchStr, bool &$skewRetry = false): ?string
    {
        $context = stream_context_create([
            'ssl' => [
                'verify_peer' => true,
                'verify_peer_name' => true,
                'SNI_enabled' => true,
                'peer_name' => $host,
            ],
        ]);

        $errno = 0;
        $errstr = '';
        $socket = @stream_socket_client("tls://{$host}:443", $errno, $errstr, 5, STREAM_CLIENT_CONNECT, $context);
        if (! is_resource($socket)) {
            $this->lastEdgeError = "{$host}: socket error ({$errno}) {$errstr}";

            return null;
        }

        stream_set_timeout($socket, 10);

        try {
            $wsKey = base64_encode(random_bytes(16));
            $muid = $this->generateMuid();
            $major = explode('.', self::CHROMIUM_FULL_VERSION)[0] ?? '143';
            $ua = "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/{$major}.0.0.0 Safari/537.36 Edg/{$major}.0.0.0";

            $handshake = "GET {$path} HTTP/1.1\r\n"
                . "Host: {$host}\r\n"
                . "Upgrade: websocket\r\n"
                . "Connection: Upgrade\r\n"
                . "Sec-WebSocket-Key: {$wsKey}\r\n"
                . "Sec-WebSocket-Version: 13\r\n"
                . "Origin: chrome-extension://jdiccldimpdaibmpdkjnbmckianbfold\r\n"
                . "Pragma: no-cache\r\n"
                . "Cache-Control: no-cache\r\n"
                . "Accept-Encoding: gzip, deflate, br, zstd\r\n"
                . "Accept-Language: en-US,en;q=0.9\r\n"
                . "Cookie: muid={$muid};\r\n"
                . "User-Agent: {$ua}\r\n\r\n";

            if (@fwrite($socket, $handshake) === false) {
                $this->lastEdgeError = "{$host}: failed writing handshake";

                return null;
            }

            $responseHeaders = '';
            while (! str_contains($responseHeaders, "\r\n\r\n")) {
                $chunk = @fread($socket, 1024);
                if ($chunk === false || $chunk === '') {
                    $this->lastEdgeError = "{$host}: empty handshake response";

                    return null;
                }
                $responseHeaders .= $chunk;
                if (strlen($responseHeaders) > 8192) {
                    $this->lastEdgeError = "{$host}: oversized handshake header";

                    return null;
                }
            }

            if (! preg_match('/^HTTP\/1\.[01]\s+101\b/i', $responseHeaders)) {
                $statusLine = strtok($responseHeaders, "\r\n") ?: 'unknown status';
                $this->lastEdgeError = "{$host}: {$statusLine}";

                // Auto-adjust clock skew if server returned 403 with a Date header
                if (str_contains($statusLine, '403') && preg_match('/^Date:\s*(.+)$/mi', $responseHeaders, $dm)) {
                    $serverTs = strtotime(trim($dm[1]));
                    if ($serverTs !== false && abs($serverTs - (time() + $this->clockSkewSec)) > 30) {
                        $this->clockSkewSec = $serverTs - time();
                        $skewRetry = true;
                    }
                }

                return null;
            }

            $timestamp = gmdate('D M d Y H:i:s', time() + $this->clockSkewSec) . ' GMT+0000 (Coordinated Universal Time)';
            $configPayload = "X-Timestamp:{$timestamp}\r\n"
                . "Content-Type:application/json; charset=utf-8\r\n"
                . "Path:speech.config\r\n\r\n"
                . '{"context":{"synthesis":{"audio":{"metadataoptions":{"sentenceBoundaryEnabled":"false","wordBoundaryEnabled":"false"},"outputFormat":"audio-24khz-48kbitrate-mono-mp3"}}}}';

            $this->wsSendText($socket, $configPayload);

            $requestId = strtolower(str_replace('-', '', (string) Str::uuid()));
            $escapedText = htmlspecialchars($text, ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $langAttr = str_starts_with($edgeVoiceName, 'ms-') ? 'ms-MY' : 'id-ID';
            $ssml = "<speak version='1.0' xmlns='http://www.w3.org/2001/10/synthesis' xml:lang='{$langAttr}'>"
                . "<voice name='{$edgeVoiceName}'>"
                . "<prosody pitch='{$pitchStr}' rate='{$rateStr}' volume='+0%'>{$escapedText}</prosody>"
                . "</voice></speak>";

            $ssmlPayload = "X-RequestId:{$requestId}\r\n"
                . "Content-Type:application/ssml+xml\r\n"
                . "X-Timestamp:{$timestamp}\r\n"
                . "Path:ssml\r\n\r\n"
                . $ssml;

            $this->wsSendText($socket, $ssmlPayload);

            $mp3Buffer = '';
            $deadline = microtime(true) + 14.0;

            while (microtime(true) < $deadline) {
                $frame = $this->wsReadFrame($socket);
                if ($frame === null) {
                    break;
                }

                $opcode = $frame['opcode'];
                $payload = $frame['payload'];

                if ($opcode === 8) {
                    break;
                }
                if ($opcode === 9) {
                    $this->wsSendControl($socket, 10, $payload);
                    continue;
                }
                if ($opcode === 1) {
                    if (str_contains($payload, 'Path:turn.end')) {
                        break;
                    }
                } elseif ($opcode === 2) {
                    if (strlen($payload) >= 2) {
                        $headerLen = unpack('n', substr($payload, 0, 2))[1] ?? 0;
                        $headerPart = substr($payload, 2, $headerLen);
                        if (str_contains($headerPart, 'Path:audio')) {
                            $audioChunk = substr($payload, 2 + $headerLen);
                            if ($audioChunk !== '') {
                                $mp3Buffer .= $audioChunk;
                            }
                        }
                    }
                }
            }

            if ($mp3Buffer === '') {
                $this->lastEdgeError = "{$host}: connected (101) but received 0 audio bytes";

                return null;
            }

            return $mp3Buffer;
        } catch (\Throwable $e) {
            $this->lastEdgeError = "{$host}: exception " . $e->getMessage();

            return null;
        } finally {
            @fclose($socket);
        }
    }

    protected function wsSendText($socket, string $payload): void
    {
        $this->wsSendFrame($socket, 1, $payload);
    }

    protected function wsSendControl($socket, int $opcode, string $payload = ''): void
    {
        $this->wsSendFrame($socket, $opcode, $payload);
    }

    protected function wsSendFrame($socket, int $opcode, string $payload): void
    {
        $len = strlen($payload);
        $mask = random_bytes(4);
        $header = chr(0x80 | ($opcode & 0x0F));

        if ($len <= 125) {
            $header .= chr(0x80 | $len);
        } elseif ($len <= 65535) {
            $header .= chr(0x80 | 126) . pack('n', $len);
        } else {
            $header .= chr(0x80 | 127) . pack('J', $len);
        }

        $masked = $payload;
        for ($i = 0; $i < $len; $i++) {
            $masked[$i] = $payload[$i] ^ $mask[$i % 4];
        }

        @fwrite($socket, $header . $mask . $masked);
    }

    protected function wsReadExact($socket, int $length): ?string
    {
        $data = '';
        while (strlen($data) < $length) {
            $chunk = @fread($socket, $length - strlen($data));
            if ($chunk === false || $chunk === '') {
                return null;
            }
            $data .= $chunk;
        }

        return $data;
    }

    protected function wsReadFrame($socket): ?array
    {
        $head = $this->wsReadExact($socket, 2);
        if ($head === null) {
            return null;
        }

        $b1 = ord($head[0]);
        $b2 = ord($head[1]);
        $opcode = $b1 & 0x0F;
        $masked = ($b2 & 0x80) !== 0;
        $len = $b2 & 0x7F;

        if ($len === 126) {
            $ext = $this->wsReadExact($socket, 2);
            if ($ext === null) {
                return null;
            }
            $len = unpack('n', $ext)[1];
        } elseif ($len === 127) {
            $ext = $this->wsReadExact($socket, 8);
            if ($ext === null) {
                return null;
            }
            $len = unpack('J', $ext)[1];
        }

        $maskKey = $masked ? $this->wsReadExact($socket, 4) : '';
        if ($masked && $maskKey === null) {
            return null;
        }

        $payload = $len > 0 ? $this->wsReadExact($socket, $len) : '';
        if ($payload === null) {
            return null;
        }

        if ($masked && $len > 0) {
            for ($i = 0; $i < $len; $i++) {
                $payload[$i] = $payload[$i] ^ $maskKey[$i % 4];
            }
        }

        return ['opcode' => $opcode, 'payload' => $payload];
    }

    protected function synthesizeViaGoogleTts(string $cleanText): ?string
    {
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
}
