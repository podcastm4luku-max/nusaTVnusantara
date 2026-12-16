@extends('layouts.tv')

@section('title', $stationName . ' — ' . $stationSubtitle . ' | Siaran Langsung 24 Jam WIT')

@section('content')
    {{-- HERO BROADCAST STAGE: LIVE PLAYER + EPG ON AIR / COMING UP --}}
    <section class="hero-studio-bg relative border-b-4 border-[#e11d48] py-8 lg:py-10">
        <div class="mx-auto max-w-7xl px-4">
            {{-- Station Identity Strip --}}
            <div class="mb-5 flex flex-wrap items-center justify-between gap-4">
                <div class="inline-flex items-center gap-2 rounded-full border border-amber-300/40 bg-amber-400/15 px-3.5 py-1 text-[11px] font-extrabold tracking-[0.2em] text-amber-300 uppercase">
                    <span class="h-2 w-2 rounded-full bg-rose-500 animate-pulse"></span>
                    {{ $stationTagline }}
                </div>
                <div class="flex items-center gap-2.5">
                    <a href="{{ route('live') }}" class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-[#e11d48] to-[#dc2626] px-5 py-2.5 text-xs font-extrabold tracking-wider text-white uppercase shadow-lg shadow-rose-600/35 hover:from-rose-500 hover:to-red-500 transition">
                        ▶ Tonton Layar Penuh
                    </a>
                    <a href="{{ route('schedule') }}" class="inline-flex items-center gap-2 rounded-xl border border-blue-300/30 bg-white/10 px-4 py-2.5 text-xs font-bold text-white hover:bg-white/20 transition">
                        Jadwal 24 Jam WIT
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                {{-- Left 8 Columns: Live Streaming Stage Connected to Auto Playout + Channel 1 HLS + Watch Viewer --}}
                <div class="lg:col-span-8"
                    x-data="nusaLivePlayer({
                        hlsUrl: @js($liveHlsUrl),
                        watchUrl: @js($liveEmbedUrl ?? $liveStreamUrl),
                        streamKey: @js($liveStreamKey),
                        hasNewsVideo: {{ $latestNewsVideo ? 'true' : 'false' }},
                        encoderOnline: {{ ! empty($encoderOnline) ? 'true' : 'false' }},
                        playoutStatus: @js($live['playout_status']),
                        currentPlayout: @js($live['current_playout_item'] ?? null),
                        nextPlayout: @js($live['next_playout_item'] ?? null)
                    })"
                    x-init="init()">
                    <div class="overflow-hidden rounded-2xl border border-sky-300/25 bg-[#06122e] shadow-2xl shadow-blue-950/70 on-air-glow">
                        {{-- Player Top Broadcast Telemetry Bar --}}
                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-blue-300/20 bg-gradient-to-r from-[#0e2d7a] via-[#133a99] to-[#0e2d7a] px-4 py-2.5">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="inline-flex shrink-0 items-center gap-1.5 rounded-md bg-[#e11d48] px-2.5 py-0.5 text-[11px] font-black tracking-widest text-white uppercase shadow">
                                    <span class="h-1.5 w-1.5 rounded-full bg-white animate-ping"></span>
                                    <span x-text="playerMode === 'playout_video' ? 'PLAYOUT ON AIR' : (playerMode === 'news_video' ? 'VIDEO BERITA' : (streamOnline ? 'LIVE ON AIR' : 'LIVE'))">LIVE</span>
                                </span>
                                <span class="truncate text-xs font-bold tracking-wide text-white uppercase"
                                    x-text="playerMode === 'playout_video' && currentPlayout ? (currentPlayout.title + ' • ' + currentPlayout.time_range) : (playerMode === 'news_video' ? @js($latestNewsVideo?->title ?? ($stationName . ' — VIDEO BERITA')) : @js($stationName . ' — SIARAN LANGSUNG'))">
                                    {{ $stationName }} — SIARAN LANGSUNG
                                </span>
                            </div>
                            <div class="flex items-center gap-2 text-[11px] shrink-0">
                                <template x-if="playerMode === 'playout_video' && remainingText">
                                    <span class="hidden rounded-md bg-black/35 px-2 py-1 font-mono text-[10px] font-bold text-amber-300 sm:inline"
                                        x-text="'Sisa ' + remainingText"></span>
                                </template>
                                <template x-if="currentPlayout && currentPlayout.has_video && playerMode !== 'playout_video'">
                                    <button @click="switchToPlayout()" type="button"
                                        class="rounded-md border border-emerald-400/40 bg-emerald-500/20 px-2.5 py-1 font-bold text-emerald-200 hover:bg-emerald-500/30">
                                        ▶ Playout
                                    </button>
                                </template>
                                <button @click="togglePlayerSource()" type="button"
                                    class="rounded-md border border-blue-300/30 bg-white/10 px-2.5 py-1 font-semibold text-white hover:bg-white/20">
                                    <span x-text="playerMode === 'watch_embed' ? 'Mode Playout' : 'Player Live'"></span>
                                </button>
                            </div>
                        </div>

                        {{-- 16:9 Broadcast Viewport --}}
                        <div class="relative aspect-video w-full bg-[#040c21]">
                            {{-- Scheduled Auto Playout: YouTube / Iframe --}}
                            <template x-if="playerMode === 'playout_video' && (activePlayoutVideoType === 'youtube' || activePlayoutVideoType === 'iframe')">
                                <iframe
                                    :src="activePlayoutEmbedUrl"
                                    class="h-full w-full border-0"
                                    allow="autoplay; fullscreen; picture-in-picture"
                                    allowfullscreen
                                    title="Playout Terjadwal {{ $stationName }}">
                                </iframe>
                            </template>

                            {{-- Scheduled Auto Playout: Audio (MP3 / WAV / M4A) --}}
                            <template x-if="playerMode === 'playout_video' && activePlayoutVideoType === 'audio'">
                                <div class="relative flex h-full w-full flex-col items-center justify-center overflow-hidden bg-black p-6 text-center">
                                    <img src="{{ asset('images/tv/studio-hero.jpg') }}" alt="Studio {{ $stationName }}" class="absolute inset-0 h-full w-full object-cover opacity-35">
                                    <div class="absolute inset-0 bg-gradient-to-t from-[#06122e] via-[#0b225c]/80 to-[#06122e]/60"></div>
                                    <div class="relative z-10 flex w-full max-w-xl flex-col items-center">
                                        <span class="inline-flex items-center gap-2 rounded-full bg-[#e11d48] px-3.5 py-1 text-[11px] font-black tracking-widest text-white uppercase shadow-lg">
                                            <span class="h-2 w-2 rounded-full bg-white animate-ping"></span>
                                            🎵 SIARAN AUDIO / MUSIK ON AIR
                                        </span>
                                        <h3 class="mt-3 font-display text-2xl font-bold text-white sm:text-3xl" x-text="currentPlayout?.title || 'Siaran Audio NUSA TV'"></h3>
                                        <p class="mt-1 font-mono text-xs font-bold text-amber-300" x-text="currentPlayout?.time_range || ''"></p>
                                        <div class="mt-5 w-full rounded-2xl border border-sky-300/30 bg-black/60 p-3 backdrop-blur">
                                            <audio
                                                x-ref="playoutAudioEl"
                                                :src="activePlayoutVideoUrl"
                                                controls
                                                autoplay
                                                playsinline
                                                :muted="isMuted"
                                                @loadedmetadata="onPlayoutMediaLoaded($event.target)"
                                                @canplay="onPlayoutMediaCanPlay($event.target)"
                                                @ended="onPlayoutVideoEnded()"
                                                @volumechange="isMuted = $event.target.muted"
                                                class="w-full">
                                                Browser Anda tidak mendukung pemutar audio HTML5.
                                            </audio>
                                        </div>
                                    </div>
                                    <button x-show="isMuted" x-cloak @click="unmutePlayout()" type="button"
                                        class="absolute right-3 top-3 z-20 inline-flex items-center gap-1.5 rounded-full bg-black/75 px-3.5 py-1.5 text-xs font-extrabold text-amber-300 border border-amber-400/50 shadow-lg hover:bg-amber-400 hover:text-[#081a4b] transition">
                                        🔊 Aktifkan Suara
                                    </button>
                                </div>
                            </template>

                            {{-- Scheduled Auto Playout: HLS (.m3u8) --}}
                            <template x-if="playerMode === 'playout_video' && activePlayoutVideoType === 'hls'">
                                <div class="relative h-full w-full bg-black">
                                    <video
                                        x-ref="playoutHlsEl"
                                        controls
                                        autoplay
                                        playsinline
                                        :muted="isMuted"
                                        @ended="onPlayoutVideoEnded()"
                                        @volumechange="isMuted = $event.target.muted"
                                        poster="{{ asset('images/tv/studio-hero.jpg') }}"
                                        class="h-full w-full bg-black object-contain">
                                    </video>
                                    <button x-show="isMuted" x-cloak @click="unmutePlayout()" type="button"
                                        class="absolute right-3 top-3 z-20 inline-flex items-center gap-1.5 rounded-full bg-black/75 px-3.5 py-1.5 text-xs font-extrabold text-amber-300 border border-amber-400/50 shadow-lg hover:bg-amber-400 hover:text-[#081a4b] transition">
                                        🔊 Aktifkan Suara
                                    </button>
                                </div>
                            </template>

                            {{-- Scheduled Auto Playout: Direct Video (MP4 / WebM / MOV / MKV) --}}
                            <template x-if="playerMode === 'playout_video' && activePlayoutVideoType === 'mp4'">
                                <div class="relative h-full w-full bg-black">
                                    <video
                                        x-ref="playoutVideoEl"
                                        :src="activePlayoutVideoUrl"
                                        controls
                                        autoplay
                                        playsinline
                                        preload="auto"
                                        :muted="isMuted"
                                        @loadedmetadata="onPlayoutMediaLoaded($event.target)"
                                        @canplay="onPlayoutMediaCanPlay($event.target)"
                                        @ended="onPlayoutVideoEnded()"
                                        @volumechange="isMuted = $event.target.muted"
                                        poster="{{ asset('images/tv/studio-hero.jpg') }}"
                                        class="h-full w-full bg-black object-contain">
                                        Browser Anda tidak mendukung pemutar video HTML5.
                                    </video>
                                    <button x-show="isMuted" x-cloak @click="unmutePlayout()" type="button"
                                        class="absolute right-3 top-3 z-20 inline-flex items-center gap-1.5 rounded-full bg-black/75 px-3.5 py-1.5 text-xs font-extrabold text-amber-300 border border-amber-400/50 shadow-lg hover:bg-amber-400 hover:text-[#081a4b] transition">
                                        🔊 Aktifkan Suara
                                    </button>
                                </div>
                            </template>

                            {{-- Live HLS Video (Auto-plays when Channel 1 ch1-live-2026 is ONLINE from OBS/vMix!) --}}
                            <template x-if="playerMode === 'hls'">
                                <video x-ref="hlsVideo" controls autoplay muted playsinline poster="{{ asset('images/tv/studio-hero.jpg') }}" class="h-full w-full bg-black object-contain"></video>
                            </template>

                            {{-- Direct Live YouTube / Stream Embed Player --}}
                            <template x-if="playerMode === 'watch_embed'">
                                <iframe
                                    src="{{ $liveEmbedUrl ?? $liveStreamUrl }}"
                                    class="h-full w-full border-0"
                                    allow="autoplay; fullscreen; picture-in-picture"
                                    allowfullscreen
                                    title="Live Streaming {{ $stationName }} - {{ $liveStreamKey }}">
                                </iframe>
                            </template>

                            {{-- Uploaded News Video (up to 1 GB) --}}
                            @if ($latestNewsVideo)
                                <template x-if="playerMode === 'news_video'">
                                    <video controls playsinline poster="{{ $latestNewsVideo->image_url }}" class="h-full w-full bg-black object-contain">
                                        <source src="{{ $latestNewsVideo->video_url }}" type="video/mp4">
                                        Browser Anda tidak mendukung pemutar video HTML5.
                                    </video>
                                </template>
                            @endif

                            {{-- Studio Broadcast Standby View (Shown cleanly when Channel 1 is OFFLINE & waiting for scheduled video) --}}
                            <template x-if="playerMode === 'poster'">
                                <div class="relative h-full w-full">
                                    <img src="{{ asset('images/tv/studio-hero.jpg') }}" alt="Studio {{ $stationName }}" class="h-full w-full object-cover opacity-90">
                                    <div class="absolute inset-0 bg-gradient-to-t from-[#091c4d] via-[#0b225c]/30 to-transparent"></div>
                                    <div class="absolute inset-0 flex flex-col items-center justify-center p-6 text-center">
                                        <span class="rounded-full bg-[#e11d48] px-3.5 py-1 text-xs font-black tracking-widest uppercase shadow-lg">LIVE ON AIR 24 JAM</span>
                                        <h2 class="mt-3 font-display text-2xl font-bold text-white sm:text-3xl"
                                            x-text="currentPlayout ? currentPlayout.title : @js($live['on_air']?->program_name ?? 'Saksikan Siaran Kami')">
                                            {{ $live['on_air']?->program_name ?? 'Saksikan Siaran Kami' }}
                                        </h2>
                                        <p class="mt-1.5 max-w-lg text-sm text-blue-100">
                                            {{ $live['on_air']?->notes ?? 'Berita terkini, dialog publik, dan informasi dari Maluku untuk Indonesia.' }}
                                        </p>
                                        <template x-if="nextPlayout && nextPlayout.has_video">
                                            <div class="mt-2.5 inline-flex flex-wrap items-center justify-center gap-2 rounded-full bg-emerald-950/80 px-4 py-1.5 text-xs font-bold text-emerald-200 border border-emerald-400/40 shadow">
                                                <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                                <span x-text="'Video Terjadwal Berikutnya: ' + nextPlayout.title + ' (' + nextPlayout.time_range + ')'"></span>
                                                <span x-show="countdownText" class="rounded bg-amber-400 px-2 py-0.5 font-mono text-[11px] font-black text-[#081a4b]" x-text="'Mulai ' + countdownText"></span>
                                            </div>
                                        </template>
                                        <div class="mt-2 inline-flex items-center gap-2 rounded-full bg-black/45 px-3 py-1 font-mono text-[11px] text-sky-200 border border-white/15">
                                            <span class="h-2 w-2 rounded-full" :class="streamOnline ? 'bg-emerald-400 animate-ping' : 'bg-amber-400'"></span>
                                            <span x-text="streamOnline ? 'Siaran Channel 1 Aktif (' + streamKey + ')' : 'Auto Playout Sinkron Jam WIT • Auto-cek sinyal'"></span>
                                        </div>
                                        <div class="mt-5 flex flex-wrap items-center justify-center gap-3">
                                            <button @click="openLiveWatch()" type="button"
                                                class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-[#e11d48] to-[#dc2626] px-7 py-3 text-sm font-extrabold tracking-wider text-white uppercase shadow-xl shadow-rose-600/40 hover:scale-105 transition">
                                                ▶ TONTON LIVE STREAMING
                                            </button>
                                            @if ($latestNewsVideo)
                                                <button @click="switchToNewsVideo()" type="button"
                                                    class="inline-flex items-center gap-2 rounded-full bg-amber-400 px-6 py-3 text-sm font-extrabold tracking-wider text-[#081a4b] uppercase shadow-xl hover:bg-amber-300 transition">
                                                    ▶ PUTAR VIDEO BERITA
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>

                        {{-- Player Bottom Broadcast Status Bar (Clean, no external YouTube/FB link text) --}}
                        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-blue-300/20 bg-[#0d286d] px-4 py-3 text-xs">
                            <div class="flex flex-wrap items-center gap-2 text-blue-100">
                                <span class="inline-flex items-center gap-1.5 font-bold text-white">
                                    <span class="h-2 w-2 rounded-full" :class="encoderOnline ? 'bg-emerald-400 animate-pulse' : 'bg-rose-400'"></span>
                                    <span x-text="encoderOnline ? 'SIARAN LANGSUNG STUDIO ONLINE' : 'SIARAN DIGITAL 24 JAM WIT'">
                                        {{ ! empty($encoderOnline) ? 'SIARAN LANGSUNG STUDIO ONLINE' : 'SIARAN DIGITAL 24 JAM WIT' }}
                                    </span>
                                </span>
                                <span class="hidden text-blue-300/50 sm:inline">•</span>
                                <span class="hidden text-sky-200 sm:inline">Auto Playout {{ $live['playout_mode'] }} ({{ $live['playout_status'] }})</span>
                            </div>
                            <a href="{{ route('live') }}"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-white px-3 py-1.5 font-extrabold text-[#0c2563] hover:bg-amber-300 transition">
                                ▶ Buka Layar Penuh Live Streaming
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Right 4 Columns: Live EPG Card (ON AIR + COMING UP + Rundown — Auto-Synced with Admin DB every 10s) --}}
                @php
                    $initialScheduleRows = $live['schedule']->map(fn ($row) => [
                        'id' => $row['slot']->id,
                        'program_name' => $row['slot']->program_name,
                        'time_range' => $row['slot']->time_range_label,
                        'status' => $row['status'],
                        'has_video' => (bool) ($row['slot']->has_video ?? false),
                    ])->values();
                @endphp
                <div class="flex flex-col gap-4 lg:col-span-4"
                    x-data="nusaLiveSync({
                        onAirTitle: @js($live['emergency_live'] ? 'LIVE STUDIO AMBON' : ($live['on_air']?->program_name ?? 'Detik News')),
                        onAirTime: @js($live['on_air']?->time_range_label ?? '24 Jam WIT'),
                        onAirNotes: @js($live['on_air']?->notes ?? 'Siaran informasi aktual, dialog publik, dan inspirasi dari Maluku untuk Indonesia.'),
                        nextUpTitle: @js($live['next_up']?->program_name ?? 'Program Berikutnya'),
                        nextUpTime: @js($live['next_up']?->time_range_label ?? 'Segera'),
                        playoutMode: @js($live['playout_mode']),
                        playoutStatus: @js($live['playout_status']),
                        emergencyLive: {{ $live['emergency_live'] ? 'true' : 'false' }},
                        schedule: @js($initialScheduleRows)
                    })"
                    x-init="init()">
                    {{-- SEDANG TAYANG (ON AIR) Card --}}
                    <div class="rounded-2xl bg-gradient-to-br from-[#be123c] via-[#9f1239] to-[#1e3a8a] p-5 border border-rose-300/40 shadow-xl relative overflow-hidden">
                        <div class="absolute right-0 top-0 h-28 w-28 rounded-full bg-amber-400/20 blur-2xl"></div>
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-extrabold tracking-widest text-amber-200 uppercase">Sedang Tayang</span>
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-white px-2.5 py-0.5 text-[10px] font-black tracking-wider text-[#be123c] uppercase shadow">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#e11d48] animate-pulse"></span>
                                <span x-text="emergencyLive ? 'LIVE STUDIO' : 'ON AIR'">ON AIR</span>
                            </span>
                        </div>
                        <h2 class="mt-2 font-display text-2xl font-bold text-white uppercase" x-text="onAirTitle">
                            {{ $live['emergency_live'] ? 'LIVE STUDIO AMBON' : ($live['on_air']?->program_name ?? 'Detik News') }}
                        </h2>
                        <div class="mt-1 font-mono text-sm font-bold text-amber-300" x-text="onAirTime">
                            {{ $live['on_air']?->time_range_label ?? '24 Jam WIT' }}
                        </div>
                        <p class="mt-2 text-xs leading-relaxed text-rose-50/90" x-text="onAirNotes">
                            {{ $live['on_air']?->notes ?? 'Siaran informasi aktual, dialog publik, dan inspirasi dari Maluku untuk Indonesia.' }}
                        </p>
                    </div>

                    {{-- SELANJUTNYA (COMING UP) Card --}}
                    <div class="glass-panel rounded-2xl p-4 border-amber-300/35">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-extrabold tracking-widest text-amber-300 uppercase">Selanjutnya (Coming Up)</span>
                            <span class="font-mono text-xs font-bold text-sky-200" x-text="nextUpTime">{{ $live['next_up']?->time_range_label ?? 'Segera' }}</span>
                        </div>
                        <div class="mt-1.5 font-display text-lg font-bold text-white uppercase" x-text="nextUpTitle">
                            {{ $live['next_up']?->program_name ?? 'Program Berikutnya' }}
                        </div>
                    </div>

                    {{-- Compact Today's Schedule Queue --}}
                    <div class="glass-panel flex-1 rounded-2xl p-4">
                        <div class="mb-3 flex items-center justify-between border-b border-blue-300/20 pb-2.5">
                            <h3 class="text-xs font-extrabold tracking-widest text-white uppercase">Rundown Hari Ini (WIT)</h3>
                            <a href="{{ route('schedule') }}" class="text-[11px] font-bold text-amber-300 hover:underline">Lihat 24 Jam →</a>
                        </div>
                        <div class="max-h-56 space-y-2 overflow-y-auto pr-1 scrollbar-thin">
                            <template x-for="row in schedule" :key="row.id + '-' + row.time_range">
                                <div class="flex items-center justify-between gap-2 rounded-xl px-3 py-2 text-xs"
                                    :class="row.status === 'on_air' ? 'bg-[#e11d48]/30 border border-rose-400/60' : (row.status === 'next' ? 'bg-amber-400/15 border border-amber-300/45' : 'bg-white/[0.06]')">
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-1.5">
                                            <span class="truncate font-bold"
                                                :class="row.status === 'on_air' ? 'text-white' : (row.status === 'completed' ? 'text-blue-200/50' : 'text-blue-50')"
                                                x-text="row.program_name"></span>
                                            <span x-show="row.has_video" class="shrink-0 rounded bg-emerald-500/20 px-1 py-0.5 text-[8px] font-black text-emerald-300 uppercase border border-emerald-400/30">VIDEO</span>
                                        </div>
                                        <div class="font-mono text-[10px] text-sky-200/80" x-text="row.time_range"></div>
                                    </div>
                                    <span x-show="row.status === 'on_air'" class="shrink-0 rounded bg-[#e11d48] px-1.5 py-0.5 text-[9px] font-black text-white uppercase">LIVE</span>
                                    <span x-show="row.status === 'next'" class="shrink-0 rounded bg-amber-400 px-1.5 py-0.5 text-[9px] font-black text-[#081a4b] uppercase">NEXT</span>
                                    <span x-show="row.status === 'completed'" class="shrink-0 text-[9px] font-semibold text-blue-200/50 uppercase">SELESAI</span>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 1: PROGRAM-PROGRAM UNGGULAN NUSA TV INDONESIA (Crisp Pearl Light Theme) --}}
    <section class="bg-[#f4f7fc] py-14 text-slate-900">
        <div class="mx-auto max-w-7xl px-4">
            <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <span class="text-xs font-extrabold tracking-[0.2em] text-[#e11d48] uppercase">Siaran Unggulan</span>
                    <h2 class="mt-1 font-display text-2xl font-bold text-[#0c2461] sm:text-3xl">Program-Program {{ $stationName }}</h2>
                    <p class="mt-1 text-sm text-slate-600">Berita aktual, dialog pemerintahan, talkshow tokoh, dokumenter budaya, olahraga, hingga ekonomi Maluku.</p>
                </div>
                <a href="{{ route('programs.index') }}" class="rounded-xl bg-[#0c2461] px-4 py-2.5 text-xs font-bold text-white shadow hover:bg-[#e11d48] transition">
                    Semua Program TV →
                </a>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($programs->take(6) as $program)
                    <a href="{{ route('programs.show', $program->slug) }}"
                        class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-md shadow-blue-950/5 transition hover:-translate-y-1 hover:border-[#e11d48] hover:shadow-xl">
                        <div class="relative aspect-video overflow-hidden bg-slate-900">
                            <img src="{{ $program->thumbnail_url }}" alt="{{ $program->name }}"
                                class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#081a4b]/85 via-transparent to-transparent"></div>
                            <span class="absolute left-3 top-3 rounded-md bg-[#e11d48] px-2.5 py-1 text-[10px] font-extrabold tracking-widest text-white uppercase shadow">
                                {{ $program->category }}
                            </span>
                            @if ($program->schedule_label)
                                <span class="absolute bottom-3 right-3 rounded-md bg-[#081a4b]/90 px-2.5 py-1 font-mono text-[11px] font-bold text-amber-300 border border-white/15">
                                    {{ $program->schedule_label }}
                                </span>
                            @endif
                        </div>
                        <div class="p-5">
                            <h3 class="font-display text-lg font-bold tracking-wide text-[#0c2461] group-hover:text-[#e11d48] transition">
                                {{ $program->name }}
                            </h3>
                            <p class="mt-1.5 text-sm text-slate-600">{{ $program->tagline }}</p>
                            @if ($program->host)
                                <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 text-xs text-slate-500">
                                    <span>Host: <strong class="text-slate-800">{{ $program->host->name }}</strong></span>
                                    <span class="font-bold text-[#1d4ed8] group-hover:text-[#e11d48] transition">Selengkapnya →</span>
                                </div>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- SECTION 2: DETIK NEWS — BERITA UTAMA & TERKINI MALUKU (Crisp White Editorial Theme) --}}
    <section class="border-y border-slate-200 bg-white py-14 text-slate-900"
        x-data="{ activeVideo: null, activeTitle: '', activePoster: '', activeCaption: '' }">
        <div class="mx-auto max-w-7xl px-4">
            <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <span class="text-xs font-extrabold tracking-[0.2em] text-[#e11d48] uppercase">Ruang Redaksi</span>
                    <h2 class="mt-1 font-display text-2xl font-bold text-[#0c2461] sm:text-3xl">Detik News — Berita Aktual Maluku & Nasional</h2>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    @foreach ($categories as $cat)
                        <a href="{{ route('news.category', $cat->slug) }}"
                            class="rounded-full border border-slate-200 bg-slate-50 px-3.5 py-1.5 text-xs font-bold text-[#0c2461] hover:border-[#e11d48] hover:bg-[#e11d48] hover:text-white transition">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                {{-- Featured Headline Story --}}
                @if ($headline)
                    <article class="lg:col-span-7">
                        <div class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-slate-900 shadow-xl">
                            <a href="{{ route('news.show', $headline->slug) }}" class="block">
                                <div class="relative aspect-[16/10] overflow-hidden bg-black">
                                    <img src="{{ $headline->image_url }}" alt="{{ $headline->title }}"
                                        class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                                    <div class="absolute inset-0 bg-gradient-to-t from-[#07163b] via-[#07163b]/40 to-transparent"></div>
                                    <div class="absolute bottom-0 left-0 right-0 p-6">
                                        <div class="flex items-center gap-2.5">
                                            <span class="rounded bg-[#e11d48] px-2.5 py-0.5 text-[10px] font-black tracking-widest text-white uppercase">HEADLINE</span>
                                            <span class="rounded bg-white/20 px-2.5 py-0.5 text-[10px] font-bold text-white uppercase backdrop-blur">{{ $headline->category?->name }}</span>
                                            <span class="text-xs text-blue-100">{{ $headline->published_at?->setTimezone('Asia/Jayapura')->diffForHumans() }}</span>
                                        </div>
                                        <h3 class="mt-3 font-display text-xl font-bold leading-snug text-white group-hover:text-amber-300 transition sm:text-2xl">
                                            {{ $headline->title }}
                                        </h3>
                                        <p class="mt-2 line-clamp-2 text-sm text-blue-100/90">{{ $headline->excerpt }}</p>
                                    </div>
                                </div>
                            </a>
                            @if ($headline->has_video)
                                <button type="button"
                                    @click="activeVideo = @js($headline->video_url); activeTitle = @js($headline->title); activePoster = @js($headline->image_url); activeCaption = @js($headline->video_caption ?? '')"
                                    class="absolute right-4 top-4 z-10 inline-flex items-center gap-1.5 rounded-full bg-[#e11d48] px-3.5 py-1.5 text-xs font-extrabold tracking-wider text-white uppercase shadow-lg ring-2 ring-white/40 hover:bg-rose-500 transition">
                                    <span>▶ Putar Video</span>
                                </button>
                            @endif
                        </div>
                    </article>
                @endif

                {{-- Latest News Stack --}}
                <div class="space-y-3.5 lg:col-span-5">
                    @foreach ($latestNews->take(4) as $article)
                        <div class="group relative flex gap-4 rounded-2xl border border-slate-200 bg-[#f8faff] p-3.5 shadow-sm hover:border-[#e11d48]/60 hover:bg-white hover:shadow-md transition">
                            <div class="relative h-24 w-32 shrink-0 overflow-hidden rounded-xl bg-slate-900">
                                <a href="{{ route('news.show', $article->slug) }}" class="block h-full w-full">
                                    <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                                </a>
                                @if ($article->has_video)
                                    <button type="button"
                                        @click="activeVideo = @js($article->video_url); activeTitle = @js($article->title); activePoster = @js($article->image_url); activeCaption = @js($article->video_caption ?? '')"
                                        class="absolute inset-0 flex items-center justify-center bg-black/40 text-white hover:bg-black/20 transition"
                                        title="Putar Video Berita">
                                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#e11d48] text-xs shadow-lg ring-2 ring-white/40">▶</span>
                                    </button>
                                @endif
                            </div>
                            <a href="{{ route('news.show', $article->slug) }}" class="flex flex-1 flex-col justify-between py-0.5">
                                <div>
                                    <div class="flex items-center gap-2 text-[10px] font-bold uppercase">
                                        <span class="text-[#e11d48]">{{ $article->category?->name }}</span>
                                        <span class="text-slate-300">•</span>
                                        <span class="text-slate-500">{{ $article->published_at?->setTimezone('Asia/Jayapura')->format('d M, H:i') }} WIT</span>
                                        @if ($article->has_video)
                                            <span class="rounded bg-rose-100 px-1.5 py-0.5 text-[9px] text-[#e11d48]">VIDEO</span>
                                        @endif
                                    </div>
                                    <h3 class="mt-1 line-clamp-2 text-sm font-bold leading-snug text-[#0c2461] group-hover:text-[#e11d48] transition">
                                        {{ $article->title }}
                                    </h3>
                                </div>
                                <div class="text-[11px] text-slate-500">{{ number_format($article->views) }} dibaca</div>
                            </a>
                        </div>
                    @endforeach

                    <a href="{{ route('news.index') }}" class="block rounded-xl bg-[#0c2461] py-3 text-center text-xs font-extrabold tracking-wider text-white uppercase shadow hover:bg-[#e11d48] transition">
                        Buka Semua Berita Detik News →
                    </a>
                </div>
            </div>
        </div>

        {{-- Inline Modal Video Player (Hanya muncul saat tombol Putar Video diklik) --}}
        <div x-show="activeVideo" x-cloak @keydown.escape.window="activeVideo = null"
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/85 p-4 backdrop-blur-sm">
            <div @click.outside="activeVideo = null" class="w-full max-w-4xl overflow-hidden rounded-2xl border border-blue-300/30 bg-[#0b2156] shadow-2xl">
                <div class="flex items-center justify-between border-b border-blue-300/20 px-5 py-3.5">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="shrink-0 rounded bg-[#e11d48] px-2 py-0.5 text-[10px] font-black text-white uppercase">VIDEO BERITA</span>
                        <h3 class="truncate text-sm font-bold text-white" x-text="activeTitle"></h3>
                    </div>
                    <button type="button" @click="activeVideo = null" class="rounded-lg bg-white/15 px-3 py-1 text-xs font-bold text-white hover:bg-[#e11d48] transition">
                        ✕ Tutup
                    </button>
                </div>
                <div class="aspect-video w-full bg-black">
                    <template x-if="activeVideo">
                        <video controls autoplay playsinline :poster="activePoster" class="h-full w-full object-contain">
                            <source :src="activeVideo" type="video/mp4">
                            Browser Anda tidak mendukung pemutar video HTML5.
                        </video>
                    </template>
                </div>
                <div x-show="activeCaption" class="border-t border-blue-300/20 bg-[#091c4d] px-5 py-2.5 text-xs text-blue-100" x-text="activeCaption"></div>
            </div>
        </div>
    </section>

    {{-- SECTION 3: JADWAL SIARAN 24 JAM & PROGRAM KHUSUS MINGGUAN (Royal Blue Accent Band) --}}
    <section class="bg-gradient-to-r from-[#0c2563] via-[#12358a] to-[#0c2563] py-14 text-white">
        <div class="mx-auto max-w-7xl px-4">
            <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <span class="text-xs font-extrabold tracking-[0.2em] text-amber-300 uppercase">Waktu Indonesia Timur (WIT)</span>
                    <h2 class="mt-1 font-display text-2xl font-bold text-white sm:text-3xl">Program Khusus Mingguan & Jadwal 24 Jam</h2>
                    <p class="mt-1 text-sm text-blue-100/85">Setiap hari menghadirkan tema diskusi dan dokumenter unggulan dari Ambon untuk Indonesia.</p>
                </div>
                <a href="{{ route('schedule') }}" class="rounded-xl bg-amber-400 px-5 py-2.5 text-xs font-extrabold text-[#081a4b] uppercase shadow hover:bg-amber-300 transition">
                    Lihat Jadwal Lengkap 24 Jam →
                </a>
            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-7">
                @php
                    $dayNames = [
                        'monday' => 'Senin', 'tuesday' => 'Selasa', 'wednesday' => 'Rabu',
                        'thursday' => 'Kamis', 'friday' => 'Jumat', 'saturday' => 'Sabtu', 'sunday' => 'Minggu',
                    ];
                @endphp
                @foreach ($specialPrograms as $sp)
                    @php $isToday = $sp->day_of_week === $live['day_key']; @endphp
                    <a href="{{ route('schedule', ['hari' => $sp->day_of_week]) }}"
                        class="rounded-2xl border p-4 transition {{ $isToday ? 'border-rose-300 bg-gradient-to-br from-[#e11d48] to-[#be123c] shadow-lg shadow-rose-900/40' : 'border-blue-300/25 bg-white/10 hover:bg-white/15 backdrop-blur' }}">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-extrabold tracking-wider uppercase {{ $isToday ? 'text-amber-300' : 'text-amber-300' }}">
                                {{ $dayNames[$sp->day_of_week] ?? $sp->day_of_week }}
                            </span>
                            @if ($isToday)
                                <span class="rounded bg-white px-1.5 py-0.5 text-[9px] font-black text-[#be123c]">HARI INI</span>
                            @endif
                        </div>
                        <div class="mt-2 font-display text-sm font-bold text-white">{{ $sp->program_name }}</div>
                        <div class="mt-1 font-mono text-[11px] text-blue-100">{{ $sp->time_range_label }}</div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- SECTION 4: VIDEO TAYANGAN ULANG (VOD) & DOKUMENTER (Crisp Ice-White) --}}
    <section class="bg-[#f4f7fc] py-14 text-slate-900">
        <div class="mx-auto max-w-7xl px-4">
            <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <span class="text-xs font-extrabold tracking-[0.2em] text-[#e11d48] uppercase">Video On Demand</span>
                    <h2 class="mt-1 font-display text-2xl font-bold text-[#0c2461] sm:text-3xl">Tayangan Ulang & Dokumenter Pilihan</h2>
                </div>
                <a href="{{ route('videos.index') }}" class="rounded-xl bg-[#0c2461] px-4 py-2.5 text-xs font-bold text-white shadow hover:bg-[#e11d48] transition">
                    Semua Video VOD →
                </a>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($newsWithVideo->take(3) as $newsVid)
                    <a href="{{ route('news.show', $newsVid->slug) }}"
                        class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-md shadow-blue-950/5 transition hover:-translate-y-1 hover:border-[#e11d48] hover:shadow-xl">
                        <div class="relative aspect-video overflow-hidden bg-slate-900">
                            <img src="{{ $newsVid->image_url }}" alt="{{ $newsVid->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            <div class="absolute inset-0 flex items-center justify-center bg-black/25 group-hover:bg-black/10 transition">
                                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-[#e11d48] text-white shadow-xl ring-4 ring-white/35 group-hover:scale-110 transition">
                                    ▶
                                </div>
                            </div>
                            <span class="absolute bottom-2.5 right-2.5 rounded bg-[#e11d48] px-2 py-0.5 font-mono text-[10px] font-bold text-white uppercase">
                                VIDEO BERITA
                            </span>
                            <span class="absolute left-2.5 top-2.5 rounded bg-[#081a4b]/90 px-2.5 py-0.5 text-[10px] font-bold text-amber-300 uppercase">
                                {{ $newsVid->category?->name ?? 'DETIK NEWS' }}
                            </span>
                        </div>
                        <div class="p-4">
                            <h3 class="line-clamp-2 text-sm font-bold text-[#0c2461] group-hover:text-[#e11d48] transition">{{ $newsVid->title }}</h3>
                            <div class="mt-2.5 flex items-center justify-between text-[11px] text-slate-500">
                                <span>{{ number_format($newsVid->views) }} dibaca</span>
                                <span>{{ $newsVid->published_at?->setTimezone('Asia/Jayapura')->format('d M Y') }}</span>
                            </div>
                        </div>
                    </a>
                @endforeach

                @foreach ($videos->take(max(0, 6 - $newsWithVideo->take(3)->count())) as $video)
                    <a href="{{ route('videos.show', $video->slug) }}"
                        class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-md shadow-blue-950/5 transition hover:-translate-y-1 hover:border-[#1d4ed8] hover:shadow-xl">
                        <div class="relative aspect-video overflow-hidden bg-slate-900">
                            <img src="{{ $video->thumbnail_url }}" alt="{{ $video->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            <div class="absolute inset-0 flex items-center justify-center bg-black/25 group-hover:bg-black/10 transition">
                                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-[#e11d48] text-white shadow-xl ring-4 ring-white/35 group-hover:scale-110 transition">
                                    ▶
                                </div>
                            </div>
                            <span class="absolute bottom-2.5 right-2.5 rounded bg-[#081a4b]/90 px-2 py-0.5 font-mono text-[11px] font-bold text-white">
                                {{ $video->duration_label }}
                            </span>
                            @if ($video->tvProgram)
                                <span class="absolute left-2.5 top-2.5 rounded bg-[#081a4b]/90 px-2.5 py-0.5 text-[10px] font-bold text-amber-300 uppercase">
                                    {{ $video->tvProgram->name }}
                                </span>
                            @endif
                        </div>
                        <div class="p-4">
                            <h3 class="line-clamp-2 text-sm font-bold text-[#0c2461] group-hover:text-[#e11d48] transition">{{ $video->title }}</h3>
                            <div class="mt-2.5 flex items-center justify-between text-[11px] text-slate-500">
                                <span>{{ number_format($video->views) }} ditonton</span>
                                <span>{{ $video->published_at?->setTimezone('Asia/Jayapura')->format('d M Y') }}</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- SECTION 5: PRESENTER, REPORTER & NARASUMBER (Crisp White) --}}
    <section class="border-t border-slate-200 bg-white py-14 text-slate-900">
        <div class="mx-auto max-w-7xl px-4">
            <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <span class="text-xs font-extrabold tracking-[0.2em] text-[#1d4ed8] uppercase">Wajah Layar NUSA TV</span>
                    <h2 class="mt-1 font-display text-2xl font-bold text-[#0c2461] sm:text-3xl">Presenter, Reporter & Narasumber</h2>
                </div>
                <a href="{{ route('about') }}" class="text-xs font-bold text-[#1d4ed8] hover:text-[#e11d48] hover:underline">Profil Lengkap Redaksi →</a>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
                @foreach ($presenters as $person)
                    <div class="rounded-2xl border border-slate-200 bg-[#f8faff] p-5 text-center shadow-sm hover:border-[#e11d48]/50 hover:shadow-md transition">
                        @if ($person->photo_url)
                            <img src="{{ $person->photo_url }}" alt="{{ $person->name }}"
                                class="mx-auto h-16 w-16 rounded-full object-cover shadow-md ring-2 ring-blue-100">
                        @else
                            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-gradient-to-br from-[#e11d48] to-[#0c2461] font-display text-xl font-bold text-white shadow-md ring-2 ring-blue-100">
                                {{ collect(explode(' ', $person->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('') }}
                            </div>
                        @endif
                        <h3 class="mt-3.5 text-sm font-bold text-[#0c2461]">{{ $person->name }}</h3>
                        <div class="mt-0.5 text-[11px] font-extrabold text-[#e11d48] uppercase">{{ $person->role }}</div>
                        <div class="mt-1 text-xs text-slate-500">{{ $person->department ?: $person->tvProgram?->name }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
