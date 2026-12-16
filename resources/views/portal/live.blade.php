<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $stationName }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/nusa-tv-logo.svg') }}">
    <script src="https://cdn.jsdelivr.net/npm/hls.js@1.5.17/dist/hls.min.js" defer></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            background: #000000;
        }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="m-0 h-screen w-screen overflow-hidden bg-black p-0">
    <div
        class="fixed inset-0 h-screen w-screen overflow-hidden bg-black"
        @click="handleTvTap()"
        @dblclick="toggleTvFullscreen()"
        x-data="nusaLivePlayer({
            hlsUrl: @js($liveHlsUrl),
            watchUrl: @js($liveEmbedUrl ?? $liveStreamUrl),
            streamKey: @js($liveStreamKey),
            hasNewsVideo: {{ ! empty($latestNewsVideo) ? 'true' : 'false' }},
            encoderOnline: {{ ! empty($encoderOnline) ? 'true' : 'false' }},
            tvFullscreen: true,
            playoutStatus: @js($live['playout_status']),
            currentPlayout: @js($live['current_playout_item'] ?? null),
            nextPlayout: @js($live['next_playout_item'] ?? null)
        })"
        x-init="init()">

        {{-- 1. Scheduled Auto Playout (Video / Audio / YouTube Embed) — Pure Fullscreen, Zero Text --}}
        <template x-if="playerMode === 'playout_video'">
            <div class="h-full w-full bg-black">
                <template x-if="activePlayoutVideoType === 'youtube' || activePlayoutVideoType === 'iframe'">
                    <iframe
                        :src="activePlayoutEmbedUrl"
                        class="h-full w-full border-0"
                        allow="autoplay; fullscreen; picture-in-picture"
                        allowfullscreen>
                    </iframe>
                </template>

                <template x-if="activePlayoutVideoType === 'audio'">
                    <div class="relative h-full w-full bg-black">
                        <img src="{{ asset('images/tv/studio-hero.jpg') }}" alt="" class="h-full w-full object-cover">
                        <audio
                            x-ref="playoutVideo"
                            autoplay
                            playsinline
                            :muted="isMuted"
                            @ended="onPlayoutVideoEnded()"
                            @volumechange="isMuted = $event.target.muted"
                            class="hidden">
                        </audio>
                    </div>
                </template>

                <template x-if="activePlayoutVideoType !== 'youtube' && activePlayoutVideoType !== 'iframe' && activePlayoutVideoType !== 'audio'">
                    <video
                        x-ref="playoutVideo"
                        autoplay
                        playsinline
                        :muted="isMuted"
                        @ended="onPlayoutVideoEnded()"
                        @volumechange="isMuted = $event.target.muted"
                        poster="{{ asset('images/tv/studio-hero.jpg') }}"
                        class="h-full w-full bg-black object-cover">
                    </video>
                </template>
            </div>
        </template>

        {{-- 2. Live HLS Stream — Pure Fullscreen, Zero Text --}}
        <template x-if="playerMode === 'hls'">
            <video
                x-ref="hlsVideo"
                autoplay
                playsinline
                :muted="isMuted"
                poster="{{ asset('images/tv/studio-hero.jpg') }}"
                class="h-full w-full bg-black object-cover">
            </video>
        </template>

        {{-- 3. Direct Live Embed — Pure Fullscreen, Zero Text --}}
        <template x-if="playerMode === 'watch_embed'">
            <iframe
                src="{{ $liveEmbedUrl ?? $liveStreamUrl }}"
                class="h-full w-full border-0"
                allow="autoplay; fullscreen; picture-in-picture"
                allowfullscreen>
            </iframe>
        </template>

        {{-- 4. Uploaded News Video Fallback — Pure Fullscreen, Zero Text --}}
        @if (! empty($latestNewsVideo))
            <template x-if="playerMode === 'news_video'">
                <video
                    autoplay
                    playsinline
                    loop
                    :muted="isMuted"
                    poster="{{ $latestNewsVideo->image_url }}"
                    class="h-full w-full bg-black object-cover">
                    <source src="{{ $latestNewsVideo->video_url }}" type="video/mp4">
                </video>
            </template>
        @endif

        {{-- 5. Clean Studio Visual Standby — Pure Fullscreen Image Only, Zero Text --}}
        <template x-if="playerMode === 'poster'">
            <div class="h-full w-full bg-black">
                <img src="{{ asset('images/tv/studio-hero.jpg') }}" alt="" class="h-full w-full object-cover">
            </div>
        </template>
    </div>
</body>
</html>
