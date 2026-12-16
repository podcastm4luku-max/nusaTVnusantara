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

        {{-- 1A. Scheduled Auto Playout: YouTube / Iframe — Pure Fullscreen --}}
        <template x-if="playerMode === 'playout_video' && (activePlayoutVideoType === 'youtube' || activePlayoutVideoType === 'iframe')">
            <iframe
                :src="activePlayoutEmbedUrl"
                class="h-full w-full border-0"
                allow="autoplay; fullscreen; picture-in-picture"
                allowfullscreen>
            </iframe>
        </template>

        {{-- 1B. Scheduled Auto Playout: Audio (MP3) — Fullscreen Studio Visual + Hidden Audio --}}
        <template x-if="playerMode === 'playout_video' && activePlayoutVideoType === 'audio'">
            <div class="relative h-full w-full bg-black">
                <img src="{{ asset('images/tv/studio-hero.jpg') }}" alt="" class="h-full w-full object-cover">
                <audio
                    x-ref="playoutAudioEl"
                    :src="activePlayoutVideoUrl"
                    autoplay
                    playsinline
                    :muted="isMuted"
                    @loadedmetadata="onPlayoutMediaLoaded($event.target)"
                    @canplay="onPlayoutMediaCanPlay($event.target)"
                    @ended="onPlayoutVideoEnded()"
                    @volumechange="isMuted = $event.target.muted"
                    class="hidden">
                </audio>
            </div>
        </template>

        {{-- 1C. Scheduled Auto Playout: HLS (.m3u8) — Pure Fullscreen --}}
        <template x-if="playerMode === 'playout_video' && activePlayoutVideoType === 'hls'">
            <video
                x-ref="playoutHlsEl"
                autoplay
                playsinline
                :muted="isMuted"
                @ended="onPlayoutVideoEnded()"
                @volumechange="isMuted = $event.target.muted"
                poster="{{ asset('images/tv/studio-hero.jpg') }}"
                class="h-full w-full bg-black object-cover">
            </video>
        </template>

        {{-- 1D. Scheduled Auto Playout: Direct Video (MP4 / WebM / MOV / MKV) — Pure Fullscreen --}}
        <template x-if="playerMode === 'playout_video' && activePlayoutVideoType === 'mp4'">
            <video
                x-ref="playoutVideoEl"
                :src="activePlayoutVideoUrl"
                autoplay
                playsinline
                preload="auto"
                :muted="isMuted"
                @loadedmetadata="onPlayoutMediaLoaded($event.target)"
                @canplay="onPlayoutMediaCanPlay($event.target)"
                @ended="onPlayoutVideoEnded()"
                @volumechange="isMuted = $event.target.muted"
                poster="{{ asset('images/tv/studio-hero.jpg') }}"
                class="h-full w-full bg-black object-cover">
            </video>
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

        {{-- Bottom Broadcast Running Text Ticker (TV Mode — Only on /live) --}}
        @if ($breakingNews->isNotEmpty())
            <div class="fixed bottom-0 left-0 right-0 z-30 border-t-2 border-[#e11d48] bg-gradient-to-r from-[#07163b]/95 via-[#0e2a70]/95 to-[#07163b]/95 backdrop-blur-md shadow-2xl">
                <div class="flex w-full items-center overflow-hidden">
                    <div class="relative z-10 flex shrink-0 items-center gap-2 bg-[#e11d48] px-4 py-2.5 text-xs font-black tracking-widest text-white uppercase shadow-lg">
                        <span class="h-2 w-2 rounded-full bg-white animate-pulse"></span>
                        <span>BREAKING</span>
                    </div>
                    <div class="ticker-wrap relative flex-1 overflow-hidden py-2.5 pl-4">
                        <div class="ticker-track flex w-max items-center gap-12 animate-marquee">
                            @foreach ($breakingNews->concat($breakingNews) as $ticker)
                                <span class="inline-flex items-center gap-2.5 text-sm font-semibold text-white whitespace-nowrap">
                                    <span class="rounded bg-amber-400/20 px-2 py-0.5 text-[11px] font-extrabold tracking-wider text-amber-300 uppercase border border-amber-300/35">{{ $ticker->label }}</span>
                                    <span>{{ $ticker->content }}</span>
                                    <span class="text-rose-400">•</span>
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</body>
</html>
