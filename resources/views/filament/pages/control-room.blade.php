<x-filament-panels::page>
    <style>
        .mcr-root {
            display: flex;
            flex-direction: column;
            gap: 24px;
            color: #f8fafc;
            font-family: inherit;
        }
        .mcr-card {
            background: #0b1224;
            border: 1px solid #26354f;
            border-radius: 16px;
            color: #f8fafc;
            box-shadow: 0 12px 28px rgba(2, 6, 23, 0.25);
            overflow: hidden;
        }
        .mcr-card-pad {
            padding: 22px 24px;
        }
        .mcr-card-breaking {
            border-color: rgba(244, 63, 94, 0.45);
        }
        .mcr-top-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding-bottom: 18px;
            border-bottom: 1px solid #1e293b;
        }
        .mcr-eyebrow {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #34d399;
        }
        .mcr-dot {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 9999px;
            background: #34d399;
            box-shadow: 0 0 10px #34d399;
        }
        .mcr-dot-red {
            background: #ef4444;
            box-shadow: 0 0 10px #ef4444;
        }
        .mcr-title {
            margin: 4px 0 2px;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: #ffffff;
            line-height: 1.2;
        }
        .mcr-subtitle {
            margin: 0;
            font-size: 12px;
            color: #94a3b8;
        }
        .mcr-metrics {
            display: flex;
            flex-wrap: wrap;
            align-items: stretch;
            gap: 12px;
        }
        .mcr-metric-box {
            background: #111c34;
            border: 1px solid #26354f;
            border-radius: 12px;
            padding: 10px 16px;
            min-width: 120px;
            text-align: center;
        }
        .mcr-metric-box-right {
            text-align: right;
            min-width: 170px;
        }
        .mcr-metric-play {
            background: rgba(6, 78, 59, 0.45);
            border-color: rgba(16, 185, 129, 0.55);
        }
        .mcr-metric-paused {
            background: rgba(136, 19, 55, 0.45);
            border-color: rgba(244, 63, 94, 0.55);
        }
        .mcr-metric-emergency {
            background: rgba(120, 53, 15, 0.55);
            border-color: rgba(245, 158, 11, 0.65);
        }
        .mcr-metric-mode {
            background: rgba(12, 74, 110, 0.45);
            border-color: rgba(56, 189, 248, 0.5);
        }
        .mcr-metric-label {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #cbd5e1;
        }
        .mcr-metric-value {
            margin-top: 2px;
            font-size: 20px;
            font-weight: 900;
            letter-spacing: 0.02em;
            color: #ffffff;
        }
        .mcr-mono {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        }
        .mcr-controls {
            margin-top: 18px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }
        .mcr-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 700;
            border: 1px solid transparent;
            cursor: pointer;
            transition: opacity 0.15s ease, transform 0.12s ease;
            color: #ffffff;
            text-decoration: none;
            line-height: 1.25;
        }
        .mcr-btn:hover {
            opacity: 0.92;
        }
        .mcr-btn-rose { background: #e11d48; color: #ffffff; }
        .mcr-btn-emerald { background: #059669; color: #ffffff; }
        .mcr-btn-sky { background: #0284c7; color: #ffffff; }
        .mcr-btn-indigo { background: #4f46e5; color: #ffffff; }
        .mcr-btn-amber-solid { background: #f59e0b; color: #0f172a; }
        .mcr-btn-amber-outline { background: rgba(245, 158, 11, 0.16); border-color: rgba(245, 158, 11, 0.65); color: #fcd34d; }
        .mcr-btn-slate { background: #1e293b; border-color: #475569; color: #f1f5f9; }
        .mcr-btn-loop-on { background: rgba(16, 185, 129, 0.18); border-color: rgba(16, 185, 129, 0.55); color: #6ee7b7; }
        .mcr-btn-sync { margin-left: auto; background: #172554; border-color: #3b82f6; color: #e0f2fe; }

        .mcr-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 24px;
            align-items: start;
        }
        @media (min-width: 1024px) {
            .mcr-grid {
                grid-template-columns: 5fr 7fr;
            }
        }
        .mcr-col-stack {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .mcr-card-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 14px 18px;
            background: #111c34;
            border-bottom: 1px solid #1e293b;
        }
        .mcr-head-title {
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #ffffff;
            margin: 0;
        }
        .mcr-monitor-stage {
            position: relative;
            width: 100%;
            aspect-ratio: 16 / 9;
            background: #020617;
            overflow: hidden;
        }
        .mcr-monitor-stage iframe,
        .mcr-monitor-stage video {
            width: 100%;
            height: 100%;
            border: 0;
            display: block;
            object-fit: contain;
            background: #000000;
        }
        .mcr-monitor-standby {
            position: relative;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 20px;
            background: radial-gradient(circle at top, #172554 0%, #060d20 75%);
        }
        .mcr-monitor-footer {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            padding: 16px 18px;
            background: #111c34;
            border-top: 1px solid #1e293b;
        }
        .mcr-monitor-next {
            border-left: 1px solid #26354f;
            padding-left: 14px;
        }
        .mcr-input-row {
            margin-top: 12px;
            display: flex;
            gap: 10px;
        }
        .mcr-input {
            width: 100%;
            background: #0f172a;
            border: 1px solid #334155;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 13px;
            color: #ffffff;
            outline: none;
        }
        .mcr-input::placeholder {
            color: #94a3b8;
        }
        .mcr-input:focus {
            border-color: #f43f5e;
        }
        .mcr-dl {
            margin: 14px 0 0;
            display: flex;
            flex-direction: column;
            gap: 10px;
            font-size: 12px;
        }
        .mcr-dl-row {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 8px;
            padding-bottom: 8px;
            border-bottom: 1px solid #1e293b;
        }
        .mcr-dl-row:last-child {
            padding-bottom: 0;
            border-bottom: 0;
        }
        .mcr-dl dt {
            color: #94a3b8;
            font-weight: 600;
        }
        .mcr-dl dd {
            margin: 0;
            font-weight: 700;
            word-break: break-all;
        }
        .mcr-table-wrap {
            max-height: 600px;
            overflow-y: auto;
        }
        .mcr-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 13px;
        }
        .mcr-table thead th {
            position: sticky;
            top: 0;
            z-index: 2;
            background: #111c34;
            color: #cbd5e1;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            padding: 12px 16px;
            border-bottom: 1px solid #26354f;
        }
        .mcr-table tbody td {
            padding: 12px 16px;
            border-bottom: 1px solid #1e293b;
            vertical-align: middle;
        }
        .mcr-row-playing {
            background: rgba(153, 27, 27, 0.32);
        }
        .mcr-row-next {
            background: rgba(146, 64, 14, 0.22);
        }
        .mcr-row-default:hover {
            background: rgba(30, 41, 59, 0.55);
        }
        .mcr-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            white-space: nowrap;
        }
        .mcr-badge-playing { background: #dc2626; color: #ffffff; }
        .mcr-badge-next { background: rgba(245, 158, 11, 0.22); border: 1px solid rgba(245, 158, 11, 0.55); color: #fcd34d; }
        .mcr-badge-completed { background: #1e293b; color: #94a3b8; }
        .mcr-badge-waiting { background: rgba(14, 165, 233, 0.18); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc; }
        .mcr-link-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 8px;
            background: #1e293b;
            border: 1px solid #334155;
            color: #38bdf8;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
        }
        .mcr-link-pill:hover {
            background: #334155;
            color: #ffffff;
        }
    </style>

    <div class="mcr-root" x-data="{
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
        <div class="mcr-card mcr-card-pad">
            <div class="mcr-top-row">
                <div>
                    <div class="mcr-eyebrow">
                        <span class="mcr-dot"></span>
                        <span>SYSTEM ONLINE • MASTER CONTROL ROOM</span>
                    </div>
                    <h2 class="mcr-title">
                        NUSA TV INDONESIA – AUTO PLAYOUT
                    </h2>
                    <p class="mcr-subtitle">
                        Media Digital Detik Ambon • VPS SRT Listener (:{{ $srtPort }}) → vMix Windows Studio → Nginx RTMP → live.detikambon.com
                    </p>
                </div>

                <div class="mcr-metrics">
                    <div class="mcr-metric-box mcr-metric-box-right">
                        <div class="mcr-metric-label">Waktu Indonesia Timur</div>
                        <div class="mcr-metric-value mcr-mono" style="color: #fbbf24;" x-text="timeWit"></div>
                    </div>

                    <div class="mcr-metric-box {{ $live['emergency_live'] ? 'mcr-metric-emergency' : ($live['playout_status'] === 'PLAY' ? 'mcr-metric-play' : 'mcr-metric-paused') }}">
                        <div class="mcr-metric-label">Status Siaran</div>
                        <div class="mcr-metric-value" style="color: {{ $live['emergency_live'] ? '#fcd34d' : ($live['playout_status'] === 'PLAY' ? '#34d399' : '#fb7185') }};">
                            {{ $live['playout_status'] }}
                        </div>
                    </div>

                    <div class="mcr-metric-box mcr-metric-mode">
                        <div class="mcr-metric-label">Mode</div>
                        <div class="mcr-metric-value" style="color: #7dd3fc;">{{ $live['playout_mode'] }}</div>
                    </div>
                </div>
            </div>

            {{-- Control Deck Buttons --}}
            <div class="mcr-controls">
                <button wire:click="togglePlayPause" type="button"
                    class="mcr-btn {{ $live['playout_status'] === 'PLAY' ? 'mcr-btn-rose' : 'mcr-btn-emerald' }}">
                    <span>{{ $live['playout_status'] === 'PLAY' ? '⏸ Pause Playout' : '▶ Start Auto Play' }}</span>
                </button>

                <button wire:click="toggleMode" type="button" class="mcr-btn mcr-btn-sky">
                    <span>⚙ Ganti Mode ({{ $live['playout_mode'] === 'AUTO' ? 'ke MANUAL' : 'ke AUTO' }})</span>
                </button>

                <button wire:click="forceNextProgram" type="button" class="mcr-btn mcr-btn-indigo">
                    <span>⏭ Auto Next Program</span>
                </button>

                <button wire:click="toggleEmergencyLive" type="button"
                    class="mcr-btn {{ $live['emergency_live'] ? 'mcr-btn-amber-solid' : 'mcr-btn-amber-outline' }}">
                    <span>🚨 {{ $live['emergency_live'] ? 'Matikan Emergency Live' : 'Emergency Live Studio' }}</span>
                </button>

                <button wire:click="insertCommercialBreak" type="button" class="mcr-btn mcr-btn-slate">
                    <span>📺 Sisipkan Commercial Break</span>
                </button>

                <button wire:click="toggleLoop" type="button"
                    class="mcr-btn {{ $playoutLoop ? 'mcr-btn-loop-on' : 'mcr-btn-slate' }}">
                    <span>🔁 Loop 24 Jam: {{ $playoutLoop ? 'ON' : 'OFF' }}</span>
                </button>

                <button wire:click="syncFromSchedule" type="button" class="mcr-btn mcr-btn-sync">
                    <span>🔄 Sync dari Jadwal 24 Jam</span>
                </button>
            </div>
        </div>

        {{-- Main Grid: Live Monitor + Next Program + Breaking Push | Rundown Playlist --}}
        <div class="mcr-grid">
            {{-- Left Column: Live Output Monitor & Instant Breaking News --}}
            <div class="mcr-col-stack">
                <div class="mcr-card">
                    <div class="mcr-card-head">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span class="mcr-dot mcr-dot-red"></span>
                            <span class="mcr-head-title" style="color: #f87171;">PROGRAM MONITOR • LIVE OUTPUT</span>
                        </div>
                        <a href="{{ $live['live_url'] }}" target="_blank" rel="noopener noreferrer"
                            style="font-size: 12px; font-weight: 700; color: #38bdf8; text-decoration: none;">
                            live.detikambon.com ↗
                        </a>
                    </div>

                    <div class="mcr-monitor-stage">
                        @if ($playingItem && $playingItem->has_video && ! $live['emergency_live'] && $live['playout_status'] !== 'PAUSED')
                            @if (in_array($playingItem->playable_video_type, ['youtube', 'iframe'], true))
                                <iframe
                                    src="{{ $playingItem->playable_video_url }}"
                                    allow="autoplay; fullscreen"
                                    allowfullscreen>
                                </iframe>
                            @elseif ($playingItem->playable_video_type === 'audio')
                                <div class="mcr-monitor-standby">
                                    <span class="mcr-badge mcr-badge-playing" style="margin-bottom: 10px;">
                                        🎵 AUDIO / MP3 ON AIR
                                    </span>
                                    <div style="font-size: 18px; font-weight: 800; color: #ffffff;">
                                        {{ $playingItem->title }}
                                    </div>
                                    <div class="mcr-mono" style="margin-top: 4px; font-size: 12px; color: #34d399;">
                                        {{ $playingItem->video_label }}
                                    </div>
                                    <audio
                                        controls
                                        autoplay
                                        muted
                                        playsinline
                                        loop
                                        src="{{ $playingItem->playable_video_url }}"
                                        style="margin-top: 16px; width: 100%; max-width: 380px;">
                                    </audio>
                                </div>
                            @else
                                <video
                                    controls
                                    autoplay
                                    muted
                                    playsinline
                                    loop
                                    src="{{ $playingItem->playable_video_url }}">
                                </video>
                            @endif
                        @elseif (! str_contains((string) $live['live_url'], 'youtube.com/@'))
                            <iframe
                                src="{{ $live['live_url'] }}"
                                allow="autoplay; fullscreen"
                                allowfullscreen>
                            </iframe>
                        @else
                            <div class="mcr-monitor-standby">
                                <span class="mcr-badge mcr-badge-playing" style="margin-bottom: 10px;">
                                    {{ $live['emergency_live'] ? 'EMERGENCY LIVE STUDIO' : 'AUTO PLAYOUT MONITOR' }}
                                </span>
                                <div style="font-size: 18px; font-weight: 800; color: #ffffff;">
                                    {{ $playingItem?->title ?? $live['on_air']?->program_name ?? 'Siaran 24 Jam NUSA TV' }}
                                </div>
                                <div style="margin-top: 6px; font-size: 12px; color: #cbd5e1; max-width: 340px;">
                                    Belum ada file video lokal pada slot ini. Unggah video di menu <strong>Playlist &amp; Rundown</strong> agar langsung tampil di monitor &amp; player website.
                                </div>
                                <a href="{{ $live['live_url'] }}" target="_blank" rel="noopener noreferrer"
                                    class="mcr-btn mcr-btn-rose" style="margin-top: 14px; font-size: 12px; padding: 8px 16px;">
                                    ▶ Buka Channel Live YouTube ↗
                                </a>
                            </div>
                        @endif
                    </div>

                    <div class="mcr-monitor-footer">
                        <div>
                            <div style="font-size: 10px; font-weight: 800; letter-spacing: 0.08em; text-transform: uppercase; color: #f87171;">
                                Sedang Tayang (ON AIR)
                            </div>
                            <div style="margin-top: 4px; font-size: 15px; font-weight: 800; color: #ffffff;">
                                {{ $live['emergency_live'] ? 'LIVE STUDIO AMBON' : ($playingItem?->title ?? $live['on_air']?->program_name ?? 'Siaran 24 Jam') }}
                            </div>
                            <div class="mcr-mono" style="margin-top: 2px; font-size: 12px; color: #fbbf24;">
                                {{ $live['on_air']?->time_range_label ?? '24 Jam Nonstop' }}
                            </div>
                        </div>
                        <div class="mcr-monitor-next">
                            <div style="font-size: 10px; font-weight: 800; letter-spacing: 0.08em; text-transform: uppercase; color: #fbbf24;">
                                Next Program
                            </div>
                            <div style="margin-top: 4px; font-size: 15px; font-weight: 800; color: #ffffff;">
                                {{ $nextItem?->title ?? $live['next_up']?->program_name ?? 'Siaran Berikutnya' }}
                            </div>
                            <div class="mcr-mono" style="margin-top: 2px; font-size: 12px; color: #94a3b8;">
                                {{ $nextItem ? substr((string) $nextItem->scheduled_start, 0, 5) . ' WIT' : ($live['next_up']?->time_range_label ?? 'Otomatis sesuai rundown') }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Instant Breaking News Push --}}
                <div class="mcr-card mcr-card-pad mcr-card-breaking">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px;">
                        <h3 class="mcr-head-title" style="color: #fb7185;">⚡ Breaking News Cepat (Live Ticker)</h3>
                        <span class="mcr-badge" style="background: rgba(244, 63, 94, 0.22); color: #fda4af; border: 1px solid rgba(244, 63, 94, 0.4);">
                            Langsung Tayang
                        </span>
                    </div>
                    <p style="margin: 6px 0 0; font-size: 12px; color: #cbd5e1;">
                        Kirim teks Breaking News mendadak langsung ke running text portal NUSA TV Indonesia.
                    </p>
                    <form wire:submit.prevent="pushBreakingNews" class="mcr-input-row">
                        <input
                            wire:model="breakingInput"
                            type="text"
                            placeholder="Contoh: BREAKING — Gubernur Maluku resmikan pelabuhan digital Ambon..."
                            class="mcr-input"
                        />
                        <button type="submit" class="mcr-btn mcr-btn-rose" style="flex-shrink: 0;">
                            Tayangkan
                        </button>
                    </form>
                </div>

                {{-- VPS SRT & Nginx RTMP Connection Spec --}}
                <div class="mcr-card mcr-card-pad">
                    <h3 class="mcr-head-title" style="color: #38bdf8;">🛰️ Koneksi VPS Auto Playout &amp; vMix Studio</h3>
                    <dl class="mcr-dl">
                        <div class="mcr-dl-row">
                            <dt>SRT Listener (VPS Ubuntu 24.04)</dt>
                            <dd class="mcr-mono" style="color: #34d399;">srt://{{ $srtHost }}:{{ $srtPort }}?mode=listener&amp;latency={{ $srtLatency }}</dd>
                        </div>
                        <div class="mcr-dl-row">
                            <dt>Nginx RTMP Output Existing</dt>
                            <dd class="mcr-mono" style="color: #e2e8f0;">{{ $rtmpEndpoint }}</dd>
                        </div>
                        <div class="mcr-dl-row">
                            <dt>API Rundown JSON</dt>
                            <dd class="mcr-mono" style="color: #7dd3fc;">/api/playout/rundown</dd>
                        </div>
                        <div class="mcr-dl-row">
                            <dt>Heartbeat VPS Terakhir</dt>
                            <dd class="mcr-mono" style="color: #fcd34d;">{{ $lastHeartbeat ? \Carbon\Carbon::parse($lastHeartbeat)->setTimezone('Asia/Jayapura')->format('d M Y H:i:s') . ' WIT' : 'Menunggu koneksi VPS' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            {{-- Right Column: Daftar Playlist Siaran Otomatis --}}
            <div class="mcr-card">
                <div class="mcr-card-head" style="padding: 16px 20px;">
                    <div>
                        <h3 class="mcr-head-title" style="font-size: 15px;">Daftar Playlist Siaran (Rundown 24 Jam WIT)</h3>
                        <p style="margin: 4px 0 0; font-size: 12px; color: #94a3b8;">
                            {{ $playlist?->name ?? 'Belum ada playlist aktif' }} • Pergantian program otomatis sesuai jam WIT
                        </p>
                    </div>
                    <a href="{{ url('/api/playout/playlist.m3u?token=' . $apiToken) }}" target="_blank" class="mcr-link-pill">
                        ⬇ Export M3U
                    </a>
                </div>

                <div class="mcr-table-wrap">
                    <table class="mcr-table">
                        <thead>
                            <tr>
                                <th>Jam Tayang</th>
                                <th>Program / Segmen</th>
                                <th>Media / Video</th>
                                <th style="text-align: right;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($items as $item)
                                <tr class="{{ $item->status === 'playing' ? 'mcr-row-playing' : ($item->status === 'next' ? 'mcr-row-next' : 'mcr-row-default') }}">
                                    <td class="mcr-mono" style="white-space: nowrap; font-size: 12px; font-weight: 700; color: {{ $item->status === 'playing' ? '#f87171' : '#e2e8f0' }};">
                                        {{ substr((string) $item->scheduled_start, 0, 8) }}
                                    </td>
                                    <td>
                                        <div style="font-weight: 700; color: #ffffff;">{{ $item->title }}</div>
                                        <div style="font-size: 11px; color: #94a3b8; text-transform: uppercase;">
                                            {{ $item->item_type }} • {{ gmdate('H:i:s', (int) $item->duration_seconds) }}
                                        </div>
                                    </td>
                                    <td class="mcr-mono" style="font-size: 11px; font-weight: {{ $item->has_video ? '700' : '500' }}; color: {{ $item->has_video ? '#34d399' : '#cbd5e1' }};">
                                        {{ $item->has_video ? '🎬 ' . \Illuminate\Support\Str::limit($item->video_label, 28) : ($item->mediaAsset?->vps_path ? basename($item->mediaAsset->vps_path) : 'auto-stream') }}
                                    </td>
                                    <td style="white-space: nowrap; text-align: right;">
                                        @if ($item->status === 'playing')
                                            <span class="mcr-badge mcr-badge-playing">
                                                <span style="display:inline-block;width:6px;height:6px;border-radius:9999px;background:#ffffff;"></span>
                                                SEDANG TAYANG
                                            </span>
                                        @elseif ($item->status === 'next')
                                            <span class="mcr-badge mcr-badge-next">BERIKUTNYA</span>
                                        @elseif ($item->status === 'completed')
                                            <span class="mcr-badge mcr-badge-completed">SELESAI</span>
                                        @else
                                            <span class="mcr-badge mcr-badge-waiting">MENUNGGU</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" style="padding: 32px 16px; text-align: center; color: #cbd5e1;">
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
</x-filament-panels::page>
