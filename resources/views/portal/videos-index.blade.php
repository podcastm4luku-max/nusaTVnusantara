@extends('layouts.tv')

@section('title', 'Video Tayangan Ulang (VOD) — ' . $stationName)

@section('content')
    <section class="py-10">
        <div class="mx-auto max-w-7xl px-4">
            <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <span class="text-xs font-extrabold tracking-[0.2em] text-crimson-500 uppercase">Video On Demand</span>
                    <h1 class="mt-1 font-display text-3xl font-bold text-white sm:text-4xl">Video & Tayangan Ulang</h1>
                    <p class="mt-1.5 text-sm text-slate-400">Saksikan kembali program berita, dialog publik, wawancara tokoh, olahraga, dan dokumenter NUSA TV Indonesia.</p>
                </div>
                <a href="{{ route('live') }}" class="rounded-xl bg-crimson-600 px-5 py-2.5 text-xs font-extrabold tracking-wider text-white uppercase hover:bg-crimson-500 transition">
                    ▶ Live Streaming Sekarang
                </a>
            </div>

            {{-- Filter by Program --}}
            <div class="mb-8 flex flex-wrap gap-2">
                <a href="{{ route('videos.index') }}"
                    class="rounded-full px-4 py-2 text-xs font-bold transition {{ ! $activeProgramSlug ? 'bg-crimson-600 text-white' : 'border border-white/10 bg-broadcast-900 text-slate-300 hover:bg-white/10' }}">
                    Semua Program
                </a>
                @foreach ($programs as $prog)
                    <a href="{{ route('videos.index', ['program' => $prog->slug]) }}"
                        class="rounded-full px-4 py-2 text-xs font-bold transition {{ $activeProgramSlug === $prog->slug ? 'bg-crimson-600 text-white' : 'border border-white/10 bg-broadcast-900 text-slate-300 hover:bg-white/10' }}">
                        {{ $prog->name }}
                    </a>
                @endforeach
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($videos as $video)
                    <a href="{{ route('videos.show', $video->slug) }}"
                        class="group overflow-hidden rounded-2xl border border-white/10 bg-broadcast-900/85 hover:-translate-y-1 hover:border-sky-400/50 transition">
                        <div class="relative aspect-video overflow-hidden bg-black">
                            <img src="{{ $video->thumbnail_url }}" alt="{{ $video->title }}" class="h-full w-full object-cover group-hover:scale-105 transition duration-500">
                            <div class="absolute inset-0 flex items-center justify-center bg-black/25 group-hover:bg-black/10 transition">
                                <span class="flex h-12 w-12 items-center justify-center rounded-full bg-crimson-600 text-white shadow-xl ring-4 ring-white/20">▶</span>
                            </div>
                            <span class="absolute bottom-2.5 right-2.5 rounded bg-black/80 px-2 py-0.5 font-mono text-[11px] font-bold text-white">{{ $video->duration_label }}</span>
                            @if ($video->tvProgram)
                                <span class="absolute left-2.5 top-2.5 rounded bg-broadcast-950/90 px-2.5 py-0.5 text-[10px] font-bold text-gold-400 uppercase">{{ $video->tvProgram->name }}</span>
                            @endif
                        </div>
                        <div class="p-5">
                            <h2 class="line-clamp-2 font-display text-base font-bold text-white group-hover:text-sky-300 transition">{{ $video->title }}</h2>
                            <p class="mt-2 line-clamp-2 text-xs text-slate-400">{{ $video->description }}</p>
                            <div class="mt-4 flex items-center justify-between border-t border-white/10 pt-3 text-[11px] text-slate-400">
                                <span>{{ number_format($video->views) }} ditonton</span>
                                <span>{{ $video->published_at?->setTimezone('Asia/Jayapura')->format('d M Y') }}</span>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-3 rounded-2xl border border-white/10 bg-broadcast-900 p-10 text-center text-slate-400">
                        Belum ada video untuk kategori ini.
                    </div>
                @endforelse
            </div>

            <div class="mt-8">{{ $videos->links() }}</div>
        </div>
    </section>
@endsection
