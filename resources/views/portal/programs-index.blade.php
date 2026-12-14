@extends('layouts.tv')

@section('title', 'Program TV — ' . $stationName)

@section('content')
    <section class="py-10">
        <div class="mx-auto max-w-7xl px-4">
            <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <span class="text-xs font-extrabold tracking-[0.2em] text-crimson-500 uppercase">Katalog Siaran</span>
                    <h1 class="mt-1 font-display text-3xl font-bold text-white sm:text-4xl">Program Acara {{ $stationName }}</h1>
                    <p class="mt-2 max-w-2xl text-sm text-slate-400">
                        Deretan program unggulan berita, dialog publik, wawancara tokoh, dokumenter budaya, olahraga, dan ekonomi daerah dari studio Ambon untuk Indonesia.
                    </p>
                </div>
                <a href="{{ route('schedule') }}" class="rounded-xl bg-gold-400 px-5 py-2.5 text-xs font-extrabold text-broadcast-950 uppercase hover:bg-amber-300 transition">
                    Lihat Jadwal 24 Jam WIT →
                </a>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($programs as $program)
                    <a href="{{ route('programs.show', $program->slug) }}"
                        class="group flex flex-col overflow-hidden rounded-2xl border border-white/10 bg-broadcast-900/85 shadow-xl transition hover:-translate-y-1 hover:border-crimson-500/50">
                        <div class="relative aspect-video overflow-hidden bg-black">
                            <img src="{{ $program->thumbnail_url }}" alt="{{ $program->name }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-broadcast-950 via-transparent to-transparent"></div>
                            <span class="absolute left-3 top-3 rounded-md bg-crimson-600 px-2.5 py-1 text-[10px] font-black tracking-widest text-white uppercase">
                                {{ $program->category }}
                            </span>
                            @if ($program->schedule_label)
                                <span class="absolute bottom-3 right-3 rounded-md bg-black/80 px-2.5 py-1 font-mono text-[11px] font-bold text-gold-400">
                                    {{ $program->schedule_label }}
                                </span>
                            @endif
                        </div>
                        <div class="flex flex-1 flex-col p-6">
                            <h2 class="font-display text-xl font-bold text-white group-hover:text-crimson-400 transition">{{ $program->name }}</h2>
                            <p class="mt-1 text-xs font-semibold text-gold-400">{{ $program->tagline }}</p>
                            <p class="mt-3 flex-1 text-sm leading-relaxed text-slate-300">{{ $program->description }}</p>
                            <div class="mt-5 flex items-center justify-between border-t border-white/10 pt-4 text-xs text-slate-400">
                                <span>{{ $program->host ? 'Presenter: ' . $program->host->name : 'Tim Redaksi NUSA TV' }}</span>
                                <span class="font-bold text-sky-400">Buka Program →</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endsection
