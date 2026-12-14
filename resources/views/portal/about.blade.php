@extends('layouts.tv')

@section('title', 'Tentang Kami — ' . $stationName . ' (' . $stationSubtitle . ')')

@section('content')
    <section class="py-10">
        <div class="mx-auto max-w-7xl px-4">
            {{-- Hero Profile --}}
            <div class="relative overflow-hidden rounded-3xl border border-white/15 bg-broadcast-900 shadow-2xl">
                <div class="grid grid-cols-1 lg:grid-cols-12">
                    <div class="p-8 sm:p-12 lg:col-span-7">
                        <span class="inline-flex items-center gap-2 rounded-full border border-crimson-500/40 bg-crimson-600/15 px-3 py-1 text-xs font-extrabold tracking-widest text-rose-300 uppercase">
                            {{ $stationTagline }}
                        </span>
                        <h1 class="mt-4 font-display text-3xl font-bold text-white sm:text-4xl">
                            {{ $stationName }}
                        </h1>
                        <p class="mt-1 text-lg font-semibold text-gold-400">{{ $stationSubtitle }}</p>
                        <p class="mt-5 text-sm leading-relaxed text-slate-300">
                            <strong>{{ $stationName }}</strong> adalah portal televisi digital profesional dari ekosistem media Detik Ambon yang mengusung standar siaran televisi nasional namun berakar kuat pada identitas, budaya, dan suara masyarakat Maluku.
                        </p>
                        <p class="mt-3 text-sm leading-relaxed text-slate-300">
                            Mengudara <strong>24 jam nonstop (Waktu Indonesia Timur / WIT)</strong> melalui sistem Auto Playout otomatis terintegrasi langsung dengan server siaran <strong class="font-mono text-emerald-300">{{ $liveSourceLabel }}</strong>, kami menghadirkan berita aktual, dialog publik, wawancara tokoh, olahraga, ekonomi UMKM, serta dokumenter kekayaan negeri-negeri Maluku untuk Indonesia.
                        </p>

                        <div class="mt-8 grid grid-cols-3 gap-4 border-t border-white/10 pt-6">
                            <div>
                                <div class="font-display text-2xl font-bold text-white">24 Jam</div>
                                <div class="text-xs text-slate-400">Siaran Auto Playout WIT</div>
                            </div>
                            <div>
                                <div class="font-display text-2xl font-bold text-crimson-400">{{ $programsCount }}+</div>
                                <div class="text-xs text-slate-400">Program Acara Unggulan</div>
                            </div>
                            <div>
                                <div class="font-display text-2xl font-bold text-gold-400">11</div>
                                <div class="text-xs text-slate-400">Kab/Kota Liputan Maluku</div>
                            </div>
                        </div>
                    </div>

                    <div class="relative min-h-[300px] lg:col-span-5">
                        <img src="{{ asset('images/tv/studio-hero.jpg') }}" alt="Studio {{ $stationName }}" class="h-full w-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-broadcast-950 via-transparent to-transparent"></div>
                    </div>
                </div>
            </div>

            {{-- Arsitektur Penyiaran Digital --}}
            <div class="mt-12">
                <h2 class="font-display text-2xl font-bold text-white">Arsitektur Sistem Penyiaran 24 Jam</h2>
                <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-4">
                    <div class="glass-panel rounded-2xl p-5">
                        <div class="font-mono text-xs font-bold text-crimson-400">01 • CONTROL ROOM</div>
                        <h3 class="mt-1 font-display text-base font-bold text-white">Dashboard tv.detikambon.com</h3>
                        <p class="mt-2 text-xs text-slate-400">Upload berita, video VOD, jadwal 24 jam WIT, playlist rundown, dan kontrol Breaking News dalam satu panel.</p>
                    </div>
                    <div class="glass-panel rounded-2xl p-5">
                        <div class="font-mono text-xs font-bold text-gold-400">02 • AUTO PLAYOUT ENGINE</div>
                        <h3 class="mt-1 font-display text-base font-bold text-white">VPS Ubuntu 24.04 + FFmpeg SRT</h3>
                        <p class="mt-2 text-xs text-slate-400">Menjalankan jadwal acara secara otomatis 24 jam dengan SRT Listener terenkripsi menuju studio vMix Windows.</p>
                    </div>
                    <div class="glass-panel rounded-2xl p-5">
                        <div class="font-mono text-xs font-bold text-sky-400">03 • STUDIO & STREAM SERVER</div>
                        <h3 class="mt-1 font-display text-base font-bold text-white">vMix Windows & Nginx RTMP</h3>
                        <p class="mt-2 text-xs text-slate-400">Menggabungkan siaran Auto Playout dan Emergency Live Studio secara mulus ke jalur distribusi Nginx RTMP.</p>
                    </div>
                    <div class="glass-panel rounded-2xl p-5">
                        <div class="font-mono text-xs font-bold text-emerald-400">04 • LIVE AUDIENCE</div>
                        <h3 class="mt-1 font-display text-base font-bold text-white">live.detikambon.com</h3>
                        <p class="mt-2 text-xs text-slate-400">Diterima langsung oleh pemirsa di Maluku, seluruh Indonesia, dan diaspora dunia melalui portal NUSA TV Indonesia.</p>
                    </div>
                </div>
            </div>

            {{-- Tim Presenter, Reporter & Narasumber --}}
            <div class="mt-14">
                <h2 class="font-display text-2xl font-bold text-white">Tim Redaksi, Presenter & Narasumber Tetap</h2>
                <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($team as $member)
                        <div class="glass-panel rounded-2xl p-6">
                            <div class="flex items-center gap-4">
                                @if ($member->photo_url)
                                    <img src="{{ $member->photo_url }}" alt="{{ $member->name }}"
                                        class="h-14 w-14 shrink-0 rounded-full object-cover ring-2 ring-white/25">
                                @else
                                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-crimson-600 to-broadcast-700 font-display text-lg font-bold text-white ring-2 ring-white/15">
                                        {{ collect(explode(' ', $member->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('') }}
                                    </div>
                                @endif
                                <div>
                                    <h3 class="font-display text-base font-bold text-white">{{ $member->name }}</h3>
                                    <div class="text-xs font-bold text-crimson-400 uppercase">{{ $member->role }}</div>
                                    <div class="text-xs text-slate-400">{{ $member->department ?: $member->tvProgram?->name }}</div>
                                </div>
                            </div>
                            <p class="mt-4 text-xs leading-relaxed text-slate-300">{{ $member->bio }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
