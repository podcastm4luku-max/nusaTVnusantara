@extends('layouts.tv')

@section('title', $video->title . ' — ' . $stationName)

@section('content')
    <section class="py-10">
        <div class="mx-auto max-w-7xl px-4">
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
                <div class="lg:col-span-8">
                    <div class="overflow-hidden rounded-2xl border border-white/15 bg-black shadow-2xl">
                        <div class="aspect-video w-full bg-black">
                            @if ($video->video_file)
                                <video controls class="h-full w-full" poster="{{ $video->thumbnail_url }}">
                                    <source src="{{ asset('storage/' . $video->video_file) }}" type="video/mp4">
                                </video>
                            @elseif ($video->embed_url)
                                <iframe src="{{ $video->embed_url }}" class="h-full w-full border-0" allow="autoplay; fullscreen" allowfullscreen></iframe>
                            @else
                                <img src="{{ $video->thumbnail_url }}" alt="{{ $video->title }}" class="h-full w-full object-cover">
                            @endif
                        </div>
                    </div>

                    <div class="mt-6">
                        <div class="flex flex-wrap items-center gap-2.5 text-xs">
                            @if ($video->tvProgram)
                                <a href="{{ route('programs.show', $video->tvProgram->slug) }}" class="rounded bg-crimson-600 px-2.5 py-1 font-extrabold text-white uppercase">{{ $video->tvProgram->name }}</a>
                            @endif
                            <span class="font-mono text-gold-400">Durasi {{ $video->duration_label }}</span>
                            <span class="text-slate-500">•</span>
                            <span class="text-slate-400">{{ number_format($video->views) }} kali ditonton</span>
                            <span class="text-slate-500">•</span>
                            <span class="text-slate-400">{{ $video->published_at?->setTimezone('Asia/Jayapura')->translatedFormat('d F Y') }}</span>
                        </div>

                        <h1 class="mt-3 font-display text-2xl font-bold text-white sm:text-3xl">{{ $video->title }}</h1>
                        <p class="mt-3 text-sm leading-relaxed text-slate-300">{{ $video->description }}</p>

                        <x-share-bar :title="$video->title" :youtube-url="$liveStreamUrl" />
                    </div>
                </div>

                <aside class="space-y-4 lg:col-span-4">
                    <h2 class="font-display text-lg font-bold text-white">Video Lainnya</h2>
                    @foreach ($relatedVideos as $rel)
                        <a href="{{ route('videos.show', $rel->slug) }}" class="group flex gap-3 rounded-2xl border border-white/10 bg-broadcast-900/80 p-3 hover:border-sky-400/50 transition">
                            <div class="relative h-20 w-32 shrink-0 overflow-hidden rounded-xl bg-black">
                                <img src="{{ $rel->thumbnail_url }}" alt="{{ $rel->title }}" class="h-full w-full object-cover">
                                <span class="absolute bottom-1 right-1 rounded bg-black/80 px-1.5 py-0.5 font-mono text-[10px] text-white">{{ $rel->duration_label }}</span>
                            </div>
                            <div class="min-w-0">
                                <div class="text-[10px] font-bold text-gold-400 uppercase">{{ $rel->tvProgram?->name }}</div>
                                <h3 class="mt-1 line-clamp-2 text-xs font-bold text-white group-hover:text-sky-300">{{ $rel->title }}</h3>
                            </div>
                        </a>
                    @endforeach
                </aside>
            </div>
        </div>
    </section>
@endsection
