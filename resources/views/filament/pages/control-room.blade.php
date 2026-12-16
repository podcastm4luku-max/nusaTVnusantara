<x-filament-panels::page>
    <div class="space-y-6" x-data="{
        timeWit: '{{ $live['now_wit']->format('H:i:s') }} WIT',
        init() {
            setInterval(() => {
                const now = new Date();
                this.timeWit = new Intl.DateTimeFormat('id-ID', {
                    timeZone: 'Asia/Jayapura',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: false
                }).format(now).replace(/\./g, ':') + ' WIT';
            }, 1000);
        }
    }">
        {{-- Top Master Control Status Bar --}}
        <div class="rounded-2xl border border-slate-700/60 bg-slate-950 p-6 text-white shadow-xl">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-800 pb-5">
                <div>
                    <div class="flex items-center gap-2.5">
                        <span class="inline-flex h-3 w-3 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span class="text-xs font-bold tracking-widest text-emerald-400 uppercase">SYSTEM ONLINE • MASTER CONTROL ROOM</span>
                    </div>
                    <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-white">
                        NUSA TV INDONESIA – AUTO PLAYOUT
                    </h2>
                    <p class="text-xs text-slate-400">
                        Media Digital Detik Ambon • VPS SRT Listener (:{{ $srtPort }}) → vMix Windows Studio → Nginx RTMP → live.detikambon.com
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-4">
                    <div class="rounded-xl border border-slate-800 bg-slate-900 px-4 py-2.5 text-right">
                        <div class="text-[10px] font-semibold tracking-wider text-slate-400 uppercase">Waktu Indonesia Timur</div>
                        <div class="font-mono text-xl font-bold text-amber-400" x-text="timeWit"></div>
                    </div>

                    <div class="rounded-xl border {{ $live['emergency_live'] ? 'border-amber-500/60 bg-amber-950/50' : ($live['playout_status'] === 'PLAY' ? 'border-emerald-500/50 bg-emerald-950/40' : 'border-rose-500/50 bg-rose-950/40') }} px-4 py-2.5 text-center min-w-[130px]">
                        <div class="text-[10px] font-semibold tracking-wider text-slate-300 uppercase">Status Siaran</div>
                        <div class="text-xl font-black tracking-wide {{ $live['emergency_live'] ? 'text-amber-300' : ($live['playout_status'] === 'PLAY' ? 'text-emerald-400' : 'text-rose-400') }}">
                            {{ $live['playout_status'] }}
                        </div>
                    </div>

                    <div class="rounded-xl border border-sky-500/40 bg-sky-950/40 px-4 py-2.5 text-center min-w-[110px]">
                        <div class="text-[10px] font-semibold tracking-wider text-slate-300 uppercase">Mode</div>
                        <div class="text-xl font-black text-sky-300">{{ $live['playout_mode'] }}</div>
                    </div>
                </div>
            </div>

            {{-- Control Deck Buttons --}}
            <div class="mt-5 flex flex-wrap items-center gap-3">
                <button wire:click="togglePlayPause" type="button"
                    class="inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-sm font-bold transition {{ $live['playout_status'] === 'PLAY' ? 'bg-rose-600 hover:bg-rose-500 text-white' : 'bg-emerald-600 hover:bg-emerald-500 text-white' }}">
                    <span>{{ $live['playout_status'] === 'PLAY' ? '⏸ Pause Playout' : '▶ Start Auto Play' }}</span>
                </button>

                <button wire:click="toggleMode" type="button"
                    class="inline-flex items-center gap-2 rounded-xl bg-sky-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-sky-500 transition">
                    <span>⚙ Ganti Mode ({{ $live['playout_mode'] === 'AUTO' ? 'ke MANUAL' : 'ke AUTO' }})</span>
                </button>

                <button wire:click="forceNextProgram" type="button"
                    class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-indigo-500 transition">
                    <span>⏭ Auto Next Program</span>
                </button>

                <button wire:click="toggleEmergencyLive" type="button"
                    class="inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-sm font-bold transition {{ $live['emergency_live'] ? 'bg-amber-500 text-slate-950 hover:bg-amber-400' : 'border border-amber-500/60 bg-amber-500/15 text-amber-300 hover:bg-amber-500/25' }}">
                    <span>🚨 {{ $live['emergency_live'] ? 'Matikan Emergency Live' : 'Emergency Live Studio' }}</span>
                </button>

                <button wire:click="insertCommercialBreak" type="button"
                    class="inline-flex items-center gap-2 rounded-xl border border-slate-700 bg-slate-800 px-4 py-2.5 text-sm font-semibold text-slate-200 hover:bg-slate-700 transition">
                    <span>📺 Sisipkan Commercial Break</span>
                </button>

                <button wire:click="toggleLoop" type="button"
                    class="inline-flex items-center gap-2 rounded-xl border {{ $playoutLoop ? 'border-emerald-500/50 bg-emerald-500/15 text-emerald-300' : 'border-slate-700 bg-slate-800 text-slate-400' }} px-4 py-2.5 text-sm font-semibold transition">
                    <span>🔁 Loop 24 Jam: {{ $playoutLoop ? 'ON' : 'OFF' }}</span>
                </button>

                <button wire:click="syncFromSchedule" type="button"
                    class="ml-auto inline-flex items-center gap-2 rounded-xl border border-slate-700 bg-slate-900 px-4 py-2.5 text-sm font-semibold text-slate-200 hover:bg-slate-800 transition">
                    <span>🔄 Sync dari Jadwal 24 Jam</span>
                </button>
            </div>
        </div>

        {{-- Main Grid: Live Monitor + Next Program + Breaking Push | Rundown Playlist --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            {{-- Left Column: Live Output Monitor & Instant Breaking News --}}
            <div class="space-y-6 lg:col-span-5">
                <div class="overflow-hidden rounded-2xl border border-slate-700/60 bg-slate-950 text-white shadow-lg">
                    <div class="flex items-center justify-between border-b border-slate-800 px-4 py-3">
                        <div class="flex items-center gap-2">
                            <span class="h-2.5 w-2.5 rounded-full bg-red-500 animate-ping"></span>
                            <span class="text-xs font-bold tracking-wider uppercase text-red-400">PROGRAM MONITOR • LIVE OUTPUT</span>
                        </div>
                        <a href="{{ $live['live_url'] }}" target="_blank" class="text-xs font-semibold text-sky-400 hover:underline">
                            live.detikambon.com ↗
                        </a>
                    </div>
                    <div class="relative aspect-video bg-black">
                        @if ($playingItem && $playingItem->has_video && ! $live['emergency_live'] && $live['playout_status'] !== 'PAUSED')
                            @if (in_array($playingItem->playable_video_type, ['youtube', 'iframe'], true))
                                <iframe
                                    src="{{ $playingItem->playable_video_url }}"
                                    class="h-full w-full border-0"
                                    allow="autoplay; fullscreen"
                                    allowfullscreen>
                                </iframe>
                            @else
                                <video
                                    controls
                                    autoplay
                                    muted
                                    playsinline
                                    loop
                                    src="{{ $playingItem->playable_video_url }}"
                                    class="h-full w-full bg-black object-contain">
                                </video>
                            @endif
                        @else
                            <iframe
                                src="{{ $live['live_url'] }}"
                                class="h-full w-full"
                                allow="autoplay; fullscreen"
                                allowfullscreen>
                            </iframe>
                        @endif
                    </div>
                    <div class="grid grid-cols-2 gap-3 border-t border-slate-800 bg-slate-900/90 p-4">
                        <div>
                            <div class="text-[10px] font-bold tracking-wider text-red-400 uppercase">Sedang Tayang (ON AIR)</div>
                            <div class="mt-0.5 text-sm font-extrabold text-white">
                                {{ $live['emergency_live'] ? 'LIVE STUDIO AMBON' : ($playingItem?->title ?? $live['on_air']?->program_name ?? 'Siaran 24 Jam') }}
                            </div>
                            <div class="text-xs text-slate-400">
                                {{ $live['on_air']?->time_range_label ?? '24 Jam Nonstop' }}
                            </div>
                        </div>
                        <div class="border-l border-slate-800 pl-3">
                            <div class="text-[10px] font-bold tracking-wider text-amber-400 uppercase">Next Program</div>
                            <div class="mt-0.5 text-sm font-extrabold text-white">
                                {{ $nextItem?->title ?? $live['next_up']?->program_name ?? 'Siaran Berikutnya' }}
                            </div>
                            <div class="text-xs text-slate-400">
                                {{ $nextItem ? substr((string) $nextItem->scheduled_start, 0, 5) . ' WIT' : ($live['next_up']?->time_range_label ?? 'Otomatis sesuai rundown') }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Instant Breaking News Push --}}
                <div class="rounded-2xl border border-rose-500/30 bg-slate-950 p-5 text-white shadow-lg">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-bold tracking-wider text-rose-400 uppercase">⚡ Breaking News Cepat (Live Ticker)</h3>
                        <span class="rounded-full bg-rose-500/20 px-2.5 py-0.5 text-[11px] font-semibold text-rose-300">Langsung Tayang</span>
                    </div>
                    <p class="mt-1 text-xs text-slate-400">Kirim teks Breaking News mendadak langsung ke running text portal NUSA TV Indonesia.</p>
                    <form wire:submit.prevent="pushBreakingNews" class="mt-3 flex gap-2">
                        <input
                            wire:model="breakingInput"
                            type="text"
                            placeholder="Contoh: BREAKING — Gubernur Maluku resmikan pelabuhan digital Ambon..."
                            class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3.5 py-2 text-sm text-white placeholder-slate-500 focus:border-rose-500 focus:outline-none"
                        />
                        <button type="submit" class="shrink-0 rounded-xl bg-rose-600 px-4 py-2 text-sm font-bold text-white hover:bg-rose-500 transition">
                            Tayangkan
                        </button>
                    </form>
                </div>

                {{-- VPS SRT & Nginx RTMP Connection Spec --}}
                <div class="rounded-2xl border border-slate-700/60 bg-slate-950 p-5 text-white shadow-lg">
                    <h3 class="text-sm font-bold tracking-wider text-sky-400 uppercase">🛰️ Koneksi VPS Auto Playout & vMix Studio</h3>
                    <dl class="mt-3 space-y-2 text-xs">
                        <div class="flex justify-between border-b border-slate-800 pb-1.5">
                            <dt class="text-slate-400">SRT Listener (VPS Ubuntu 24.04)</dt>
                            <dd class="font-mono text-emerald-400">srt://{{ $srtHost }}:{{ $srtPort }}?mode=listener&amp;latency={{ $srtLatency }}</dd>
                        </div>
                        <div class="flex justify-between border-b border-slate-800 pb-1.5">
                            <dt class="text-slate-400">Nginx RTMP Output Existing</dt>
                            <dd class="font-mono text-slate-200">{{ $rtmpEndpoint }}</dd>
                        </div>
                        <div class="flex justify-between border-b border-slate-800 pb-1.5">
                            <dt class="text-slate-400">API Rundown JSON</dt>
                            <dd class="font-mono text-sky-300">/api/playout/rundown</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-slate-400">Heartbeat VPS Terakhir</dt>
                            <dd class="font-mono text-amber-300">{{ $lastHeartbeat ? \Carbon\Carbon::parse($lastHeartbeat)->setTimezone('Asia/Jayapura')->format('d M Y H:i:s') . ' WIT' : 'Menunggu koneksi VPS' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            {{-- Right Column: Daftar Playlist Siaran Otomatis --}}
            <div class="lg:col-span-7">
                <div class="overflow-hidden rounded-2xl border border-slate-700/60 bg-slate-950 text-white shadow-lg">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-800 px-5 py-4">
                        <div>
                            <h3 class="text-base font-extrabold tracking-wide uppercase">Daftar Playlist Siaran (Rundown 24 Jam WIT)</h3>
                            <p class="text-xs text-slate-400">{{ $playlist?->name ?? 'Belum ada playlist aktif' }} • Pergantian program otomatis sesuai jam WIT</p>
                        </div>
                        <a href="{{ url('/api/playout/playlist.m3u?token=' . $apiToken) }}" target="_blank"
                            class="rounded-lg border border-slate-700 bg-slate-900 px-3 py-1.5 text-xs font-semibold text-sky-400 hover:bg-slate-800">
                            ⬇ Export M3U
                        </a>
                    </div>

                    <div class="max-h-[560px] overflow-y-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="sticky top-0 bg-slate-900 text-[11px] font-bold tracking-wider text-slate-400 uppercase">
                                <tr>
                                    <th class="px-4 py-3">Jam Tayang</th>
                                    <th class="px-4 py-3">Program / Segmen</th>
                                    <th class="px-4 py-3">Media VPS</th>
                                    <th class="px-4 py-3 text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-800/80">
                                @forelse ($items as $item)
                                    <tr class="{{ $item->status === 'playing' ? 'bg-red-950/40' : ($item->status === 'next' ? 'bg-amber-950/25' : 'hover:bg-slate-900/60') }}">
                                        <td class="whitespace-nowrap px-4 py-3 font-mono text-xs font-bold {{ $item->status === 'playing' ? 'text-red-400' : 'text-slate-300' }}">
                                            {{ substr((string) $item->scheduled_start, 0, 8) }}
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="font-bold text-white">{{ $item->title }}</div>
                                            <div class="text-[11px] text-slate-400 uppercase">{{ $item->item_type }} • {{ gmdate('H:i:s', (int) $item->duration_seconds) }}</div>
                                        </td>
                                        <td class="px-4 py-3 font-mono text-[11px] {{ $item->has_video ? 'text-emerald-400 font-semibold' : 'text-slate-400' }}">
                                            {{ $item->has_video ? '🎬 ' . \Illuminate\Support\Str::limit($item->video_label, 28) : ($item->mediaAsset?->vps_path ? basename($item->mediaAsset->vps_path) : 'auto-stream') }}
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-3 text-right">
                                            @if ($item->status === 'playing')
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-red-600 px-3 py-1 text-[11px] font-black tracking-wide text-white uppercase">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-white animate-pulse"></span>
                                                    SEDANG TAYANG
                                                </span>
                                            @elseif ($item->status === 'next')
                                                <span class="inline-flex rounded-full bg-amber-500/20 px-3 py-1 text-[11px] font-bold text-amber-300 uppercase border border-amber-500/40">
                                                    BERIKUTNYA
                                                </span>
                                            @elseif ($item->status === 'completed')
                                                <span class="inline-flex rounded-full bg-slate-800 px-3 py-1 text-[11px] font-semibold text-slate-400 uppercase">
                                                    SELESAI
                                                </span>
                                            @else
                                                <span class="inline-flex rounded-full bg-sky-500/15 px-3 py-1 text-[11px] font-semibold text-sky-300 uppercase">
                                                    MENUNGGU
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-8 text-center text-slate-400">
                                            Belum ada item rundown. Klik tombol <strong>Sync dari Jadwal 24 Jam</strong> di atas.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-filament-panels::page>
