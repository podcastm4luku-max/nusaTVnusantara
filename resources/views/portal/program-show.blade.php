@extends('layouts.tv')

@section('title', $program->name . ' — ' . $stationName)

@section('content')
    <section class="py-10">
        <div class="mx-auto max-w-7xl px-4">
            {{-- Program Hero Banner --}}
            <div class="relative overflow-hidden rounded-3xl border border-white/15 bg-broadcast-900 shadow-2xl">
                <div class="grid grid-cols-1 lg:grid-cols-12">
                    <div class="relative aspect-video lg:aspect-auto lg:col-span-6">
                        <img src="{{ $program->thumbnail_url }}" alt="{{ $program->name }}" class="h-full w-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-broadcast-950/30 to-broadcast-900"></div>
                    </div>
                    <div class="flex flex-col justify-center p-6 sm:p-10 lg:col-span-6">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-md bg-crimson-600 px-3 py-1 text-xs font-black tracking-widest text-white uppercase">{{ $program->category }}</span>
                            @if ($program->schedule_label)
                                <span class="rounded-md bg-gold-400/15 px-3 py-1 font-mono text-xs font-bold text-gold-400 border border-gold-400/30">{{ $program->schedule_label }}</span>
                            @endif
                        </div>
                        <h1 class="mt-4 font-display text-3xl font-bold text-white sm:text-4xl">{{ $program->name }}</h1>
                        <p class="mt-2 text-base font-semibold text-sky-300">{{ $program->tagline }}</p>
                        <p class="mt-4 text-sm leading-relaxed text-slate-300">{{ $program->description }}</p>

                        @if ($program->host)
                            <div class="mt-6 flex items-center gap-3 rounded-xl border border-white/10 bg-white/5 p-3.5">
                                @if ($program->host->photo_url)
                                    <img src="{{ $program->host->photo_url }}" alt="{{ $program->host->name }}"
                                        class="h-11 w-11 shrink-0 rounded-full object-cover ring-2 ring-white/25">
                                @else
                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-crimson-600 font-display text-sm font-bold text-white">
                                        {{ collect(explode(' ', $program->host->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('') }}
                                    </div>
                                @endif
                                <div>
                                    <div class="text-xs font-bold text-white">{{ $program->host->name }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $program->host->role }} • {{ $program->host->department ?: $program->name }}</div>
                                </div>
                            </div>
                        @endif

                        @php
                            $extraPanelists = $program->teamMembers
                                ->where('is_active', true)
                                ->reject(fn ($m) => $program->host && $m->id === $program->host->id);
                        @endphp
                        @if ($extraPanelists->isNotEmpty())
                            <div class="mt-3 space-y-2">
                                @foreach ($extraPanelists as $panelist)
                                    <div class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/5 p-3">
                                        @if ($panelist->photo_url)
                                            <img src="{{ $panelist->photo_url }}" alt="{{ $panelist->name }}"
                                                class="h-10 w-10 shrink-0 rounded-full object-cover ring-2 ring-white/20">
                                        @else
                                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-broadcast-700 font-display text-xs font-bold text-white">
                                                {{ collect(explode(' ', $panelist->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('') }}
                                            </div>
                                        @endif
                                        <div>
                                            <div class="text-xs font-bold text-white">{{ $panelist->name }}</div>
                                            <div class="text-[11px] text-slate-400">{{ $panelist->role }} • {{ $panelist->department ?: $program->name }}</div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <div class="mt-6 flex flex-wrap gap-3">
                            <a href="{{ route('live') }}" class="rounded-xl bg-crimson-600 px-5 py-2.5 text-xs font-extrabold tracking-wider text-white uppercase hover:bg-crimson-500 transition">
                                ▶ Tonton Live Streaming
                            </a>
                            <a href="{{ route('schedule') }}" class="rounded-xl border border-white/15 bg-white/5 px-5 py-2.5 text-xs font-bold text-white hover:bg-white/10 transition">
                                Jadwal 24 Jam WIT
                            </a>
                        </div>

                        <x-share-bar :title="$program->name . ' — ' . $program->tagline" :youtube-url="$liveStreamUrl" />
                    </div>
                </div>
            </div>

            {{-- Related VOD Episodes --}}
            @if ($videos->isNotEmpty())
                <div class="mt-12">
                    <h2 class="font-display text-2xl font-bold text-white">Video Tayangan {{ $program->name }}</h2>
                    <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($videos as $video)
                            <a href="{{ route('videos.show', $video->slug) }}" class="group overflow-hidden rounded-2xl border border-white/10 bg-broadcast-900/80 hover:border-sky-400/50 transition">
                                <div class="relative aspect-video bg-black">
                                    <img src="{{ $video->thumbnail_url }}" alt="{{ $video->title }}" class="h-full w-full object-cover group-hover:scale-105 transition duration-300">
                                    <span class="absolute bottom-2.5 right-2.5 rounded bg-black/80 px-2 py-0.5 font-mono text-[11px] font-bold text-white">{{ $video->duration_label }}</span>
                                </div>
                                <div class="p-4">
                                    <h3 class="line-clamp-2 text-sm font-bold text-white group-hover:text-sky-300">{{ $video->title }}</h3>
                                    <p class="mt-1.5 line-clamp-2 text-xs text-slate-400">{{ $video->description }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Related News Articles --}}
            @if ($articles->isNotEmpty())
                <div class="mt-12">
                    <h2 class="font-display text-2xl font-bold text-white">Liputan & Berita {{ $program->name }}</h2>
                    <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
                        @foreach ($articles as $article)
                            <a href="{{ route('news.show', $article->slug) }}" class="group overflow-hidden rounded-2xl border border-white/10 bg-broadcast-900/80 hover:border-crimson-500/50 transition">
                                <div class="aspect-video overflow-hidden bg-black">
                                    <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="h-full w-full object-cover group-hover:scale-105 transition duration-300">
                                </div>
                                <div class="p-5">
                                    <div class="text-[11px] font-bold text-crimson-400 uppercase">{{ $article->category?->name }}</div>
                                    <h3 class="mt-1.5 line-clamp-2 text-base font-bold text-white group-hover:text-gold-400 transition">{{ $article->title }}</h3>
                                    <p class="mt-2 line-clamp-2 text-xs text-slate-400">{{ $article->excerpt }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
