@extends('layouts.tv')

@section('title', 'Jadwal Siaran 24 Jam (WIT) — ' . $stationName)

@section('content')
    <section class="py-10">
        <div class="mx-auto max-w-7xl px-4">
            {{-- Header Banner --}}
            <div class="glass-panel rounded-3xl p-6 sm:p-8 border-crimson-500/30">
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-center">
                    <div class="lg:col-span-7">
                        <div class="inline-flex items-center gap-2 rounded-full bg-crimson-600/20 px-3 py-1 text-xs font-extrabold tracking-widest text-rose-400 uppercase border border-crimson-500/40">
                            <span class="h-2 w-2 rounded-full bg-crimson-500 animate-pulse"></span>
                            ON AIR 24 JAM • WAKTU INDONESIA TIMUR (WIT)
                        </div>
                        <h1 class="mt-3 font-display text-3xl font-bold text-white sm:text-4xl">
                            Jadwal Siaran {{ $stationName }}
                        </h1>
                        <p class="mt-2 text-sm text-slate-300">
                            Seluruh program berita, dialog publik, budaya, olahraga, dan dokumenter berjalan otomatis 24 jam penuh sesuai jadwal Waktu Indonesia Timur (WIT / Ambon).
                        </p>
                    </div>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:col-span-5">
                        <div class="rounded-2xl border border-crimson-500/50 bg-crimson-600/20 p-4">
                            <div class="text-[10px] font-black tracking-widest text-rose-300 uppercase">SEDANG TAYANG (ON AIR)</div>
                            <div class="mt-1 font-display text-lg font-bold text-white uppercase">
                                {{ $live['on_air']?->program_name ?? 'Detik News' }}
                            </div>
                            <div class="mt-0.5 font-mono text-xs text-gold-400">{{ $live['on_air']?->time_range_label }}</div>
                        </div>
                        <div class="rounded-2xl border border-gold-400/35 bg-gold-400/10 p-4">
                            <div class="text-[10px] font-black tracking-widest text-gold-400 uppercase">SELANJUTNYA (COMING UP)</div>
                            <div class="mt-1 font-display text-lg font-bold text-white uppercase">
                                {{ $live['next_up']?->program_name ?? 'Program Berikutnya' }}
                            </div>
                            <div class="mt-0.5 font-mono text-xs text-slate-300">{{ $live['next_up']?->time_range_label }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Day Selector Tabs (Kalender Mingguan) --}}
            <div class="mt-8 flex flex-wrap items-center justify-between gap-4">
                <div class="flex flex-wrap gap-2">
                    @foreach ($days as $key => $label)
                        <a href="{{ route('schedule', ['hari' => $key]) }}"
                            class="inline-flex items-center gap-1.5 rounded-xl px-4 py-2.5 text-xs font-bold transition {{ $selectedDay === $key ? 'bg-crimson-600 text-white shadow-lg shadow-crimson-600/30' : 'border border-white/10 bg-broadcast-900/80 text-slate-300 hover:bg-white/10 hover:text-white' }}">
                            <span>{{ $label }}</span>
                            @if ($key === $todayKey)
                                <span class="rounded bg-white/20 px-1.5 py-0.5 text-[9px] uppercase">Hari Ini</span>
                            @endif
                        </a>
                    @endforeach
                </div>

                <a href="{{ route('live') }}" class="rounded-xl bg-crimson-600 px-5 py-2.5 text-xs font-extrabold tracking-wider text-white uppercase hover:bg-crimson-500 transition">
                    ▶ Tonton Live Streaming
                </a>
            </div>

            {{-- Active Playout Playlist Today (Synced with Admin Playout Playlist & Video Player) --}}
            @if ($selectedDay === $todayKey && ! empty($live['active_playlist']) && $live['schedule']->isNotEmpty())
                <div class="mt-6 overflow-hidden rounded-2xl border border-emerald-400/35 bg-broadcast-900/90 shadow-xl">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 bg-emerald-950/50 px-6 py-4">
                        <div>
                            <div class="inline-flex items-center gap-2 text-[10px] font-extrabold tracking-widest text-emerald-300 uppercase">
                                <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                PLAYOUT PLAYLIST AKTIF HARI INI • SINKRON PLAYER WEBSITE
                            </div>
                            <h2 class="mt-1 font-display text-lg font-bold text-white">
                                {{ $live['active_playlist']->name }}
                            </h2>
                        </div>
                        <a href="{{ route('live') }}" class="rounded-xl bg-emerald-500 px-4 py-2 text-xs font-extrabold text-slate-950 uppercase hover:bg-emerald-400 transition">
                            ▶ Buka Player Playout
                        </a>
                    </div>

                    <div class="divide-y divide-white/10">
                        @foreach ($live['schedule'] as $row)
                            @php $slot = $row['slot']; @endphp
                            <div class="flex flex-col gap-3 px-6 py-4 sm:flex-row sm:items-center sm:justify-between {{ $row['status'] === 'on_air' ? 'bg-crimson-600/20' : ($row['status'] === 'next' ? 'bg-gold-400/10' : 'hover:bg-white/[0.03]') }}">
                                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:gap-6">
                                    <div class="w-40 shrink-0 font-mono text-sm font-bold {{ $row['status'] === 'on_air' ? 'text-gold-400' : 'text-emerald-300' }}">
                                        {{ $slot->time_range_label }}
                                    </div>
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="font-display text-base font-bold text-white">{{ $slot->program_name }}</span>
                                            @if (! empty($slot->has_video))
                                                <span class="rounded-full bg-emerald-500/20 px-2.5 py-0.5 text-[10px] font-extrabold text-emerald-300 uppercase border border-emerald-400/40">
                                                    🎬 Video Siap Putar
                                                </span>
                                            @endif
                                        </div>
                                        @if (! empty($slot->notes))
                                            <p class="mt-0.5 text-xs text-slate-400">{{ $slot->notes }}</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="shrink-0">
                                    @if ($row['status'] === 'on_air')
                                        <a href="{{ route('live') }}" class="inline-flex items-center gap-2 rounded-full bg-crimson-600 px-3.5 py-1.5 text-[11px] font-black tracking-wider text-white uppercase shadow-lg shadow-crimson-600/35">
                                            <span class="h-2 w-2 rounded-full bg-white animate-pulse"></span>
                                            ON AIR • TONTON
                                        </a>
                                    @elseif ($row['status'] === 'next')
                                        <span class="inline-flex rounded-full border border-gold-400/40 bg-gold-400/15 px-3 py-1 text-[11px] font-bold text-gold-400 uppercase">
                                            COMING UP
                                        </span>
                                    @elseif ($row['status'] === 'completed')
                                        <span class="inline-flex rounded-full bg-white/5 px-3 py-1 text-[11px] font-semibold text-slate-500 uppercase">
                                            SELESAI
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-white/5 px-3 py-1 text-[11px] font-semibold text-slate-300 uppercase">
                                            TERJADWAL
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- 24-Hour Schedule Table --}}
            <div class="mt-6 overflow-hidden rounded-2xl border border-white/10 bg-broadcast-900/80 shadow-xl">
                <div class="border-b border-white/10 bg-broadcast-950/90 px-6 py-4">
                    <h2 class="font-display text-lg font-bold text-white">
                        Susunan Acara Hari {{ $days[$selectedDay] }} (05.00 – 05.00 WIT)
                    </h2>
                    <p class="text-xs text-slate-400">Menampilkan {{ $daySchedule->count() }} blok siaran harian termasuk program khusus hari {{ $days[$selectedDay] }}.</p>
                </div>

                <div class="divide-y divide-white/10">
                    @php
                        $statusLookup = [];
                        if ($selectedDay === $todayKey) {
                            foreach (($live['broadcast_schedule'] ?? $live['schedule']) as $row) {
                                $statusLookup[$row['slot']->id] = $row['status'];
                            }
                        }
                    @endphp
                    @foreach ($daySchedule as $slot)
                        @php $slotStatus = $statusLookup[$slot->id] ?? null; @endphp
                        <div class="flex flex-col gap-3 px-6 py-4 sm:flex-row sm:items-center sm:justify-between {{ $slotStatus === 'on_air' ? 'bg-crimson-600/20' : ($slotStatus === 'next' ? 'bg-gold-400/10' : 'hover:bg-white/[0.03]') }}">
                            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:gap-6">
                                <div class="w-40 shrink-0 font-mono text-sm font-bold {{ $slotStatus === 'on_air' ? 'text-gold-400' : 'text-sky-300' }}">
                                    {{ $slot->time_range_label }}
                                </div>
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        @if ($slot->tvProgram)
                                            <a href="{{ route('programs.show', $slot->tvProgram->slug) }}" class="font-display text-base font-bold text-white hover:text-gold-400 transition">
                                                {{ $slot->program_name }}
                                            </a>
                                        @else
                                            <span class="font-display text-base font-bold text-white">{{ $slot->program_name }}</span>
                                        @endif
                                        @if ($slot->is_special)
                                            <span class="rounded-full bg-gold-400/20 px-2.5 py-0.5 text-[10px] font-extrabold text-gold-400 uppercase border border-gold-400/40">
                                                Program Khusus {{ $days[$selectedDay] }}
                                            </span>
                                        @endif
                                    </div>
                                    @if ($slot->notes)
                                        <p class="mt-0.5 text-xs text-slate-400">{{ $slot->notes }}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="shrink-0">
                                @if ($slotStatus === 'on_air')
                                    <a href="{{ route('live') }}" class="inline-flex items-center gap-2 rounded-full bg-crimson-600 px-3.5 py-1.5 text-[11px] font-black tracking-wider text-white uppercase shadow-lg shadow-crimson-600/35">
                                        <span class="h-2 w-2 rounded-full bg-white animate-pulse"></span>
                                        ON AIR • TONTON
                                    </a>
                                @elseif ($slotStatus === 'next')
                                    <span class="inline-flex rounded-full border border-gold-400/40 bg-gold-400/15 px-3 py-1 text-[11px] font-bold text-gold-400 uppercase">
                                        COMING UP
                                    </span>
                                @elseif ($slotStatus === 'completed')
                                    <span class="inline-flex rounded-full bg-white/5 px-3 py-1 text-[11px] font-semibold text-slate-500 uppercase">
                                        SELESAI
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-white/5 px-3 py-1 text-[11px] font-semibold text-slate-300 uppercase">
                                        TERJADWAL
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Pembagian Program Khusus Berdasarkan Hari --}}
            <div class="mt-12">
                <h2 class="font-display text-2xl font-bold text-white">Pembagian Program Khusus Senin – Minggu</h2>
                <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($specialPrograms as $sp)
                        <div class="glass-panel rounded-2xl p-5">
                            <div class="text-xs font-extrabold tracking-widest text-gold-400 uppercase">{{ $days[$sp->day_of_week] ?? $sp->day_of_week }}</div>
                            <div class="mt-1.5 font-display text-lg font-bold text-white">{{ $sp->program_name }}</div>
                            <div class="mt-1 font-mono text-xs text-sky-300">{{ $sp->time_range_label }}</div>
                            <p class="mt-2 text-xs text-slate-400">{{ $sp->notes }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
