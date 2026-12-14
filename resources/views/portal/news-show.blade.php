@extends('layouts.tv')

@section('title', $article->title . ' — ' . $stationName)

@section('content')
    <article class="py-10">
        <div class="mx-auto max-w-5xl px-4">
            <div class="mb-4 flex flex-wrap items-center gap-2 text-xs text-slate-400">
                <a href="{{ route('home') }}" class="hover:text-white">Beranda</a>
                <span>/</span>
                <a href="{{ route('news.index') }}" class="hover:text-white">Detik News</a>
                @if ($article->category)
                    <span>/</span>
                    <a href="{{ route('news.category', $article->category->slug) }}" class="font-bold text-crimson-400 hover:underline">{{ $article->category->name }}</a>
                @endif
            </div>

            <h1 class="font-display text-2xl font-bold leading-tight text-white sm:text-4xl">
                {{ $article->title }}
            </h1>

            <div class="mt-4 flex flex-wrap items-center gap-4 border-y border-white/10 py-3 text-xs text-slate-400">
                <span>Oleh <strong class="text-white">{{ $article->author?->name ?? 'Tim Redaksi NUSA TV' }}</strong></span>
                <span>•</span>
                <span>{{ $article->published_at?->setTimezone('Asia/Jayapura')->translatedFormat('l, d F Y • H:i') }} WIT</span>
                <span>•</span>
                <span>{{ number_format($article->views) }} kali dibaca</span>
            </div>

            <x-share-bar :title="$article->title" :youtube-url="$liveStreamUrl" />

            <figure class="mt-6 overflow-hidden rounded-2xl border border-white/10 bg-black">
                @if ($article->has_video)
                    <video controls preload="metadata" poster="{{ $article->image_url }}" class="aspect-video w-full bg-black object-contain">
                        <source src="{{ $article->video_url }}" type="video/mp4">
                        Browser Anda tidak mendukung pemutar video HTML5.
                    </video>
                    @if ($article->video_caption || $article->image_caption)
                        <figcaption class="bg-broadcast-900 px-4 py-2.5 text-xs text-slate-400">
                            {{ $article->video_caption ?: $article->image_caption }}
                        </figcaption>
                    @endif
                @else
                    <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="aspect-video w-full object-cover">
                    @if ($article->image_caption)
                        <figcaption class="bg-broadcast-900 px-4 py-2.5 text-xs text-slate-400">
                            {{ $article->image_caption }}
                        </figcaption>
                    @endif
                @endif
            </figure>

            <div class="prose prose-invert prose-lg mt-8 max-w-none space-y-5 text-base leading-relaxed text-slate-200">
                {!! $article->content !!}
            </div>

            {{-- Related Stories --}}
            @if ($related->isNotEmpty())
                <div class="mt-14 border-t border-white/10 pt-10">
                    <h2 class="font-display text-2xl font-bold text-white">Berita Terkait</h2>
                    <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ($related as $item)
                            <a href="{{ route('news.show', $item->slug) }}" class="group overflow-hidden rounded-2xl border border-white/10 bg-broadcast-900/80 hover:border-crimson-500/50 transition">
                                <div class="aspect-video overflow-hidden bg-black">
                                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="h-full w-full object-cover group-hover:scale-105 transition duration-300">
                                </div>
                                <div class="p-4">
                                    <div class="text-[10px] font-bold text-crimson-400 uppercase">{{ $item->category?->name }}</div>
                                    <h3 class="mt-1 line-clamp-2 text-xs font-bold text-white group-hover:text-gold-400">{{ $item->title }}</h3>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </article>
@endsection
