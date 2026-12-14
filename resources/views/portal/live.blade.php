@extends('layouts.tv')

@section('title', 'Live Streaming 24 Jam — ' . $stationName . ' (' . $liveSourceLabel . ')')

@section('content')
    <section class="py-8 lg:py-10">
        <div class="mx-auto max-w-7xl px-4">
            <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full bg-crimson-600/20 px-3 py-1 text-xs font-extrabold tracking-widest text-rose-400 uppercase border border-crimson-500/40">
                        <span class="h-2 w-2 rounded-full bg-crimson-500 animate-ping"></span>
                        LIVE STREAMING DETIK AMBON • TERHUBUNG
                    </div>
                    <h1 class="mt-2 font-display text-2xl font-bold text-white sm:text-4xl">
                        Siaran Langsung {{ $stationName }}
                    </h1>
                    <p class="mt-1 text-sm text-slate-400">
                        {{ $stationSubtitle }} • Sumber siaran terhubung langsung ke <strong class="font-mono text-emerald-300">{{ $liveStreamUrl }}</strong>
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <a href="{{ $liveStreamUrl }}" target="_blank" rel="noopener noreferrer"
                        class="rounded-xl border border-emerald-400/40 bg-emerald-500/15 px-4 py-2.5 text-xs font-bold text-emerald-300 hover:bg-emerald-500/25 transition">
                        Buka Server Live Asli ↗
                    </a>
                    <a href="{{ route('schedule') }}"
                        class="rounded-xl border border-white/15 bg-white/5 px-4 py-2.5 text-xs font-bold text-white hover:bg-white/10 transition">
                        Jadwal 24 Jam WIT
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                {{-- Theater Live Video Player (Connected to Live Detik Ambon Channel 1 HLS + Watch Viewer) --}}
                <div class="lg:col-span-8"
                    x-data="nusaLivePlayer({
                        hlsUrl: @js($liveHlsUrl),
                        watchUrl: @js($liveStreamUrl),
                        streamKey: @js($liveStreamKey),
                        hasNewsVideo: {{ ! empty($latestNewsVideo) ? 'true' : 'false' }}
                    })"
                    x-init="init()">
                    <div class="overflow-hidden rounded-2xl border border-crimson-500/40 bg-black shadow-2xl on-air-glow">
                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-white/10 bg-broadcast-900 px-4 py-3 text-xs">
                            <div class="flex items-center gap-2.5">
                                <span class="rounded bg-crimson-600 px-2 py-0.5 text-[10px] font-black text-white uppercase"
                                    x-text="streamOnline ? 'LIVE ON AIR' : 'CHANNEL 1'">ON AIR</span>
                                <span class="font-bold text-white">
                                    {{ $live['emergency_live'] ? 'SIARAN LANGSUNG STUDIO AMBON' : ($live['on_air']?->program_name ?? 'Siaran 24 Jam NUSA TV') }}
                                </span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <span class="font-mono text-gold-400">{{ $live['on_air']?->time_range_label ?? '24 Jam WIT' }}</span>
                                <button @click="playerMode = (playerMode === 'watch_embed' ? (streamOnline ? 'hls' : 'poster') : 'watch_embed')" type="button"
                                    class="rounded-md border border-blue-300/30 bg-white/10 px-2.5 py-1 text-[11px] font-semibold text-white hover:bg-white/20">
                                    <span x-text="playerMode === 'watch_embed' ? 'Mode HLS/Studio' : 'Player Live'"></span>
                                </button>
                            </div>
                        </div>

                        <div class="relative aspect-video w-full bg-black">
                            <template x-if="playerMode === 'hls'">
                                <video x-ref="hlsVideo" controls autoplay muted playsinline poster="{{ asset('images/tv/studio-hero.jpg') }}" class="h-full w-full bg-black object-contain"></video>
                            </template>

                            <template x-if="playerMode === 'watch_embed'">
                                <iframe
                                    src="{{ $liveStreamUrl }}"
                                    width="100%"
                                    height="100%"
                                    class="h-full w-full border-0"
                                    allow="autoplay; fullscreen; picture-in-picture"
                                    allowfullscreen>
                                </iframe>
                            </template>

                            @if (! empty($latestNewsVideo))
                                <template x-if="playerMode === 'news_video'">
                                    <video controls playsinline poster="{{ $latestNewsVideo->image_url }}" class="h-full w-full bg-black object-contain">
                                        <source src="{{ $latestNewsVideo->video_url }}" type="video/mp4">
                                        Browser Anda tidak mendukung pemutar video HTML5.
                                    </video>
                                </template>
                            @endif

                            <template x-if="playerMode === 'poster'">
                                <div class="relative h-full w-full">
                                    <img src="{{ asset('images/tv/studio-hero.jpg') }}" alt="Studio {{ $stationName }}" class="h-full w-full object-cover opacity-90">
                                    <div class="absolute inset-0 bg-gradient-to-t from-[#091c4d] via-[#0b225c]/30 to-transparent"></div>
                                    <div class="absolute inset-0 flex flex-col items-center justify-center p-6 text-center">
                                        <span class="rounded-full bg-[#e11d48] px-3.5 py-1 text-xs font-black tracking-widest uppercase shadow-lg">LIVE ON AIR 24 JAM</span>
                                        <h2 class="mt-3 font-display text-2xl font-bold text-white sm:text-3xl">{{ $live['on_air']?->program_name ?? 'Siaran Langsung NUSA TV Indonesia' }}</h2>
                                        <p class="mt-1.5 max-w-lg text-sm text-blue-100">{{ $live['on_air']?->notes ?? 'Berita terkini, dialog publik, dan informasi dari Maluku untuk Indonesia.' }}</p>
                                        <div class="mt-2 inline-flex items-center gap-2 rounded-full bg-black/45 px-3 py-1 font-mono text-[11px] text-sky-200 border border-white/15">
                                            <span class="h-2 w-2 rounded-full" :class="streamOnline ? 'bg-emerald-400 animate-ping' : 'bg-amber-400'"></span>
                                            <span x-text="streamOnline ? 'Channel 1 Online (' + streamKey + ')' : 'Terhubung ke Channel 1 (' + streamKey + ') • Auto-cek 12 dtk'"></span>
                                        </div>
                                        <button @click="openLiveWatch()" type="button"
                                            class="mt-5 inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-[#e11d48] to-[#dc2626] px-7 py-3 text-sm font-extrabold tracking-wider text-white uppercase shadow-xl shadow-rose-600/40 hover:scale-105 transition">
                                            ▶ TONTON LIVE STREAMING
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <div class="border-t border-white/10 bg-broadcast-900/90 p-5">
                            <div class="flex flex-wrap items-start justify-between gap-4">
                                <div>
                                    <div class="text-xs font-bold text-rose-400 uppercase">Program Sedang Tayang</div>
                                    <h2 class="mt-1 font-display text-xl font-bold text-white">
                                        {{ $live['emergency_live'] ? 'EMERGENCY LIVE STUDIO — SIARAN KHUSUS' : ($live['on_air']?->program_name ?? 'NUSA TV Indonesia 24 Jam') }}
                                    </h2>
                                    <p class="mt-1 text-sm text-slate-300">
                                        {{ $live['on_air']?->notes ?? 'Siaran televisi digital 24 jam penuh Waktu Indonesia Timur (WIT) melalui sistem Auto Playout profesional.' }}
                                    </p>
                                </div>
                                <div class="rounded-xl border border-white/10 bg-black/40 px-4 py-2.5 text-right text-xs">
                                    <div class="text-slate-400">Status Auto Playout</div>
                                    <div class="mt-0.5 font-mono font-bold text-emerald-400">{{ $live['playout_status'] }} • {{ $live['playout_mode'] }}</div>
                                </div>
                            </div>

                            <div class="mt-4 rounded-xl border border-sky-400/20 bg-sky-500/10 p-3.5 text-xs text-sky-200">
                                <strong>Catatan Pemutar:</strong> Apabila browser memblokir pemutar embed (iframe) atau suara autoplay, klik tombol <strong>Play/Unmute</strong> pada pemutar di atas atau buka langsung di
                                <a href="{{ $liveStreamUrl }}" target="_blank" rel="noopener noreferrer" class="font-bold underline hover:text-white">{{ $liveStreamUrl }}</a>.
                            </div>

                            <x-share-bar :title="'LIVE: ' . $stationName . ' — ' . ($live['on_air']?->program_name ?? 'Siaran Langsung')" :youtube-url="$liveStreamUrl" />
                        </div>
                    </div>
                </div>

                {{-- Sidebar: Auto Playout Rundown Status --}}
                <div class="space-y-5 lg:col-span-4">
                    <div class="glass-panel rounded-2xl p-5">
                        <div class="flex items-center justify-between border-b border-white/10 pb-3">
                            <div>
                                <div class="text-[10px] font-bold tracking-widest text-emerald-400 uppercase">Auto Playout Rundown</div>
                                <h3 class="font-display text-base font-bold text-white">Daftar Tayang Hari Ini (WIT)</h3>
                            </div>
                            <span class="rounded-full bg-emerald-500/20 px-2.5 py-0.5 text-[10px] font-bold text-emerald-300">24 JAM</span>
                        </div>

                        <div class="mt-3 max-h-[430px] space-y-2 overflow-y-auto pr-1 scrollbar-thin">
                            @foreach ($live['schedule'] as $row)
                                @php $slot = $row['slot']; @endphp
                                <div class="rounded-xl p-3 {{ $row['status'] === 'on_air' ? 'bg-crimson-600/25 border border-crimson-500/60' : ($row['status'] === 'next' ? 'bg-gold-400/10 border border-gold-400/35' : 'bg-white/[0.03] border border-white/5') }}">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-mono text-[11px] font-bold {{ $row['status'] === 'on_air' ? 'text-gold-400' : 'text-slate-400' }}">
                                            {{ $slot->time_range_label }}
                                        </span>
                                        @if ($row['status'] === 'on_air')
                                            <span class="rounded bg-crimson-600 px-2 py-0.5 text-[9px] font-black text-white uppercase">SEDANG TAYANG</span>
                                        @elseif ($row['status'] === 'next')
                                            <span class="rounded bg-gold-400/20 px-2 py-0.5 text-[9px] font-bold text-gold-400 uppercase">BERIKUTNYA</span>
                                        @elseif ($row['status'] === 'completed')
                                            <span class="text-[9px] font-semibold text-slate-500 uppercase">SELESAI</span>
                                        @else
                                            <span class="text-[9px] font-semibold text-slate-500 uppercase">MENUNGGU</span>
                                        @endif
                                    </div>
                                    <div class="mt-1 text-sm font-bold text-white">{{ $slot->program_name }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- Recent VOD Replays below Live Stream --}}
            <div class="mt-12">
                <div class="mb-5 flex items-center justify-between">
                    <h2 class="font-display text-xl font-bold text-white">Tayangan Ulang Terbaru</h2>
                    <a href="{{ route('videos.index') }}" class="text-xs font-bold text-sky-400 hover:underline">Lihat Semua Video →</a>
                </div>
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($featuredVideos as $video)
                        <a href="{{ route('videos.show', $video->slug) }}" class="group overflow-hidden rounded-2xl border border-white/10 bg-broadcast-900/80 hover:border-crimson-500/50 transition">
                            <div class="relative aspect-video overflow-hidden bg-black">
                                <img src="{{ $video->thumbnail_url }}" alt="{{ $video->title }}" class="h-full w-full object-cover group-hover:scale-105 transition duration-300">
                                <span class="absolute bottom-2 right-2 rounded bg-black/80 px-2 py-0.5 font-mono text-[10px] font-bold text-white">{{ $video->duration_label }}</span>
                            </div>
                            <div class="p-3.5">
                                <div class="text-[10px] font-bold text-gold-400 uppercase">{{ $video->tvProgram?->name }}</div>
                                <h3 class="mt-1 line-clamp-2 text-xs font-bold text-white group-hover:text-sky-300">{{ $video->title }}</h3>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
