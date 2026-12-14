@extends('layouts.tv')

@section('title', ($activeCategory ? $activeCategory->name . ' — ' : 'Detik News — ') . $stationName)

@section('content')
    <section class="py-10">
        <div class="mx-auto max-w-7xl px-4">
            <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <span class="text-xs font-extrabold tracking-[0.2em] text-crimson-500 uppercase">Portal Berita Televisi</span>
                    <h1 class="mt-1 font-display text-3xl font-bold text-white sm:text-4xl">
                        {{ $activeCategory ? $activeCategory->name : 'Detik News — Berita Maluku & Nasional' }}
                    </h1>
                    <p class="mt-1.5 text-sm text-slate-400">
                        {{ $activeCategory?->description ?? 'Berita aktual, mendalam, dan terverifikasi dari redaksi NUSA TV Indonesia – Media Digital Detik Ambon.' }}
                    </p>
                </div>

                <form action="{{ route('news.index') }}" method="GET" class="flex w-full max-w-sm gap-2">
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari berita Maluku, Ambon..."
                        class="w-full rounded-xl border border-white/15 bg-broadcast-900 px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:border-crimson-500 focus:outline-none">
                    <button type="submit" class="rounded-xl bg-crimson-600 px-4 py-2.5 text-xs font-bold text-white hover:bg-crimson-500 transition">
                        Cari
                    </button>
                </form>
            </div>

            {{-- Category Filter Pills --}}
            <div class="mb-8 flex flex-wrap gap-2">
                <a href="{{ route('news.index') }}"
                    class="rounded-full px-4 py-2 text-xs font-bold transition {{ ! $activeCategory ? 'bg-crimson-600 text-white' : 'border border-white/10 bg-broadcast-900 text-slate-300 hover:bg-white/10' }}">
                    Semua Berita
                </a>
                @foreach ($categories as $cat)
                    <a href="{{ route('news.category', $cat->slug) }}"
                        class="rounded-full px-4 py-2 text-xs font-bold transition {{ $activeCategory?->id === $cat->id ? 'bg-crimson-600 text-white' : 'border border-white/10 bg-broadcast-900 text-slate-300 hover:bg-white/10' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>

            <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
                {{-- Articles Grid --}}
                <div class="lg:col-span-8">
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        @forelse ($articles as $article)
                            <a href="{{ route('news.show', $article->slug) }}"
                                class="group flex flex-col overflow-hidden rounded-2xl border border-white/10 bg-broadcast-900/85 hover:border-crimson-500/50 transition">
                                <div class="relative aspect-video overflow-hidden bg-black">
                                    <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="h-full w-full object-cover group-hover:scale-105 transition duration-500">
                                    <span class="absolute left-3 top-3 rounded bg-crimson-600 px-2.5 py-0.5 text-[10px] font-black text-white uppercase">
                                        {{ $article->category?->name }}
                                    </span>
                                </div>
                                <div class="flex flex-1 flex-col p-5">
                                    <div class="text-[11px] text-slate-400">
                                        {{ $article->published_at?->setTimezone('Asia/Jayapura')->translatedFormat('d M Y • H:i') }} WIT
                                    </div>
                                    <h2 class="mt-2 line-clamp-2 font-display text-base font-bold text-white group-hover:text-gold-400 transition">
                                        {{ $article->title }}
                                    </h2>
                                    <p class="mt-2 line-clamp-3 flex-1 text-xs leading-relaxed text-slate-400">{{ $article->excerpt }}</p>
                                    <div class="mt-4 flex items-center justify-between border-t border-white/10 pt-3 text-[11px] text-slate-400">
                                        <span>{{ $article->author?->name ?? 'Redaksi NUSA TV' }}</span>
                                        <span>{{ number_format($article->views) }} dibaca</span>
                                    </div>
                                </div>
                            </a>
                        @empty
                            <div class="col-span-2 rounded-2xl border border-white/10 bg-broadcast-900 p-10 text-center text-slate-400">
                                Belum ada berita yang cocok dengan pencarian Anda.
                            </div>
                        @endforelse
                    </div>

                    <div class="mt-8">
                        {{ $articles->links() }}
                    </div>
                </div>

                {{-- Sidebar: Popular & Live Widget --}}
                <aside class="space-y-6 lg:col-span-4">
                    <div class="glass-panel rounded-2xl p-5 border-crimson-500/35">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-black tracking-widest text-rose-400 uppercase">LIVE ON AIR</span>
                            <span class="h-2 w-2 rounded-full bg-crimson-500 animate-ping"></span>
                        </div>
                        <h3 class="mt-2 font-display text-lg font-bold text-white">{{ $live['on_air']?->program_name ?? 'Siaran Langsung NUSA TV' }}</h3>
                        <p class="mt-1 font-mono text-xs text-gold-400">{{ $live['on_air']?->time_range_label }}</p>
                        <a href="{{ route('live') }}" class="mt-4 block rounded-xl bg-crimson-600 py-2.5 text-center text-xs font-extrabold tracking-wider text-white uppercase hover:bg-crimson-500 transition">
                            ▶ Tonton Live Streaming
                        </a>
                    </div>

                    <div class="glass-panel rounded-2xl p-5">
                        <h3 class="border-b border-white/10 pb-3 font-display text-base font-bold text-white uppercase">Berita Terpopuler</h3>
                        <div class="mt-4 space-y-4">
                            @foreach ($popularNews as $index => $pop)
                                <a href="{{ route('news.show', $pop->slug) }}" class="group flex gap-3">
                                    <span class="font-display text-2xl font-bold text-crimson-500/70">0{{ $index + 1 }}</span>
                                    <div>
                                        <h4 class="line-clamp-2 text-xs font-bold text-slate-200 group-hover:text-gold-400 transition">{{ $pop->title }}</h4>
                                        <div class="mt-1 text-[10px] text-slate-400">{{ number_format($pop->views) }} dibaca</div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
