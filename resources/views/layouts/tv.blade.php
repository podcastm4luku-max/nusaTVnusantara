<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $stationName . ' — ' . $stationSubtitle)</title>
    <meta name="description" content="@yield('meta_description', $stationName . ' (' . $stationSubtitle . ') — ' . $stationTagline . '. Siaran langsung 24 jam WIT, berita aktual Maluku, dialog publik, talkshow, dan dokumenter.')">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/nusa-tv-logo.svg') }}">
    <link rel="shortcut icon" href="{{ asset('images/nusa-tv-logo.svg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/hls.js@1.5.17/dist/hls.min.js" defer></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#0b2156] text-slate-100 antialiased selection:bg-[#e11d48] selection:text-white broadcast-grid-bg">

    {{-- Top Broadcast Utility Bar --}}
    <div class="border-b border-blue-400/20 bg-[#07163b]">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-2 px-4 py-2 text-xs">
            <div class="flex items-center gap-3" x-data="witClock()" x-init="init()">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-500/20 px-2.5 py-0.5 font-bold tracking-wider text-rose-300 border border-rose-400/40">
                    <span class="relative flex h-2 w-2">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-rose-400 opacity-85"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-rose-500"></span>
                    </span>
                    ON AIR 24 JAM
                </span>
                <span class="hidden text-blue-200/80 sm:inline" x-text="date">{{ $live['now_wit']->translatedFormat('l, d F Y') }}</span>
                <span class="font-mono font-bold text-amber-300" x-text="time">{{ $live['now_wit']->format('H:i:s') }} WIT</span>
            </div>

            <div class="flex items-center gap-4 text-blue-100">
                <a href="{{ route('schedule') }}" class="font-semibold text-blue-200 hover:text-amber-300 transition">
                    Jadwal 24 Jam
                </a>
                <a href="{{ url('/admin') }}" class="rounded-md border border-blue-300/25 bg-blue-900/60 px-2 py-0.5 text-[9px] font-semibold text-white hover:border-rose-400 hover:bg-rose-600 transition" style="font-size: 9px;">
                    Admin
                </a>
            </div>
        </div>
    </div>

    {{-- Main Broadcast Navigation Header (Royal Broadcast Blue -> Vivid Red Accent) --}}
    <header x-data="{ mobileOpen: false }" class="sticky top-0 z-50 border-b-2 border-[#e11d48] bg-gradient-to-r from-[#0c2666] via-[#123485] to-[#0d2666] backdrop-blur-xl shadow-2xl shadow-blue-950/50">
        <div class="mx-auto max-w-7xl px-4">
            {{-- Primary Brand & Live CTA Row --}}
            <div class="flex h-14 items-center justify-between gap-4">
                <a href="{{ route('home') }}" class="group flex items-center gap-2.5">
                    {{-- Custom SVG Broadcast Emblem: NUSA TV Indonesia --}}
                    <div class="relative flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-[#e11d48] via-[#dc2626] to-[#1d4ed8] p-0.5 shadow-md shadow-rose-600/35 ring-1 ring-white/30">
                        <svg viewBox="0 0 40 40" class="h-full w-full" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="2" y="2" width="36" height="36" rx="9" fill="#091d4d" fill-opacity="0.35"/>
                            <path d="M10 28V12L21 24.5V12" stroke="#FFFFFF" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M25.5 14C28.5 15.8 30.2 18 30.2 20.5C30.2 23 28.5 25.2 25.5 27" stroke="#FACC15" stroke-width="2.6" stroke-linecap="round"/>
                            <circle cx="25.5" cy="20.5" r="2.2" fill="#FB7185"/>
                        </svg>
                    </div>
                    <div class="leading-tight">
                        <div class="flex items-center gap-1.5">
                            <span class="font-display text-sm font-bold tracking-tight text-white sm:text-base">
                                NUSA <span class="text-amber-300">TV</span> <span class="font-semibold text-blue-50">INDONESIA</span>
                            </span>
                        </div>
                        <p class="text-[8.5px] font-semibold tracking-[0.16em] text-blue-200 uppercase">
                            {{ $stationSubtitle }}
                        </p>
                    </div>
                </a>

                {{-- Current ON AIR Pill (Desktop) --}}
                <div class="hidden items-center gap-3 rounded-xl border border-blue-300/25 bg-[#091d4f]/80 px-3.5 py-2 lg:flex shadow-inner">
                    <span class="rounded bg-[#e11d48] px-2 py-0.5 text-[10px] font-black tracking-wider text-white uppercase">
                        {{ $live['emergency_live'] ? 'LIVE STUDIO' : 'ON AIR' }}
                    </span>
                    <div class="leading-tight">
                        <div class="text-xs font-bold text-white">
                            {{ $live['emergency_live'] ? 'SIARAN LANGSUNG STUDIO AMBON' : ($live['on_air']?->program_name ?? 'Siaran 24 Jam NUSA TV') }}
                        </div>
                        <div class="text-[10px] text-amber-300 font-mono">
                            {{ $live['on_air']?->time_range_label ?? 'Waktu Indonesia Timur (WIT)' }}
                        </div>
                    </div>
                </div>

                {{-- Right Actions --}}
                <div class="flex items-center gap-2.5">
                    <a href="{{ route('live') }}"
                        class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-[#e11d48] to-[#dc2626] px-4 py-2.5 text-xs font-extrabold tracking-wider text-white uppercase shadow-lg shadow-rose-600/40 hover:from-rose-500 hover:to-red-500 transition">
                        <span class="relative flex h-2 w-2">
                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full {{ ! empty($encoderOnline) ? 'bg-emerald-300' : 'bg-white' }} opacity-90"></span>
                            <span class="relative inline-flex h-2 w-2 rounded-full {{ ! empty($encoderOnline) ? 'bg-emerald-400' : 'bg-white' }}"></span>
                        </span>
                        <span>{{ ! empty($encoderOnline) ? 'LIVE ON AIR' : 'LIVE STREAMING' }}</span>
                    </a>

                    <button @click="mobileOpen = !mobileOpen" type="button"
                        class="inline-flex items-center justify-center rounded-xl border border-blue-300/30 bg-white/10 p-2.5 text-white hover:bg-white/20 lg:hidden"
                        aria-label="Menu navigasi">
                        <svg x-show="!mobileOpen" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                        <svg x-show="mobileOpen" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Secondary Full Broadcast Channel Menu Bar (Desktop) --}}
            <nav class="hidden border-t border-blue-300/20 py-2 lg:flex lg:items-center lg:justify-between lg:gap-2">
                @php
                    $navItems = [
                        ['label' => 'Beranda', 'route' => route('home'), 'active' => request()->routeIs('home')],
                        ['label' => 'Live Streaming', 'route' => route('live'), 'active' => request()->routeIs('live')],
                        ['label' => 'Detik News', 'route' => route('news.index'), 'active' => request()->routeIs('news.*')],
                        ['label' => 'Dialog Maluku', 'route' => route('programs.show', 'dialog-maluku'), 'active' => request()->is('program/dialog-maluku')],
                        ['label' => 'Bincang Ambon', 'route' => route('programs.show', 'bincang-ambon'), 'active' => request()->is('program/bincang-ambon')],
                        ['label' => 'Cerita Maluku', 'route' => route('programs.show', 'cerita-maluku'), 'active' => request()->is('program/cerita-maluku')],
                        ['label' => 'Sport Maluku', 'route' => route('programs.show', 'sport-maluku'), 'active' => request()->is('program/sport-maluku')],
                        ['label' => 'Hiburan', 'route' => route('programs.show', 'hiburan'), 'active' => request()->is('program/hiburan')],
                        ['label' => 'Ruang Produksi', 'route' => route('production.room'), 'active' => request()->routeIs('production.room') || request()->is('program/ruang-produksi')],
                        ['label' => 'Program TV', 'route' => route('programs.index'), 'active' => request()->routeIs('programs.index') || request()->routeIs('schedule')],
                        ['label' => 'Video', 'route' => route('videos.index'), 'active' => request()->routeIs('videos.*')],
                        ['label' => 'Tentang Kami', 'route' => route('about'), 'active' => request()->routeIs('about')],
                        ['label' => 'Kontak Redaksi', 'route' => route('contact'), 'active' => request()->routeIs('contact')],
                    ];
                @endphp
                <ul class="flex flex-wrap items-center gap-0.5">
                    @foreach ($navItems as $item)
                        <li>
                            <a href="{{ $item['route'] }}"
                                class="inline-flex items-center whitespace-nowrap rounded-lg px-2 py-1.5 text-[11px] font-bold tracking-normal transition {{ $item['active'] ? 'bg-[#e11d48] text-white shadow-md shadow-rose-600/35' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                                {{ $item['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>

                <a href="{{ route('schedule') }}" class="inline-flex shrink-0 items-center gap-1.5 whitespace-nowrap rounded-lg bg-amber-400 px-2.5 py-1.5 text-[11px] font-extrabold text-[#081a4b] shadow-sm hover:bg-amber-300 transition">
                    <span>Jadwal Siaran WIT</span>
                </a>
            </nav>
        </div>

        {{-- Mobile Navigation Drawer --}}
        <div x-show="mobileOpen" x-cloak class="border-t border-blue-300/20 bg-[#091c4d] px-4 py-4 lg:hidden">
            <div class="grid grid-cols-2 gap-2">
                @foreach ($navItems as $item)
                    <a href="{{ $item['route'] }}"
                        class="rounded-xl px-3 py-2.5 text-xs font-bold {{ $item['active'] ? 'bg-[#e11d48] text-white' : 'bg-white/10 text-blue-100 hover:bg-white/15' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
                <a href="{{ route('schedule') }}" class="rounded-xl bg-amber-400 px-3 py-2.5 text-xs font-extrabold text-[#081a4b]">
                    Jadwal Siaran 24 Jam
                </a>
            </div>
        </div>
    </header>

    {{-- Live Breaking News Running Text Ticker --}}
    @if ($breakingNews->isNotEmpty())
        <div class="border-b border-blue-300/20 bg-gradient-to-r from-[#091c4d] via-[#133282] to-[#091c4d]">
            <div class="mx-auto flex max-w-7xl items-center overflow-hidden px-4">
                <div class="relative z-10 flex shrink-0 items-center gap-2 bg-[#e11d48] px-3.5 py-2 text-[11px] font-black tracking-widest text-white uppercase shadow-lg">
                    <span class="h-2 w-2 rounded-full bg-white animate-pulse"></span>
                    <span>BREAKING</span>
                </div>
                <div class="ticker-wrap relative flex-1 overflow-hidden py-2 pl-4">
                    <div class="ticker-track flex w-max items-center gap-10 animate-marquee">
                        @foreach ($breakingNews->concat($breakingNews) as $ticker)
                            <a href="{{ $ticker->link_url ? url($ticker->link_url) : route('news.index') }}"
                                class="inline-flex items-center gap-2.5 text-xs font-medium text-white hover:text-amber-300 transition whitespace-nowrap">
                                <span class="rounded bg-amber-400/20 px-1.5 py-0.5 text-[10px] font-bold tracking-wider text-amber-300 uppercase border border-amber-300/30">{{ $ticker->label }}</span>
                                <span>{{ $ticker->content }}</span>
                                <span class="text-rose-400">•</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Main Page Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Broadcast Television Network Footer (Dikelola dari Admin -> Footer Website) --}}
    @php
        $fBrandTitle = $footerSetting?->brand_title ?? 'NUSA TV INDONESIA';
        $fBrandSubtitle = $footerSetting?->brand_subtitle ?? $stationSubtitle;
        $fDescription = $footerSetting?->description ?? 'Portal televisi digital profesional dari Maluku untuk Indonesia. Menggabungkan siaran langsung 24 jam WIT, berita aktual Detik News, dialog publik, talkshow inspiratif, dan dokumenter budaya kepulauan Maluku.';
        $rawSourceLabel = $footerSetting ? $footerSetting->source_label : $liveSourceLabel;
        $fSourceLabel = ($rawSourceLabel && preg_match('/youtube\.com|youtu\.be|facebook\.com|fb\.watch|^https?:\/\//i', (string) $rawSourceLabel))
            ? 'Siaran Digital 24 Jam — ' . $stationName
            : $rawSourceLabel;
        $fProgramTitle = $footerSetting?->program_section_title ?? 'Program Unggulan';
        $fShowPrograms = $footerSetting ? $footerSetting->show_programs : true;
        $fNavTitle = $footerSetting?->nav_section_title ?? 'Navigasi';
        $fNavLinks = ($footerSetting && is_array($footerSetting->nav_links))
            ? $footerSetting->nav_links
            : \App\Models\FooterSetting::defaultNavLinks();
        $fStudioTitle = $footerSetting?->studio_section_title ?? 'Studio & Redaksi Ambon';
        $fStudioAddress = $footerSetting?->studio_address ?: $studioAddress;
        $fEmail = $footerSetting?->redaksi_email ?: $redaksiEmail;
        $fPhone = $footerSetting?->redaksi_phone ?: $redaksiPhone;
        $fWhatsapp = $footerSetting?->redaksi_whatsapp ?: $redaksiWhatsapp;
        $fCopyright = $footerSetting?->copyright_text ?: ('© ' . date('Y') . ' ' . $stationName . ' — ' . $stationSubtitle . '. Seluruh hak cipta dilindungi.');
        $fTagline = $footerSetting?->tagline ?: $stationTagline;
    @endphp
    <footer class="border-t-2 border-[#e11d48] bg-gradient-to-r from-[#07163b] via-[#0c2461] to-[#6e1222]">
        <div class="mx-auto max-w-7xl px-4 py-14">
            <div class="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-12">
                <div class="lg:col-span-4">
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-[#e11d48] to-[#1d4ed8] ring-1 ring-white/25">
                            <svg viewBox="0 0 40 40" class="h-9 w-9" fill="none">
                                <path d="M10 28V12L21 24.5V12" stroke="#FFFFFF" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M25.5 14C28.5 15.8 30.2 18 30.2 20.5C30.2 23 28.5 25.2 25.5 27" stroke="#FACC15" stroke-width="2.6" stroke-linecap="round"/>
                                <circle cx="25.5" cy="20.5" r="2.2" fill="#FB7185"/>
                            </svg>
                        </div>
                        <div>
                            <div class="font-display text-lg font-bold text-white">{{ $fBrandTitle }}</div>
                            @if ($fBrandSubtitle)
                                <div class="text-[11px] font-semibold tracking-widest text-blue-200 uppercase">{{ $fBrandSubtitle }}</div>
                            @endif
                        </div>
                    </div>
                    @if ($fDescription)
                        <p class="mt-4 text-sm leading-relaxed text-blue-100/80">
                            {{ $fDescription }}
                        </p>
                    @endif
                    @if ($fSourceLabel)
                        <div class="mt-4 inline-flex items-center gap-2 rounded-lg border border-emerald-400/35 bg-emerald-500/15 px-3 py-1.5 text-xs text-emerald-200">
                            <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                            <span>Sumber Siaran: <strong>{{ $fSourceLabel }}</strong></span>
                        </div>
                    @endif
                </div>

                @if ($fShowPrograms)
                    <div class="lg:col-span-3">
                        <h4 class="text-xs font-extrabold tracking-widest text-amber-300 uppercase">{{ $fProgramTitle }}</h4>
                        <ul class="mt-4 space-y-2.5 text-sm text-blue-100/80">
                            @foreach ($footerPrograms as $fp)
                                <li>
                                    <a href="{{ route('programs.show', $fp->slug) }}" class="hover:text-white transition">
                                        {{ $fp->name }}@if ($fp->schedule_label) ({{ $fp->schedule_label }})@endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="{{ $fShowPrograms ? 'lg:col-span-2' : 'lg:col-span-4' }}">
                    <h4 class="text-xs font-extrabold tracking-widest text-amber-300 uppercase">{{ $fNavTitle }}</h4>
                    <ul class="mt-4 space-y-2.5 text-sm text-blue-100/80">
                        @foreach ($fNavLinks as $link)
                            @if (! empty($link['label']))
                                <li>
                                    <a href="{{ str_starts_with((string) ($link['url'] ?? '/'), 'http') ? $link['url'] : url($link['url'] ?? '/') }}"
                                        class="{{ ! empty($link['is_highlight']) ? 'text-amber-300 font-bold hover:text-white transition' : 'hover:text-white transition' }}">
                                        {{ $link['label'] }}
                                    </a>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </div>

                <div class="{{ $fShowPrograms ? 'lg:col-span-3' : 'lg:col-span-4' }}">
                    <h4 class="text-xs font-extrabold tracking-widest text-amber-300 uppercase">{{ $fStudioTitle }}</h4>
                    <ul class="mt-4 space-y-3 text-sm text-blue-100/80">
                        @if ($fStudioAddress)
                            <li>{{ $fStudioAddress }}</li>
                        @endif
                        @if ($fEmail)
                            <li>Email: <a href="mailto:{{ $fEmail }}" class="text-white hover:text-amber-300">{{ $fEmail }}</a></li>
                        @endif
                        @if ($fPhone)
                            <li>Redaksi: <span class="text-white">{{ $fPhone }}</span></li>
                        @endif
                        @if ($fWhatsapp)
                            <li>WhatsApp Siaran: <span class="text-emerald-300 font-semibold">{{ $fWhatsapp }}</span></li>
                        @endif
                    </ul>
                </div>
            </div>

            <div class="mt-12 flex flex-wrap items-center justify-between gap-4 border-t border-white/15 pt-6 text-xs text-blue-200/75">
                <p>{{ $fCopyright }}</p>
                @if ($fTagline)
                    <p class="font-mono tracking-wider text-amber-300">{{ $fTagline }}</p>
                @endif
            </div>
        </div>
    </footer>

    <style>[x-cloak] { display: none !important; }</style>
</body>
</html>
