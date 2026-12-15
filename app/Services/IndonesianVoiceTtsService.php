<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class IndonesianVoiceTtsService
{
    private const TRUSTED_CLIENT_TOKEN = '6A5AA1D4EAFF4E9FB37E23D68491D6F4';
    private const CHROMIUM_FULL_VERSION = '130.0.2849.68';
    private const SEC_MS_GEC_VERSION = '1-130.0.2849.68';

    /**
     * Catalog of Indonesian broadcast & dubbing voices (Male & Female).
     */
    public static function voiceCatalog(): array
    {
        return [
            'anchor_female_nadya' => [
                'id' => 'anchor_female_nadya',
                'name' => 'Nadya Latuconsina',
                'gender' => 'female',
                'gender_label' => 'Perempuan',
                'role' => 'news_anchor',
                'role_label' => 'Pembaca Berita',
                'style' => 'Tegas, jernih & formal (Studio Utama)',
                'edge_voice' => 'id-ID-GadisNeural',
                'ssml_pitch' => '+0Hz',
                'ssml_rate' => '+2%',
                'fallback_rate' => 1.02,
                'fallback_pitch' => 1.02,
            ],
            'anchor_male_rendy' => [
                'id' => 'anchor_male_rendy',
                'name' => 'Rendy Pattinama',
                'gender' => 'male',
                'gender_label' => 'Laki-laki',
                'role' => 'news_anchor',
                'role_label' => 'Pembaca Berita',
                'style' => 'Berwibawa, berat & mantap (Berita Utama)',
                'edge_voice' => 'id-ID-ArdiNeural',
                'ssml_pitch' => '-4Hz',
                'ssml_rate' => '+0%',
                'fallback_rate' => 0.84,
                'fallback_pitch' => 0.78,
            ],
            'anchor_female_siti' => [
                'id' => 'anchor_female_siti',
                'name' => 'Siti Ohorella',
                'gender' => 'female',
                'gender_label' => 'Perempuan',
                'role' => 'news_anchor',
                'role_label' => 'Pembaca Berita',
                'style' => 'Cepat, aktual & energik (Reporter Lapangan)',
                'edge_voice' => 'id-ID-GadisNeural',
                'ssml_pitch' => '+8Hz',
                'ssml_rate' => '+9%',
                'fallback_rate' => 1.12,
                'fallback_pitch' => 1.08,
            ],
            'anchor_male_kevin' => [
                'id' => 'anchor_male_kevin',
                'name' => 'Kevin Tahapary',
                'gender' => 'male',
                'gender_label' => 'Laki-laki',
                'role' => 'news_anchor',
                'role_label' => 'Pembaca Berita',
                'style' => 'Dinamis & semangat (Sport & Breaking News)',
                'edge_voice' => 'id-ID-ArdiNeural',
                'ssml_pitch' => '+6Hz',
                'ssml_rate' => '+10%',
                'fallback_rate' => 0.92,
                'fallback_pitch' => 0.86,
            ],
            'dub_male_marvin' => [
                'id' => 'dub_male_marvin',
                'name' => 'Marvin Soumokil',
                'gender' => 'male',
                'gender_label' => 'Laki-laki',
                'role' => 'dubbing',
                'role_label' => 'Dubbing',
                'style' => 'Dalam, hangat & sinematik (Dokumenter)',
                'edge_voice' => 'id-ID-ArdiNeural',
                'ssml_pitch' => '-12Hz',
                'ssml_rate' => '-8%',
                'fallback_rate' => 0.78,
                'fallback_pitch' => 0.72,
            ],
            'dub_female_clara' => [
                'id' => 'dub_female_clara',
                'name' => 'Clara Pattipeilohy',
                'gender' => 'female',
                'gender_label' => 'Perempuan',
                'role' => 'dubbing',
                'role_label' => 'Dubbing',
                'style' => 'Ramah & ekspresif (Iklan, Promo & Narasi)',
                'edge_voice' => 'id-ID-GadisNeural',
                'ssml_pitch' => '+10Hz',
                'ssml_rate' => '-4%',
                'fallback_rate' => 0.96,
                'fallback_pitch' => 1.06,
            ],
            'dub_male_hendrik' => [
                'id' => 'dub_male_hendrik',
                'name' => 'Bapak Hendrik',
                'gender' => 'male',
                'gender_label' => 'Laki-laki',
                'role' => 'dubbing',
                'role_label' => 'Dubbing',
                'style' => 'Matang, tenang & berkarisma (Narator Senior)',
                'edge_voice' => 'id-ID-ArdiNeural',
                'ssml_pitch' => '-18Hz',
                'ssml_rate' => '-12%',
                'fallback_rate' => 0.74,
                'fallback_pitch' => 0.68,
            ],
            'dub_female_maya' => [
                'id' => 'dub_female_maya',
                'name' => 'Maya Souissa',
                'gender' => 'female',
                'gender_label' => 'Perempuan',
                'role' => 'dubbing',
                'role_label' => 'Dubbing',
                'style' => 'Ceria, ringan & segar (Hiburan & Konten)',
                'edge_voice' => 'id-ID-GadisNeural',
                'ssml_pitch' => '+16Hz',
                'ssml_rate' => '+4%',
                'fallback_rate' => 1.08,
                'fallback_pitch' => 1.14,
            ],
        ];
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
     * Synthesize Indonesian MP3 using Microsoft Edge Neural TTS (real Male/Female voices)
     * with automatic fallback to Google TTS if Edge WebSocket is unavailable.
     *
     * @return array{audio: string|null, engine: string, voice: array}
     */
    public function synthesize(string $rawText, ?string $voiceId = null, ?int $rateOffsetPct = null, ?int $pitchOffsetHz = null): array
    {
        $voice = $this->resolveVoice($voiceId);
        $cleanText = $this->cleanSpokenScript($rawText);

        if ($cleanText === '') {
            return ['audio' => null, 'engine' => 'none', 'voice' => $voice];
        }

        $cleanText = mb_substr($cleanText, 0, 1500);

        $baseRate = (int) preg_replace('/[^-\d]/', '', (string) $voice['ssml_rate']);
        $basePitch = (int) preg_replace('/[^-\d]/', '', (string) $voice['ssml_pitch']);
        $finalRate = max(-35, min(35, $baseRate + (int) ($rateOffsetPct ?? 0)));
        $finalPitch = max(-30, min(30, $basePitch + (int) ($pitchOffsetHz ?? 0)));

        $rateStr = ($finalRate >= 0 ? '+' : '') . $finalRate . '%';
        $pitchStr = ($finalPitch >= 0 ? '+' : '') . $finalPitch . 'Hz';

        // 1. Primary: Pure-PHP Microsoft Edge Neural TTS (real Male id-ID-ArdiNeural & Female id-ID-GadisNeural)
        $edgeMp3 = $this->synthesizeViaEdgeNeural($cleanText, $voice['edge_voice'], $rateStr, $pitchStr);
        if ($edgeMp3 !== null && strlen($edgeMp3) > 512) {
            return [
                'audio' => $edgeMp3,
                'engine' => 'edge-neural',
                'voice' => $voice,
            ];
        }

        // 2. Fallback: Google Translate TTS MP3 (browser applies voice DSP pitch/EQ shaping for Male/Female distinction)
        $googleMp3 = $this->synthesizeViaGoogleTts($cleanText);
        if ($googleMp3 !== null && strlen($googleMp3) > 256) {
            return [
                'audio' => $googleMp3,
                'engine' => 'google-fallback',
                'voice' => $voice,
            ];
        }

        return ['audio' => null, 'engine' => 'failed', 'voice' => $voice];
    }

    /**
     * Pure-PHP WebSocket client for Microsoft Edge Read Aloud Neural TTS.
     */
    protected function synthesizeViaEdgeNeural(string $text, string $edgeVoiceName, string $rateStr, string $pitchStr): ?string
    {
        $hosts = [
            'speech.platform.bing.com',
            'api.msedgeservices.com',
        ];

        $secMsGec = $this->generateSecMsGec();
        $connectionId = strtoupper(str_replace('-', '', (string) Str::uuid()));
        $path = '/consumer/speech/synthesize/readaloud/edge/v1'
            . '?TrustedClientToken=' . self::TRUSTED_CLIENT_TOKEN
            . '&Sec-MS-GEC=' . $secMsGec
            . '&Sec-MS-GEC-Version=' . self::SEC_MS_GEC_VERSION
            . '&ConnectionId=' . $connectionId;

        foreach ($hosts as $host) {
            $audio = $this->runEdgeWebSocket($host, $path, $text, $edgeVoiceName, $rateStr, $pitchStr);
            if ($audio !== null && strlen($audio) > 512) {
                return $audio;
            }
        }

        return null;
    }

    protected function generateSecMsGec(): string
    {
        // Windows File Time epoch offset (1601-01-01 to 1970-01-01)
        $ticks = (int) floor((time() + 11644473600) / 300) * 300;
        $ticks100ns = number_format($ticks * 10000000, 0, '', '');

        return strtoupper(hash('sha256', $ticks100ns . self::TRUSTED_CLIENT_TOKEN));
    }

    protected function runEdgeWebSocket(string $host, string $path, string $text, string $edgeVoiceName, string $rateStr, string $pitchStr): ?string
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
        $socket = @stream_socket_client("tls://{$host}:443", $errno, $errstr, 6, STREAM_CLIENT_CONNECT, $context);
        if (! is_resource($socket)) {
            return null;
        }

        stream_set_timeout($socket, 10);

        try {
            $wsKey = base64_encode(random_bytes(16));
            $ua = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/' . self::CHROMIUM_FULL_VERSION . ' Safari/537.36 Edg/' . self::CHROMIUM_FULL_VERSION;

            $handshake = "GET {$path} HTTP/1.1\r\n"
                . "Host: {$host}\r\n"
                . "Upgrade: websocket\r\n"
                . "Connection: Upgrade\r\n"
                . "Sec-WebSocket-Key: {$wsKey}\r\n"
                . "Sec-WebSocket-Version: 13\r\n"
                . "Origin: chrome-extension://jdiccldimpdaibmpdkjnbmckianbfold\r\n"
                . "Pragma: no-cache\r\n"
                . "Cache-Control: no-cache\r\n"
                . "User-Agent: {$ua}\r\n\r\n";

            if (@fwrite($socket, $handshake) === false) {
                return null;
            }

            $responseHeaders = '';
            while (! str_contains($responseHeaders, "\r\n\r\n")) {
                $chunk = @fread($socket, 1024);
                if ($chunk === false || $chunk === '') {
                    return null;
                }
                $responseHeaders .= $chunk;
                if (strlen($responseHeaders) > 8192) {
                    return null;
                }
            }

            if (! preg_match('/^HTTP\/1\.[01]\s+101\b/i', $responseHeaders)) {
                return null;
            }

            $timestamp = gmdate('D M d Y H:i:s') . ' GMT+0000 (Coordinated Universal Time)';
            $configPayload = "X-Timestamp:{$timestamp}\r\n"
                . "Content-Type:application/json; charset=utf-8\r\n"
                . "Path:speech.config\r\n\r\n"
                . '{"context":{"synthesis":{"audio":{"metadataoptions":{"sentenceBoundaryEnabled":"false","wordBoundaryEnabled":"false"},"outputFormat":"audio-24khz-48kbitrate-mono-mp3"}}}}';

            $this->wsSendText($socket, $configPayload);

            $requestId = strtolower(str_replace('-', '', (string) Str::uuid()));
            $escapedText = htmlspecialchars($text, ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $ssml = "<speak version='1.0' xmlns='http://www.w3.org/2001/10/synthesis' xml:lang='id-ID'>"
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

                if ($opcode === 8) { // Close
                    break;
                }
                if ($opcode === 9) { // Ping -> Pong
                    $this->wsSendControl($socket, 10, $payload);
                    continue;
                }
                if ($opcode === 1) { // Text control frame
                    if (str_contains($payload, 'Path:turn.end')) {
                        break;
                    }
                } elseif ($opcode === 2) { // Binary audio frame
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

            return $mp3Buffer !== '' ? $mp3Buffer : null;
        } catch (\Throwable) {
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
