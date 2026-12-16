<x-filament-panels::page>
    <style>
        .pc-shell {
            display: flex;
            flex-direction: column;
            gap: 14px;
            font-family: inherit;
            color: #0f172a;
        }
        .pc-window {
            background: #f1f5f9;
            border: 1px solid #94a3b8;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 26px rgba(15, 23, 42, 0.14);
        }
        .pc-titlebar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 10px 16px;
            background: linear-gradient(90deg, #0b1b3f 0%, #15316e 60%, #0b1b3f 100%);
            color: #ffffff;
            border-bottom: 2px solid #dc2626;
        }
        .pc-titlebar-left {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 0.02em;
        }
        .pc-channel-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 2px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 900;
            background: #facc15;
            color: #0f172a;
        }
        .pc-channel-pill-paused {
            background: #ef4444;
            color: #ffffff;
        }
        .pc-titlebar-right {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }
        .pc-select-top {
            background-color: #0f172a;
            background-image: none !important;
            color: #ffffff;
            border: 1px solid #475569;
            border-radius: 8px;
            padding: 6px 10px;
            font-size: 12px;
            font-weight: 700;
            min-width: 220px;
            appearance: auto;
        }
        .pc-btn-sm {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 11px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            border: 1px solid transparent;
            cursor: pointer;
            text-decoration: none;
            line-height: 1.2;
        }
        .pc-btn-primary { background: #2563eb; color: #ffffff; }
        .pc-btn-primary:hover { background: #1d4ed8; }
        .pc-btn-emerald { background: #059669; color: #ffffff; }
        .pc-btn-emerald:hover { background: #047857; }
        .pc-btn-amber { background: #f59e0b; color: #0f172a; }
        .pc-btn-amber:hover { background: #d97706; color: #ffffff; }
        .pc-btn-rose { background: #dc2626; color: #ffffff; }
        .pc-btn-rose:hover { background: #b91c1c; }
        .pc-btn-slate { background: #ffffff; color: #1e293b; border-color: #cbd5e1; }
        .pc-btn-slate:hover { background: #e2e8f0; }

        /* Broadcast Transport Deck (Inspired by AirBox/PlayBox Playout Client) */
        .pc-transport {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 16px;
            background: linear-gradient(180deg, #e2e8f0 0%, #cbd5e1 100%);
            border-bottom: 1px solid #94a3b8;
        }
        .pc-deck-buttons {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }
        .pc-deck-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 42px;
            padding: 0 14px;
            border-radius: 8px;
            background: linear-gradient(180deg, #ffffff 0%, #e2e8f0 100%);
            border: 1px solid #64748b;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.16);
            font-size: 13px;
            font-weight: 800;
            color: #0f172a;
            cursor: pointer;
        }
        .pc-deck-btn:hover {
            background: #ffffff;
        }
        .pc-deck-btn-play {
            background: linear-gradient(180deg, #22c55e 0%, #15803d 100%);
            border-color: #166534;
            color: #ffffff;
        }
        .pc-deck-btn-pause {
            background: linear-gradient(180deg, #f97316 0%, #c2410c 100%);
            border-color: #9a3412;
            color: #ffffff;
        }
        .pc-deck-btn-auto {
            background: linear-gradient(180deg, #2563eb 0%, #1d4ed8 100%);
            border-color: #1e40af;
            color: #ffffff;
        }
        .pc-clock-group {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }
        .pc-clock-lcd {
            background: #1e293b;
            border: 2px solid #475569;
            border-radius: 8px;
            padding: 4px 14px;
            text-align: center;
            min-width: 155px;
            box-shadow: inset 0 2px 6px rgba(0, 0, 0, 0.55);
        }
        .pc-clock-link {
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.08em;
            color: #4ade80;
            text-transform: uppercase;
        }
        .pc-clock-time {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 20px;
            font-weight: 900;
            color: #fde047;
            line-height: 1.1;
        }
        .pc-onair-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 12px;
            border-radius: 8px;
            background: #dc2626;
            color: #ffffff;
            font-weight: 900;
            font-size: 13px;
            box-shadow: 0 2px 8px rgba(220, 38, 38, 0.35);
        }
        .pc-countdown-box {
            min-width: 150px;
            background: #0f172a;
            border: 1px solid #475569;
            border-radius: 8px;
            padding: 6px 10px;
            color: #ffffff;
        }
        .pc-progress-track {
            height: 8px;
            width: 100%;
            background: #334155;
            border-radius: 999px;
            overflow: hidden;
            margin-top: 4px;
        }
        .pc-progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #22c55e, #84cc16);
            transition: width 0.6s linear;
        }

        /* Compact Settings Strip */
        .pc-settings-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            gap: 10px;
            padding: 10px 16px;
            background: #ffffff;
            border-bottom: 1px solid #cbd5e1;
        }
        .pc-field {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }
        .pc-field label {
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #475569;
        }
        .pc-input {
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            padding: 6px 10px;
            font-size: 12px;
            font-weight: 600;
            color: #0f172a;
            height: 34px;
        }
        .pc-input:focus {
            outline: none;
            border-color: #2563eb;
            background: #ffffff;
        }
        .pc-check {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 34px;
            padding: 0 10px;
            border-radius: 7px;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            font-size: 12px;
            font-weight: 700;
            color: #1e293b;
            cursor: pointer;
        }

        /* Main Broadcast Playout Table */
        .pc-table-wrap {
            background: #ffffff;
            max-height: 460px;
            overflow: auto;
            border-bottom: 2px solid #94a3b8;
        }
        .pc-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            color: #0f172a;
        }
        .pc-table thead th {
            position: sticky;
            top: 0;
            z-index: 3;
            background: linear-gradient(180deg, #e2e8f0 0%, #cbd5e1 100%);
            color: #1e293b;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            padding: 9px 10px;
            border-bottom: 1px solid #94a3b8;
            border-right: 1px solid #cbd5e1;
            text-align: left;
            white-space: nowrap;
        }
        .pc-table tbody td {
            padding: 7px 10px;
            border-bottom: 1px solid #e2e8f0;
            border-right: 1px solid #f1f5f9;
            vertical-align: middle;
        }
        .pc-row-waiting { background: #ffffff; }
        .pc-row-waiting:hover { background: #f8fafc; }
        .pc-row-completed {
            background: #ffffff !important;
            color: #64748b !important;
        }
        .pc-row-playing {
            background: #2563eb !important;
            color: #ffffff !important;
            font-weight: 800;
        }
        .pc-row-playing .pc-type-program {
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
        }
        .pc-row-next {
            background: #fde047 !important;
            color: #422006 !important;
            font-weight: 700;
        }
        .pc-mono {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        }
        .pc-status-cell {
            text-align: center;
            width: 58px;
        }
        .pc-status-check {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 24px;
            border-radius: 999px;
            background: transparent;
            color: #64748b;
            font-size: 15px;
            font-weight: 800;
        }
        .pc-status-playing-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 3px 8px;
            border-radius: 6px;
            background: #dc2626;
            color: #ffffff;
            font-size: 11px;
            font-weight: 900;
        }
        .pc-thumb-box {
            position: relative;
            width: 82px;
            height: 46px;
            border-radius: 6px;
            overflow: hidden;
            background: #020617;
            border: 1px solid #475569;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(2, 6, 23, 0.25);
        }
        .pc-thumb-box img,
        .pc-thumb-box video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            background: #020617;
        }
        .pc-thumb-tag {
            position: absolute;
            right: 3px;
            bottom: 3px;
            padding: 1px 5px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: 900;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            color: #ffffff;
            background: rgba(2, 6, 23, 0.82);
            line-height: 1.25;
        }
        .pc-thumb-tag-mp3 { background: rgba(5, 150, 105, 0.92); }
        .pc-thumb-tag-vid { background: rgba(37, 99, 235, 0.92); }
        .pc-thumb-tag-yt { background: rgba(220, 38, 38, 0.92); }
        .pc-thumb-chip {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            width: 72px;
            height: 30px;
            border-radius: 5px;
            font-size: 10px;
            font-weight: 900;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #ffffff;
        }
        .pc-thumb-video { background: linear-gradient(135deg, #1d4ed8, #0f172a); }
        .pc-thumb-audio { background: linear-gradient(135deg, #059669, #064e3b); }
        .pc-thumb-yt { background: linear-gradient(135deg, #dc2626, #7f1d1d); }
        .pc-thumb-empty { background: #94a3b8; }

        .pc-row-actions {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            white-space: nowrap;
        }
        .pc-icon-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 26px;
            height: 26px;
            border-radius: 6px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #1e293b;
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
        }
        .pc-icon-btn:hover { background: #e2e8f0; }
        .pc-icon-btn-play { background: #16a34a; border-color: #15803d; color: #ffffff; }
        .pc-icon-btn-play:hover { background: #15803d; }
        .pc-icon-btn-insert { background: #dc2626; border-color: #b91c1c; color: #ffffff; }
        .pc-icon-btn-insert:hover { background: #991b1b; }
        .pc-icon-btn-del { background: #fee2e2; border-color: #fca5a5; color: #dc2626; }
        .pc-icon-btn-del:hover { background: #dc2626; color: #ffffff; }
        .pc-insert-row td {
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #450a0a 100%) !important;
            color: #ffffff !important;
            padding: 14px 16px !important;
            border-top: 2px solid #ef4444 !important;
            border-bottom: 2px solid #ef4444 !important;
        }
        .pc-type-badge {
            display: inline-block;
            padding: 2px 7px;
            border-radius: 5px;
            font-size: 10px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        .pc-type-breaking { background: #dc2626; color: #ffffff; }
        .pc-type-live { background: #0284c7; color: #ffffff; }
        .pc-type-commercial { background: #d97706; color: #ffffff; }
        .pc-type-bumper { background: #7c3aed; color: #ffffff; }
        .pc-type-program { background: rgba(15, 23, 42, 0.1); color: inherit; }

        /* Bottom "Tambahkan ke Channel 1" Dock */
        .pc-bottom-dock {
            background: #f8fafc;
        }
        .pc-dock-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 10px 16px;
            background: #e2e8f0;
            border-bottom: 1px solid #cbd5e1;
        }
        .pc-dock-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }
        .pc-dock-tab {
            padding: 6px 12px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 800;
            border: 1px solid #94a3b8;
            background: #ffffff;
            color: #334155;
            cursor: pointer;
        }
        .pc-dock-tab-active {
            background: #0f172a;
            border-color: #0f172a;
            color: #ffffff;
        }
        .pc-dropzone {
            position: relative;
            margin: 14px 16px;
            padding: 24px 18px;
            border: 2px dashed #2563eb;
            border-radius: 12px;
            background: #eff6ff;
            text-align: center;
            cursor: pointer;
            transition: background 0.15s ease, border-color 0.15s ease;
        }
        .pc-dropzone:hover {
            background: #dbeafe;
            border-color: #1d4ed8;
        }
        .pc-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 60;
            background: rgba(2, 6, 23, 0.72);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        .pc-modal-card {
            width: 100%;
            max-width: 480px;
            background: #ffffff;
            border-radius: 14px;
            border: 1px solid #cbd5e1;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.35);
        }
    </style>

    @php
        $initialCurrent = $currentPlayoutItem;
        $detectItemsPayload = $items->map(fn ($i) => [
            'id' => $i->id,
            'url' => $i->playable_video_url,
            'type' => $i->playable_video_type,
        ])->values();
    @endphp

    <div
        class="pc-shell"
        x-data="{
            timeWit: '{{ $live['now_wit']->format('H:i:s') }}',
            activeTab: 'upload',
            uploading: false,
            uploadQueueText: '',
            uploadPercent: 0,
            uploadError: '',
            detecting: false,
            editingId: null,
            editTitle: '',
            editType: 'program',
            editDuration: '04:00',
            insertAfterId: null,
            insertMode: 'file',
            insertTitle: '',
            insertType: 'breaking',
            insertUrl: '',
            insertDuration: '05:00',
            insertPlayNow: false,
            insertUploading: false,
            insertPercent: 0,
            insertStatus: '',
            insertError: '',
            previewClip: null,
            remainingSec: {{ (int) ($initialCurrent['remaining_seconds'] ?? 0) }},
            durationSec: {{ max(1, (int) ($initialCurrent['duration_seconds'] ?? 1)) }},
            init() {
                setInterval(() => {
                    const now = new Date();
                    this.timeWit = new Intl.DateTimeFormat('id-ID', {
                        timeZone: 'Asia/Jayapura',
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit',
                        hour12: false
                    }).format(now).replace(/\./g, ':');
                    if (this.remainingSec > 0) {
                        this.remainingSec -= 1;
                    }
                }, 1000);
                setInterval(() => {
                    if (!this.editingId && !this.insertAfterId && !this.uploading && !this.insertUploading && !this.detecting && !this.previewClip) {
                        $wire.$refresh();
                    }
                }, 10000);
            },
            formatHms(totalSec) {
                const s = Math.max(0, Math.floor(Number(totalSec || 0)));
                const h = Math.floor(s / 3600);
                const m = Math.floor((s % 3600) / 60);
                const sec = s % 60;
                const p = (n) => String(n).padStart(2, '0');
                return p(h) + ':' + p(m) + ':' + p(sec);
            },
            get progressPct() {
                if (!this.durationSec || this.durationSec <= 0) return 0;
                const elapsed = Math.max(0, this.durationSec - this.remainingSec);
                return Math.min(100, Math.round((elapsed / this.durationSec) * 100));
            },
            detectLocalFileDuration(file) {
                return new Promise((resolve) => {
                    const ext = (file.name.split('.').pop() || '').toLowerCase();
                    const isAudio = ['mp3', 'wav', 'm4a', 'aac', 'ogg'].includes(ext);
                    const el = document.createElement(isAudio ? 'audio' : 'video');
                    el.preload = 'metadata';
                    const objUrl = URL.createObjectURL(file);
                    let settled = false;
                    const done = (val) => {
                        if (settled) return;
                        settled = true;
                        URL.revokeObjectURL(objUrl);
                        resolve(val);
                    };
                    el.onloadedmetadata = () => {
                        const d = Number.isFinite(el.duration) && el.duration > 1 ? Math.round(el.duration) : 0;
                        done(d);
                    };
                    el.onerror = () => done(0);
                    setTimeout(() => done(0), 4000);
                    el.src = objUrl;
                });
            },
            detectUrlDuration(url, type) {
                return new Promise((resolve) => {
                    if (!url || type === 'youtube' || type === 'iframe' || type === 'hls') {
                        return resolve(0);
                    }
                    const el = document.createElement(type === 'audio' ? 'audio' : 'video');
                    el.preload = 'metadata';
                    let settled = false;
                    const done = (val) => {
                        if (settled) return;
                        settled = true;
                        el.src = '';
                        resolve(val);
                    };
                    el.onloadedmetadata = () => {
                        const d = Number.isFinite(el.duration) && el.duration > 1 ? Math.round(el.duration) : 0;
                        done(d);
                    };
                    el.onerror = () => done(0);
                    setTimeout(() => done(0), 5000);
                    el.src = url;
                });
            },
            async autoDetectAndArrange(items) {
                if (this.detecting) return;
                this.detecting = true;
                try {
                    const map = {};
                    for (const item of items) {
                        if (item.url && (item.type === 'audio' || item.type === 'mp4')) {
                            const dur = await this.detectUrlDuration(item.url, item.type);
                            if (dur >= 3) {
                                map[item.id] = dur;
                            }
                        }
                    }
                    await $wire.applyDetectedDurationsAndRecalculate(map);
                } finally {
                    this.detecting = false;
                }
            },
            async handleBatchFiles(event) {
                const files = Array.from(event.target.files || []);
                if (!files.length) return;

                this.uploadError = '';
                this.uploading = true;
                const allowed = ['mp4', 'webm', 'mov', 'mkv', 'ogv', 'm4v', 'mp3', 'wav', 'm4a', 'aac', 'ogg'];
                const maxBytes = 1073741824;
                const chunkSize = 1024 * 1024;
                const csrfToken = document.querySelector('meta[name=csrf-token]')?.getAttribute('content') || '{{ csrf_token() }}';

                try {
                    for (let fIdx = 0; fIdx < files.length; fIdx++) {
                        const file = files[fIdx];
                        const ext = (file.name.split('.').pop() || '').toLowerCase();
                        if (!allowed.includes(ext)) {
                            this.uploadError = 'Format tidak didukung: ' + file.name + ' (Gunakan MP4, WebM, MOV, MKV, MP3, WAV, M4A, OGG).';
                            continue;
                        }
                        if (file.size > maxBytes) {
                            this.uploadError = 'Ukuran melebihi 1 GB: ' + file.name;
                            continue;
                        }

                        this.uploadQueueText = 'Membaca durasi (' + (fIdx + 1) + '/' + files.length + '): ' + file.name;
                        const detectedDuration = await this.detectLocalFileDuration(file);

                        const totalChunks = Math.ceil(file.size / chunkSize);
                        const uploadId = 'pc_' + Date.now() + '_' + Math.random().toString(36).slice(2, 9);
                        let savedPath = null;

                        for (let i = 0; i < totalChunks; i++) {
                            const start = i * chunkSize;
                            const end = Math.min(file.size, start + chunkSize);
                            const blob = file.slice(start, end);

                            const formData = new FormData();
                            formData.append('chunk', blob, file.name);
                            formData.append('upload_id', uploadId);
                            formData.append('chunk_index', String(i));
                            formData.append('total_chunks', String(totalChunks));
                            formData.append('file_name', file.name);
                            formData.append('file_size', String(file.size));
                            formData.append('directory', 'playout-media');

                            const res = await fetch('/admin/upload-video-chunk', {
                                method: 'POST',
                                credentials: 'same-origin',
                                headers: {
                                    'X-CSRF-TOKEN': csrfToken,
                                    'Accept': 'application/json',
                                },
                                body: formData,
                            });

                            const json = await res.json().catch(() => ({}));
                            if (!res.ok || !json.ok) {
                                throw new Error(json.message || 'Gagal mengunggah ' + file.name);
                            }

                            this.uploadPercent = Math.round(((i + 1) / totalChunks) * 100);
                            this.uploadQueueText = 'Mengunggah (' + (fIdx + 1) + '/' + files.length + '): ' + file.name + ' — ' + this.uploadPercent + '%';

                            if (json.done && json.path) {
                                savedPath = json.path;
                            }
                        }

                        if (savedPath) {
                            this.uploadQueueText = 'Menyusun jadwal otomatis: ' + file.name + '...';
                            await $wire.addUploadedClip(savedPath, file.name, detectedDuration, 'program');
                        }
                    }
                } catch (err) {
                    this.uploadError = err.message || 'Terjadi kesalahan saat mengunggah media.';
                } finally {
                    this.uploading = false;
                    this.uploadPercent = 0;
                    this.uploadQueueText = '';
                    event.target.value = '';
                }
            },
            startInlineEdit(id, title, type, durationHms) {
                this.editingId = id;
                this.editTitle = title;
                this.editType = type;
                this.editDuration = durationHms;
            },
            async saveInlineEdit() {
                if (!this.editingId) return;
                await $wire.updateItemInline(this.editingId, this.editTitle, this.editType, this.editDuration);
                this.editingId = null;
            },
            openInsertAfter(itemId) {
                if (this.insertAfterId === itemId) {
                    this.insertAfterId = null;
                    return;
                }
                this.insertAfterId = itemId;
                this.insertMode = 'file';
                this.insertTitle = '';
                this.insertUrl = '';
                this.insertDuration = '05:00';
                this.insertType = 'breaking';
                this.insertPlayNow = false;
                this.insertError = '';
                this.insertStatus = '';
                this.insertPercent = 0;
            },
            triggerInlineFilePicker(afterId) {
                this.insertMode = 'file';
                this.$nextTick(() => {
                    const el = document.getElementById('pc-inline-file-' + afterId);
                    if (el) el.click();
                });
            },
            async handleInlineDrop(event, afterId) {
                const file = event.dataTransfer?.files?.[0];
                if (!file) return;
                await this.uploadInlineInsertFile(file, afterId);
            },
            async handleInlineInsertFile(event, afterId) {
                const file = event.target?.files?.[0];
                if (!file) return;
                try {
                    await this.uploadInlineInsertFile(file, afterId);
                } finally {
                    if (event.target) event.target.value = '';
                }
            },
            async uploadInlineInsertFile(file, afterId) {
                this.insertError = '';
                const ext = (file.name.split('.').pop() || '').toLowerCase();
                const allowed = ['mp4', 'webm', 'mov', 'mkv', 'ogv', 'm4v', 'mp3', 'wav', 'm4a', 'aac', 'ogg'];
                if (!allowed.includes(ext)) {
                    this.insertError = 'Format tidak didukung: ' + file.name + '. Gunakan MP4, WebM, MOV, MKV, MP3, WAV, M4A, OGG.';
                    return;
                }
                if (file.size > 1073741824) {
                    this.insertError = 'Ukuran file melebihi 1 GB.';
                    return;
                }

                this.insertUploading = true;
                this.insertPercent = 0;
                this.insertStatus = 'Membaca durasi ' + file.name + '...';

                try {
                    const detectedDuration = await this.detectLocalFileDuration(file);
                    const chunkSize = 1024 * 1024;
                    const totalChunks = Math.ceil(file.size / chunkSize);
                    const uploadId = 'brk_' + Date.now() + '_' + Math.random().toString(36).slice(2, 9);
                    const csrfToken = document.querySelector('meta[name=csrf-token]')?.getAttribute('content') || '{{ csrf_token() }}';
                    let savedPath = null;

                    for (let i = 0; i < totalChunks; i++) {
                        const start = i * chunkSize;
                        const end = Math.min(file.size, start + chunkSize);
                        const formData = new FormData();
                        formData.append('chunk', file.slice(start, end), file.name);
                        formData.append('upload_id', uploadId);
                        formData.append('chunk_index', String(i));
                        formData.append('total_chunks', String(totalChunks));
                        formData.append('file_name', file.name);
                        formData.append('file_size', String(file.size));
                        formData.append('directory', 'playout-media');

                        const res = await fetch('/admin/upload-video-chunk', {
                            method: 'POST',
                            credentials: 'same-origin',
                            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                            body: formData,
                        });
                        const json = await res.json().catch(() => ({}));
                        if (!res.ok || !json.ok) {
                            throw new Error(json.message || ('Gagal mengunggah video sisipan (HTTP ' + res.status + ').'));
                        }
                        this.insertPercent = Math.round(((i + 1) / totalChunks) * 100);
                        this.insertStatus = 'Mengunggah ' + file.name + ' — ' + this.insertPercent + '%';
                        if (json.done && json.path) {
                            savedPath = json.path;
                        }
                    }

                    if (savedPath) {
                        this.insertStatus = 'Menyisipkan ke tengah playlist...';
                        await $wire.insertUploadedClipAfter(
                            afterId,
                            savedPath,
                            file.name,
                            detectedDuration,
                            this.insertTitle,
                            this.insertType,
                            this.insertPlayNow
                        );
                        this.insertAfterId = null;
                    }
                } catch (err) {
                    this.insertError = err.message || 'Gagal menyisipkan video.';
                } finally {
                    this.insertUploading = false;
                }
            },
            async submitInlineInsertUrl(afterId) {
                if (!String(this.insertUrl || '').trim()) {
                    this.insertError = 'Masukkan URL video / link YouTube Live terlebih dahulu.';
                    return;
                }
                this.insertError = '';
                await $wire.insertUrlClipAfter(
                    afterId,
                    this.insertTitle,
                    this.insertUrl,
                    this.insertDuration,
                    this.insertType,
                    this.insertPlayNow
                );
                this.insertAfterId = null;
            }
        }"
    >
        {{-- Main Broadcast Playout Client Window --}}
        <div class="pc-window">
            {{-- 1. Window Header Bar --}}
            <div class="pc-titlebar">
                <div class="pc-titlebar-left">
                    <span>📺 Playout Client — NUSA TV Indonesia</span>
                    <span class="pc-channel-pill {{ $live['playout_status'] === 'PAUSED' ? 'pc-channel-pill-paused' : '' }}">
                        [Channel 1 - {{ $live['playout_status'] }} • {{ $live['playout_mode'] }}]
                    </span>
                </div>
                <div class="pc-titlebar-right">
                    <select
                        wire:change="selectPlaylist($event.target.value)"
                        class="pc-select-top"
                        aria-label="Pilih Playlist">
                        @foreach ($playlists as $pl)
                            <option value="{{ $pl->id }}" @selected($pl->id === $selectedPlaylistId)>
                                {{ $pl->is_active ? '🟢 [AKTIF] ' : '' }}{{ $pl->name }} ({{ $pl->items_count }} klip)
                            </option>
                        @endforeach
                    </select>
                    <button type="button" wire:click="openCreatePlaylist" class="pc-btn-sm pc-btn-emerald">
                        + Playlist Baru
                    </button>
                    @if ($playlist)
                        <button type="button"
                            wire:click="deleteCurrentPlaylist"
                            wire:confirm="Hapus playlist '{{ $playlist->name }}' beserta seluruh daftar klipnya?"
                            class="pc-btn-sm pc-btn-rose">
                            🗑 Hapus
                        </button>
                    @endif
                </div>
            </div>

            {{-- 2. Broadcast Transport Controls + Digital Clock (Like AirBox/PlayBox) --}}
            <div class="pc-transport">
                <div class="pc-deck-buttons">
                    <button type="button" wire:click="transportPlay" class="pc-deck-btn {{ $live['playout_status'] === 'PLAY' && $live['playout_mode'] === 'AUTO' ? 'pc-deck-btn-play' : '' }}" title="Putar otomatis sesuai jam tayang WIT sekarang">
                        ▶ Play Sesuai Jam WIT
                    </button>
                    <button type="button" wire:click="transportPause" class="pc-deck-btn {{ $live['playout_status'] === 'PAUSED' ? 'pc-deck-btn-pause' : '' }}" title="Jeda Playout">
                        ⏸ Pause
                    </button>
                    <button type="button" wire:click="transportNext" class="pc-deck-btn pc-deck-btn-auto" title="Sinkronkan ulang ke jadwal jam WIT saat ini">
                        🕒 Sinkron Jam WIT
                    </button>
                    <button
                        type="button"
                        @click="autoDetectAndArrange(@js($detectItemsPayload))"
                        :disabled="detecting"
                        class="pc-deck-btn"
                        style="background: linear-gradient(180deg, #fef08a 0%, #facc15 100%); border-color: #ca8a04; color: #422006;"
                        title="Deteksi durasi asli setiap file MP4/MP3 dan susun jam Masuk–Selesai WIT secara berurutan">
                        <span x-text="detecting ? '⏳ Mendeteksi Durasi...' : '⚡ Rapikan & Susun Jam Otomatis'"></span>
                    </button>
                    @php
                        $playingRowId = $items->firstWhere('status', 'playing')?->id ?? $items->first()?->id;
                    @endphp
                    @if ($playingRowId)
                        <button
                            type="button"
                            @click="openInsertAfter({{ $playingRowId }})"
                            class="pc-deck-btn"
                            style="background: linear-gradient(180deg, #ef4444 0%, #b91c1c 100%); border-color: #991b1b; color: #ffffff;"
                            title="Sisipkan Video Breaking News / Live Berita tepat setelah acara yang sedang tayang">
                            🚨 Sisipkan Breaking / Live
                        </button>
                    @endif
                </div>

                <div class="pc-clock-group">
                    <div class="pc-clock-lcd">
                        <div class="pc-clock-link">● Link OK • WIT</div>
                        <div class="pc-clock-time" x-text="timeWit">{{ $live['now_wit']->format('H:i:s') }}</div>
                    </div>

                    <div class="pc-onair-pill">
                        <span>▶▶</span>
                        <span>{{ $live['playout_status'] === 'PLAY' ? 'ON AIR' : $live['playout_status'] }}</span>
                    </div>

                    <div class="pc-countdown-box">
                        <div style="display:flex;justify-content:space-between;align-items:center;font-size:10px;color:#94a3b8;font-weight:700;">
                            <span>SISA KLIP</span>
                            <span class="pc-mono" style="color:#4ade80;font-size:13px;font-weight:900;" x-text="formatHms(remainingSec)">00:00:00</span>
                        </div>
                        <div class="pc-progress-track">
                            <div class="pc-progress-fill" :style="'width:' + progressPct + '%'"></div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 3. Compact Inline Playlist Settings Strip --}}
            @if ($playlist)
                <form wire:submit.prevent="savePlaylistSettings" class="pc-settings-bar">
                    <div class="pc-field" style="flex: 1 1 200px;">
                        <label>Nama Playlist / Rundown</label>
                        <input type="text" wire:model="playlistName" class="pc-input" required>
                    </div>
                    <div class="pc-field" style="width: 145px;">
                        <label>Tanggal Siaran (WIT)</label>
                        <input type="date" wire:model="broadcastDate" class="pc-input" required>
                    </div>
                    <div class="pc-field" style="width: 130px;">
                        <label>Jam Mulai Awal (WIT)</label>
                        <input type="time" step="1" wire:model="startTimeAnchor" class="pc-input pc-mono">
                    </div>
                    <label class="pc-check">
                        <input type="checkbox" wire:model="playlistLoop">
                        <span>🔁 Loop 24 Jam</span>
                    </label>
                    <label class="pc-check">
                        <input type="checkbox" wire:model="playlistActive">
                        <span>🟢 Playlist Aktif</span>
                    </label>
                    <button type="submit" class="pc-btn-sm pc-btn-primary" style="height: 34px; padding: 0 14px;">
                        💾 Simpan
                    </button>
                    <div style="margin-left:auto;font-size:11px;font-weight:700;color:#475569;padding-bottom:6px;">
                        Total: <strong>{{ $items->count() }} klip</strong> • Durasi: <span class="pc-mono">{{ gmdate('H:i:s', $totalDurationSeconds) }}</span>
                    </div>
                </form>
            @endif

            {{-- 4. Clean Broadcast Schedule Table (Like Photo!) --}}
            <div class="pc-table-wrap">
                <table class="pc-table">
                    <thead>
                        <tr>
                            <th style="text-align:center;width:62px;">Bermain</th>
                            <th style="width:92px;">Masuk</th>
                            <th style="width:92px;">Selesai</th>
                            <th style="width:84px;">Durasi</th>
                            <th style="width:86px;">Gambar</th>
                            <th>Judul Acara / File Media</th>
                            <th style="width:105px;">Jenis</th>
                            <th style="text-align:right;width:150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $idx => $item)
                            @php
                                $rowClass = match ($item->status) {
                                    'playing' => 'pc-row-playing',
                                    'next' => 'pc-row-next',
                                    'completed', 'skipped' => 'pc-row-completed',
                                    default => 'pc-row-waiting',
                                };
                                $vType = $item->playable_video_type;
                                $durHms = gmdate('H:i:s', max(0, (int) $item->duration_seconds));
                            @endphp
                            <tr class="{{ $rowClass }}" wire:key="pc-item-{{ $item->id }}">
                                {{-- Bermain / Status Icon --}}
                                <td class="pc-status-cell">
                                    @if ($item->status === 'playing')
                                        <span class="pc-status-playing-icon" title="Sedang Tayang">▶▶</span>
                                    @elseif ($item->status === 'completed')
                                        <span class="pc-status-check" title="Selesai">✓</span>
                                    @elseif ($item->status === 'next')
                                        <span style="font-size:13px;font-weight:900;color:#92400e;" title="Berikutnya">⏭</span>
                                    @else
                                        <span style="font-size:11px;font-weight:700;color:#94a3b8;">{{ $idx + 1 }}</span>
                                    @endif
                                </td>

                                {{-- Masuk (Jam Mulai WIT) --}}
                                <td class="pc-mono" style="font-weight: 800; white-space: nowrap;">
                                    {{ str_replace(':', '.', substr((string) $item->scheduled_start, 0, 8)) }}
                                </td>

                                {{-- Selesai (Jam Selesai WIT) --}}
                                <td class="pc-mono" style="white-space: nowrap; opacity: 0.85;">
                                    {{ $item->scheduled_end ? str_replace(':', '.', substr((string) $item->scheduled_end, 0, 8)) : '--.--.--' }}
                                </td>

                                {{-- Durasi --}}
                                <td class="pc-mono" style="white-space: nowrap;">
                                    <template x-if="editingId === {{ $item->id }}">
                                        <input type="text" x-model="editDuration" class="pc-input pc-mono" style="width:78px;height:28px;padding:2px 6px;" placeholder="04:00">
                                    </template>
                                    <span x-show="editingId !== {{ $item->id }}">{{ $durHms }}</span>
                                </td>

                                {{-- Gambar / Real Video Frame & Media Thumbnail --}}
                                <td>
                                    <div
                                        class="pc-thumb-box"
                                        title="Klik untuk preview: {{ $item->title }}"
                                        @click="previewClip = { title: @js($item->title), url: @js($item->playable_video_url), type: @js($vType), thumb: @js($item->thumbnail_url) }">
                                        @if ($vType === 'mp4' && $item->playable_video_url)
                                            <video
                                                src="{{ $item->playable_video_url }}#t=1"
                                                preload="metadata"
                                                muted
                                                playsinline
                                                poster="{{ $item->thumbnail_url }}">
                                            </video>
                                            <span class="pc-thumb-tag pc-thumb-tag-vid">VIDEO</span>
                                        @elseif ($vType === 'youtube')
                                            <img src="{{ $item->thumbnail_url }}" alt="{{ $item->title }}" loading="lazy">
                                            <span class="pc-thumb-tag pc-thumb-tag-yt">YT</span>
                                        @elseif ($vType === 'audio')
                                            <img src="{{ $item->thumbnail_url }}" alt="{{ $item->title }}" loading="lazy">
                                            <span class="pc-thumb-tag pc-thumb-tag-mp3">MP3</span>
                                        @elseif ($vType === 'hls' || $vType === 'iframe')
                                            <img src="{{ $item->thumbnail_url }}" alt="{{ $item->title }}" loading="lazy">
                                            <span class="pc-thumb-tag pc-thumb-tag-vid">LIVE</span>
                                        @else
                                            <img src="{{ $item->thumbnail_url }}" alt="{{ $item->title }}" loading="lazy" style="opacity:0.55;">
                                            <span class="pc-thumb-tag">VPS</span>
                                        @endif
                                    </div>
                                </td>

                                {{-- Judul / File --}}
                                <td>
                                    <template x-if="editingId === {{ $item->id }}">
                                        <input type="text" x-model="editTitle" class="pc-input" style="width:100%;height:28px;padding:2px 8px;">
                                    </template>
                                    <div x-show="editingId !== {{ $item->id }}">
                                        <div style="font-weight: 800; line-height: 1.25;">{{ $item->title }}</div>
                                        <div class="pc-mono" style="font-size: 11px; opacity: 0.8; max-width: 460px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                            {{ $item->video_label }}
                                        </div>
                                    </div>
                                </td>

                                {{-- Jenis --}}
                                <td>
                                    <template x-if="editingId === {{ $item->id }}">
                                        <select x-model="editType" class="pc-input" style="height:28px;padding:2px 6px;">
                                            <option value="program">Program</option>
                                            <option value="breaking">Breaking</option>
                                            <option value="live">Live</option>
                                            <option value="commercial">Iklan</option>
                                            <option value="bumper">Bumper</option>
                                        </select>
                                    </template>
                                    @php
                                        $typeBadgeClass = match ($item->item_type) {
                                            'breaking' => 'pc-type-breaking',
                                            'live' => 'pc-type-live',
                                            'commercial' => 'pc-type-commercial',
                                            'bumper' => 'pc-type-bumper',
                                            default => 'pc-type-program',
                                        };
                                    @endphp
                                    <span x-show="editingId !== {{ $item->id }}" class="pc-type-badge {{ $typeBadgeClass }}">
                                        {{ $item->item_type }}
                                    </span>
                                </td>

                                {{-- Aksi --}}
                                <td style="text-align: right;">
                                    <div class="pc-row-actions">
                                        <template x-if="editingId === {{ $item->id }}">
                                            <div class="pc-row-actions">
                                                <button type="button" @click="saveInlineEdit()" class="pc-icon-btn pc-icon-btn-play" title="Simpan">✓</button>
                                                <button type="button" @click="editingId = null" class="pc-icon-btn" title="Batal">✕</button>
                                            </div>
                                        </template>
                                        @php
                                            $lockState = $itemLocks[$item->id] ?? 'upcoming';
                                        @endphp
                                        <template x-if="editingId !== {{ $item->id }}">
                                            <div class="pc-row-actions">
                                                <button type="button" @click="openInsertAfter({{ $item->id }})" class="pc-icon-btn pc-icon-btn-insert" title="Sisipkan Video Breaking News / Live Berita tepat setelah baris ini">＋</button>
                                                @if ($lockState === 'expired')
                                                    <button type="button" disabled class="pc-icon-btn" style="background:#e2e8f0;color:#94a3b8;border-color:#cbd5e1;cursor:not-allowed;opacity:0.75;" title="Sudah melewati jam tayang ({{ substr((string) $item->scheduled_start, 0, 5) }}–{{ substr((string) ($item->scheduled_end ?? ''), 0, 5) }} WIT) — tidak dapat diputar">🔒</button>
                                                @elseif ($lockState === 'active')
                                                    <button type="button" wire:click="playItemNow({{ $item->id }})" class="pc-icon-btn pc-icon-btn-play" title="Sedang di jam tayang sekarang — klik untuk memastikan ON AIR">▶</button>
                                                @else
                                                    <button type="button" disabled class="pc-icon-btn" style="background:#fef9c3;color:#a16207;border-color:#fde047;cursor:not-allowed;" title="Menunggu jam tayang pukul {{ substr((string) $item->scheduled_start, 0, 5) }} WIT (otomatis tayang sesuai jadwal)">🕒</button>
                                                @endif
                                                <button type="button"
                                                    @click="startInlineEdit({{ $item->id }}, @js($item->title), @js($item->item_type), @js($durHms))"
                                                    class="pc-icon-btn" title="Edit Judul / Durasi">✎</button>
                                                <button type="button" wire:click="moveItemUp({{ $item->id }})" class="pc-icon-btn" title="Naikkan Urutan">↑</button>
                                                <button type="button" wire:click="moveItemDown({{ $item->id }})" class="pc-icon-btn" title="Turunkan Urutan">↓</button>
                                                <button type="button" wire:click="deleteItem({{ $item->id }})" class="pc-icon-btn pc-icon-btn-del" title="Hapus Klip">✕</button>
                                            </div>
                                        </template>
                                    </div>
                                </td>
                            </tr>

                            {{-- Inline Mid-Playlist Insert Row (Breaking News / Live Berita Video Input right between items!) --}}
                            <tr x-show="insertAfterId === {{ $item->id }}" x-cloak class="pc-insert-row" wire:key="pc-insert-{{ $item->id }}">
                                <td colspan="8">
                                    <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:8px;margin-bottom:10px;">
                                        <div style="display:flex;align-items:center;gap:8px;font-size:12px;font-weight:900;color:#fca5a5;text-transform:uppercase;letter-spacing:0.05em;">
                                            <span>🚨 SISIPKAN VIDEO BREAKING NEWS / LIVE BERITA</span>
                                            <span style="color:#fde047;font-weight:700;text-transform:none;">(Tepat setelah: {{ $item->title }})</span>
                                        </div>
                                        <button type="button" @click="insertAfterId = null" class="pc-btn-sm" style="background:rgba(255,255,255,0.14);color:#ffffff;">
                                            ✕ Tutup
                                        </button>
                                    </div>

                                    <div style="display:flex;flex-wrap:wrap;gap:8px;align-items:flex-end;">
                                        <div class="pc-field" style="width: 145px;">
                                            <label style="color:#cbd5e1;">Jenis Sisipan</label>
                                            <select x-model="insertType" class="pc-input" style="background:#1e293b;color:#ffffff;border-color:#475569;">
                                                <option value="breaking">🔴 Breaking News</option>
                                                <option value="live">📡 Live Berita</option>
                                                <option value="program">🎬 Program / Berita</option>
                                                <option value="commercial">📺 Iklan / Promo</option>
                                                <option value="bumper">✨ Bumper</option>
                                            </select>
                                        </div>

                                        <div class="pc-field" style="flex: 1 1 200px;">
                                            <label style="color:#cbd5e1;">Judul Breaking / Live Berita (Opsional)</label>
                                            <input type="text" x-model="insertTitle" class="pc-input" style="background:#1e293b;color:#ffffff;border-color:#475569;" placeholder="Contoh: BREAKING — Laporan Langsung Ambon">
                                        </div>

                                        <div style="display:flex;gap:4px;">
                                            <button type="button" @click="triggerInlineFilePicker({{ $item->id }})" class="pc-btn-sm"
                                                :style="insertMode === 'file' ? 'height:34px;background:#ef4444;color:#ffffff;' : 'height:34px;background:#1e293b;color:#cbd5e1;border-color:#475569;'">
                                                📤 Upload Video
                                            </button>
                                            <button type="button" @click="insertMode = 'url'" class="pc-btn-sm"
                                                :style="insertMode === 'url' ? 'height:34px;background:#0284c7;color:#ffffff;' : 'height:34px;background:#1e293b;color:#cbd5e1;border-color:#475569;'">
                                                🔗 URL / Live
                                            </button>
                                        </div>

                                        <label class="pc-check" style="background:#1e293b;border-color:#ef4444;color:#fde047;">
                                            <input type="checkbox" x-model="insertPlayNow">
                                            <span>▶ Langsung Tayang (ON AIR)</span>
                                        </label>
                                    </div>

                                    {{-- Hidden native file input (reliable across all browsers & tables) --}}
                                    <input
                                        id="pc-inline-file-{{ $item->id }}"
                                        type="file"
                                        accept="video/mp4,video/webm,video/quicktime,video/x-matroska,video/ogg,audio/mpeg,audio/mp3,audio/wav,audio/ogg,audio/mp4,audio/aac,.mp4,.webm,.mov,.mkv,.ogv,.m4v,.mp3,.wav,.m4a,.aac,.ogg"
                                        @change="handleInlineInsertFile($event, {{ $item->id }})"
                                        style="display:none;"
                                    />

                                    {{-- Mode A: Direct Video / Audio File Upload --}}
                                    <div x-show="insertMode === 'file'" style="margin-top:10px;">
                                        <label
                                            for="pc-inline-file-{{ $item->id }}"
                                            x-show="!insertUploading"
                                            @dragover.prevent
                                            @drop.prevent="handleInlineDrop($event, {{ $item->id }})"
                                            style="display:flex;flex-wrap:wrap;align-items:center;justify-content:center;gap:10px;padding:14px 16px;border:2px dashed #f87171;border-radius:10px;background:rgba(239,68,68,0.16);cursor:pointer;width:100%;">
                                            <span style="padding:6px 14px;border-radius:7px;background:#ef4444;color:#ffffff;font-size:12px;font-weight:900;">📂 Pilih File Video / MP3</span>
                                            <span style="font-size:12px;font-weight:700;color:#ffffff;">atau Tarik &amp; Lepas di sini (MP4, MOV, WebM, MKV, MP3 — Maks. 1 GB)</span>
                                        </label>

                                        <div x-show="insertUploading" x-cloak style="padding:10px 14px;border-radius:8px;background:#020617;border:1px solid #ef4444;">
                                            <div style="display:flex;justify-content:space-between;font-size:12px;font-weight:700;color:#ffffff;">
                                                <span x-text="insertStatus"></span>
                                                <span x-text="insertPercent + '%'"></span>
                                            </div>
                                            <div class="pc-progress-track" style="margin-top:6px;">
                                                <div class="pc-progress-fill" :style="'width:' + insertPercent + '%'"></div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Mode B: URL / YouTube Live / HLS --}}
                                    <div x-show="insertMode === 'url'" x-cloak style="margin-top:10px;display:flex;flex-wrap:wrap;gap:8px;align-items:flex-end;">
                                        <div class="pc-field" style="flex: 2 1 280px;">
                                            <label style="color:#cbd5e1;">URL Video / YouTube Live / HLS (.m3u8)</label>
                                            <input type="text" x-model="insertUrl" class="pc-input" style="background:#1e293b;color:#ffffff;border-color:#475569;" placeholder="Tempel link YouTube Live, Video MP4, atau HLS .m3u8">
                                        </div>
                                        <div class="pc-field" style="width: 110px;">
                                            <label style="color:#cbd5e1;">Durasi (MM:SS)</label>
                                            <input type="text" x-model="insertDuration" class="pc-input pc-mono" style="background:#1e293b;color:#ffffff;border-color:#475569;" placeholder="05:00">
                                        </div>
                                        <button type="button" @click="submitInlineInsertUrl({{ $item->id }})" class="pc-btn-sm pc-btn-rose" style="height:34px;padding:0 16px;">
                                            🚨 Sisipkan Sekarang
                                        </button>
                                    </div>

                                    <div x-show="insertError" x-cloak style="margin-top:8px;font-size:12px;font-weight:700;color:#fca5a5;" x-text="insertError"></div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" style="padding: 36px 16px; text-align: center; color: #64748b;">
                                    <div style="font-size: 15px; font-weight: 800; color: #0f172a;">Belum ada klip video / MP3 di playlist ini</div>
                                    <div style="font-size: 12px; margin-top: 4px;">
                                        Tinggal pilih atau tarik file <strong>MP4 / MP3</strong> pada panel <strong>Tambahkan ke Channel 1</strong> di bawah — jam tayang otomatis tersusun rapi!
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- 5. Bottom Panel: "Tambahkan ke Channel 1 ⬆" (Just like the photo!) --}}
            <div class="pc-bottom-dock">
                <div class="pc-dock-header">
                    <div style="display:flex;align-items:center;gap:8px;font-size:13px;font-weight:900;color:#0f172a;">
                        <span>Tambahkan ke Channel 1</span>
                        <span style="color:#ea580c;font-size:16px;">⬆</span>
                    </div>
                    <div class="pc-dock-tabs">
                        <button type="button" @click="activeTab = 'upload'"
                            class="pc-dock-tab" :class="activeTab === 'upload' ? 'pc-dock-tab-active' : ''">
                            📤 Upload Video / MP3 (Bisa Banyak Sekaligus)
                        </button>
                        <button type="button" @click="activeTab = 'url'"
                            class="pc-dock-tab" :class="activeTab === 'url' ? 'pc-dock-tab-active' : ''">
                            🔗 Tambah URL (YouTube / MP4 / MP3)
                        </button>
                        <button type="button" @click="activeTab = 'files'"
                            class="pc-dock-tab" :class="activeTab === 'files' ? 'pc-dock-tab-active' : ''">
                            📁 File di Server &amp; Media Library ({{ count($uploadedFiles) + $mediaAssets->count() }})
                        </button>
                        <button type="button" @click="activeTab = 'youtube'"
                            class="pc-dock-tab" :class="activeTab === 'youtube' ? 'pc-dock-tab-active' : ''"
                            style="{{ $encoderOnline ? 'border-color:#16a34a;color:#15803d;' : 'border-color:#dc2626;color:#b91c1c;' }}">
                            🔴 Output Live YouTube &amp; Facebook ({{ $encoderOnline ? 'ONLINE' : 'RTMP' }})
                        </button>
                    </div>
                </div>

                {{-- TAB 1: Multi-File Instant Upload --}}
                <div x-show="activeTab === 'upload'">
                    <div class="pc-dropzone" x-show="!uploading">
                        <div style="font-size: 28px;">🎬 🎵</div>
                        <div style="margin-top: 6px; font-size: 14px; font-weight: 800; color: #1e3a8a;">
                            Klik atau Tarik Banyak File Video / Audio MP3 ke Sini
                        </div>
                        <div style="margin-top: 4px; font-size: 12px; color: #475569;">
                            Mendukung <strong>MP4, WebM, MOV, MKV, MP3, WAV, M4A, OGG</strong> (Maks. 1 GB/file) • Durasi terdeteksi otomatis &amp; jam tayang langsung tersusun berurutan!
                        </div>
                        <input
                            type="file"
                            multiple
                            accept="video/mp4,video/webm,video/quicktime,video/x-matroska,video/ogg,audio/mpeg,audio/mp3,audio/wav,audio/ogg,audio/mp4,audio/aac,.mp4,.webm,.mov,.mkv,.ogv,.m4v,.mp3,.wav,.m4a,.aac,.ogg"
                            @change="handleBatchFiles($event)"
                            style="position:absolute;inset:0;width:100%;height:100%;opacity:0;cursor:pointer;"
                        />
                    </div>

                    <div x-show="uploading" x-cloak style="margin: 14px 16px; padding: 16px; border-radius: 10px; background: #0f172a; color: #ffffff;">
                        <div style="display:flex;justify-content:space-between;font-size:12px;font-weight:700;">
                            <span x-text="uploadQueueText"></span>
                            <span x-text="uploadPercent + '%'"></span>
                        </div>
                        <div class="pc-progress-track" style="height:10px;margin-top:8px;">
                            <div class="pc-progress-fill" :style="'width:' + uploadPercent + '%'"></div>
                        </div>
                    </div>

                    <div x-show="uploadError" x-cloak style="margin: 0 16px 14px; padding: 10px 14px; border-radius: 8px; background: #fee2e2; color: #991b1b; font-size: 12px; font-weight: 700;" x-text="uploadError"></div>
                </div>

                {{-- TAB 2: Quick URL / YouTube / Stream Key Add --}}
                <div x-show="activeTab === 'url'" x-cloak style="padding: 16px;" x-data="{
                    rawInput: $wire.$entangle('urlSource'),
                    get detectHint() {
                        const v = String(this.rawInput || '').trim();
                        if (!v) return '';
                        if (/^[a-z0-9]{4}(?:-[a-z0-9]{4}){3,4}$/i.test(v)) {
                            return '🔴 Stream Key YouTube terdeteksi — otomatis disimpan & dihubungkan langsung ke YouTube Live Embed Channel!';
                        }
                        if (/(?:youtube\.com\/(?:watch\?.*v=|embed\/|shorts\/|live\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/i.test(v) || /^[A-Za-z0-9_-]{11}$/.test(v)) {
                            return '✅ Video / Live YouTube terdeteksi — otomatis terhubung langsung ke Player YouTube!';
                        }
                        if (v.startsWith('@') || /^UC[A-Za-z0-9_-]{22}$/.test(v) || /youtube\.com\/(?:@|channel\/)/i.test(v)) {
                            return '📺 Channel YouTube terdeteksi — otomatis terhubung ke Siaran Live YouTube Channel!';
                        }
                        if (/\.(mp3|wav|m4a|aac|ogg)(\?.*)?$/i.test(v)) {
                            return '🎵 URL Audio terdeteksi — siap diputar di Player!';
                        }
                        if (/\.(mp4|webm|mov|m3u8)(\?.*)?$/i.test(v)) {
                            return '🎬 URL Video / HLS terdeteksi — siap diputar di Player!';
                        }
                        return '🔗 Tautan media siap dihubungkan ke Playlist.';
                    }
                }">
                    <form wire:submit.prevent="addUrlClip" style="display:flex;flex-wrap:wrap;gap:10px;align-items:flex-end;">
                        <div class="pc-field" style="flex: 1 1 190px;">
                            <label>Judul Acara / Klip</label>
                            <input type="text" wire:model="urlTitle" class="pc-input" placeholder="Contoh: Live Hiburan">
                        </div>
                        <div class="pc-field" style="flex: 2 1 300px;">
                            <label>URL YouTube / Live / Stream Key / MP4 / MP3</label>
                            <input type="text" wire:model="urlSource" class="pc-input" placeholder="Tempel link YouTube, Video ID, @channel, Stream Key (xxxx-xxxx-...), atau URL MP4/MP3" required>
                        </div>
                        <div class="pc-field" style="width: 110px;">
                            <label>Durasi (MM:SS)</label>
                            <input type="text" wire:model="urlDuration" class="pc-input pc-mono" placeholder="05:00">
                        </div>
                        <div class="pc-field" style="width: 120px;">
                            <label>Jenis</label>
                            <select wire:model="urlType" class="pc-input">
                                <option value="program">Program</option>
                                <option value="live">Live Studio</option>
                                <option value="commercial">Iklan</option>
                                <option value="bumper">Bumper</option>
                                <option value="breaking">Breaking</option>
                            </select>
                        </div>
                        <button type="submit" class="pc-btn-sm pc-btn-emerald" style="height: 34px; padding: 0 16px;">
                            ⬆ Tambahkan ke Playlist
                        </button>
                    </form>
                    <div x-show="detectHint" x-cloak style="margin-top: 8px; padding: 7px 12px; border-radius: 7px; background: #ecfdf5; border: 1px solid #6ee7b7; color: #065f46; font-size: 12px; font-weight: 700;" x-text="detectHint"></div>
                    <div style="margin-top: 6px; font-size: 11px; color: #475569;">
                        Mendukung langsung: <strong>Link YouTube</strong> (<code>youtube.com/watch?v=...</code>, <code>youtube.com/live/...</code>, <code>youtu.be/...</code>), <strong>@Channel YouTube</strong>, <strong>Stream Key YouTube</strong> (<code>xxxx-xxxx-xxxx-xxxx-xxxx</code>), <strong>MP4 / MP3 / HLS (.m3u8)</strong>.
                    </div>
                </div>

                {{-- TAB 3: Existing Server Files & Media Library Clip Browser (Like Bottom Table in Photo!) --}}
                <div x-show="activeTab === 'files'" x-cloak style="padding: 12px 16px 16px;">
                    <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:10px;">
                        <input
                            type="text"
                            wire:model.live.debounce.300ms="librarySearch"
                            class="pc-input"
                            style="max-width: 340px; width: 100%;"
                            placeholder="Cari nama file atau judul klip...">
                        <span style="font-size:11px;color:#64748b;font-weight:600;">Klik <strong>+ Tambah</strong> untuk langsung memasukkan klip ke urutan jadwal</span>
                    </div>

                    <div style="max-height: 240px; overflow-y: auto; border: 1px solid #cbd5e1; border-radius: 8px; background: #ffffff;">
                        <table class="pc-table">
                            <thead>
                                <tr>
                                    <th style="width: 72px;">Format</th>
                                    <th>Nama File / Sumber</th>
                                    <th>Judul Klip</th>
                                    <th style="width: 90px;">Ukuran/Durasi</th>
                                    <th style="text-align:right;width:110px;">Tambahkan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($uploadedFiles as $uf)
                                    <tr>
                                        <td>
                                            <span class="pc-thumb-chip {{ $uf['is_audio'] ? 'pc-thumb-audio' : 'pc-thumb-video' }}" style="width:58px;height:24px;">
                                                {{ $uf['is_audio'] ? '🎵 ' : '🎬 ' }}{{ $uf['ext'] }}
                                            </span>
                                        </td>
                                        <td class="pc-mono" style="font-size: 11px; max-width: 260px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                            {{ $uf['name'] }}
                                        </td>
                                        <td style="font-weight: 700;">{{ $uf['title'] }}</td>
                                        <td class="pc-mono" style="font-size: 11px;">{{ $uf['size_mb'] }} MB</td>
                                        <td style="text-align: right;">
                                            <button type="button"
                                                @click="(async () => { const d = await detectUrlDuration(@js($uf['url']), @js($uf['is_audio'] ? 'audio' : 'mp4')); await $wire.addExistingFileClip(@js($uf['path']), d || 240); })()"
                                                class="pc-btn-sm pc-btn-emerald">
                                                ⬆ Tambah
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach

                                @foreach ($mediaAssets as $asset)
                                    <tr>
                                        <td>
                                            <span class="pc-thumb-chip {{ $asset->has_playable_video ? 'pc-thumb-video' : 'pc-thumb-empty' }}" style="width:58px;height:24px;">
                                                {{ $asset->has_playable_video ? '🎬 LIB' : 'VPS' }}
                                            </span>
                                        </td>
                                        <td class="pc-mono" style="font-size: 11px; max-width: 260px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                            {{ $asset->file_path ? basename($asset->file_path) : basename((string) $asset->vps_path) }}
                                        </td>
                                        <td style="font-weight: 700;">{{ $asset->title }}</td>
                                        <td class="pc-mono" style="font-size: 11px;">{{ $asset->duration_formatted }}</td>
                                        <td style="text-align: right;">
                                            <button type="button" wire:click="addMediaAssetClip({{ $asset->id }})" class="pc-btn-sm pc-btn-primary">
                                                ⬆ Tambah
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach

                                @if (empty($uploadedFiles) && $mediaAssets->isEmpty())
                                    <tr>
                                        <td colspan="5" style="padding: 20px; text-align: center; color: #64748b;">
                                            Belum ada file tersimpan. Gunakan tab <strong>Upload Video / MP3</strong> di atas.
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- TAB 4: Output Multi-Stream YouTube Live & Facebook Live (RTMP / RTMPS) --}}
                <div x-show="activeTab === 'youtube'" x-cloak style="padding: 16px;">
                    <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;margin-bottom:14px;padding:10px 14px;border-radius:8px;background:{{ $encoderOnline ? '#dcfce7' : '#fef2f2' }};border:1px solid {{ $encoderOnline ? '#4ade80' : '#fca5a5' }};">
                        <div style="font-size:12px;font-weight:800;color:{{ $encoderOnline ? '#166534' : '#991b1b' }};">
                            {{ $encoderOnline ? '🟢 ENCODER MULTI-LIVE ONLINE — Sedang mendorong siaran ke target aktif (YouTube / Facebook)' : '🔴 ENCODER BELUM BERJALAN — Jalankan start-youtube-playout.bat di PC Windows / VPS untuk mulai Live' }}
                        </div>
                        <div class="pc-mono" style="font-size:11px;color:#475569;">
                            Heartbeat: {{ $lastHeartbeat ? \Carbon\Carbon::parse($lastHeartbeat)->setTimezone('Asia/Jayapura')->format('d M H:i:s') . ' WIT' : 'Belum terhubung' }}
                        </div>
                    </div>

                    <form wire:submit.prevent="saveYoutubeEncoderSettings" style="display:flex;flex-direction:column;gap:12px;">
                        {{-- Row 1: YouTube Live RTMP --}}
                        <div style="display:flex;flex-wrap:wrap;gap:10px;align-items:flex-end;padding:12px;border-radius:10px;background:#ffffff;border:1px solid #fecaca;">
                            <div style="width:100%;font-size:11px;font-weight:900;color:#dc2626;text-transform:uppercase;letter-spacing:0.05em;">
                                ▶ YouTube Live (RTMP)
                            </div>
                            <div class="pc-field" style="flex: 1 1 260px;">
                                <label>URL Server Streaming YouTube</label>
                                <input type="text" wire:model="youtubeRtmpUrl" class="pc-input pc-mono" placeholder="rtmp://a.rtmp.youtube.com/live2">
                            </div>
                            <div class="pc-field" style="flex: 1 1 240px;">
                                <label>Stream Key YouTube</label>
                                <input type="text" wire:model="youtubeStreamKey" class="pc-input pc-mono" placeholder="xxxx-xxxx-xxxx-xxxx-xxxx">
                            </div>
                            <label class="pc-check">
                                <input type="checkbox" wire:model="youtubePushEnabled">
                                <span>Aktifkan YouTube Live</span>
                            </label>
                        </div>

                        {{-- Row 2: Facebook Live RTMPS --}}
                        <div style="display:flex;flex-wrap:wrap;gap:10px;align-items:flex-end;padding:12px;border-radius:10px;background:#ffffff;border:1px solid #bfdbfe;">
                            <div style="width:100%;font-size:11px;font-weight:900;color:#1d4ed8;text-transform:uppercase;letter-spacing:0.05em;">
                                📘 Facebook Live (RTMPS — Simulcast Bersamaan dengan YouTube)
                            </div>
                            <div class="pc-field" style="flex: 1 1 260px;">
                                <label>URL Server Facebook Live (RTMPS)</label>
                                <input type="text" wire:model="facebookRtmpUrl" class="pc-input pc-mono" placeholder="rtmps://live-api-s.facebook.com:443/rtmp/">
                            </div>
                            <div class="pc-field" style="flex: 1 1 240px;">
                                <label>Stream Key Facebook (dari Facebook Live Producer)</label>
                                <input type="text" wire:model="facebookStreamKey" class="pc-input pc-mono" placeholder="FB-xxxxxxxx-0-AbCdEf...">
                            </div>
                            <label class="pc-check">
                                <input type="checkbox" wire:model="facebookPushEnabled">
                                <span>Aktifkan Facebook Live</span>
                            </label>
                        </div>

                        <div style="display:flex;justify-content:flex-end;">
                            <button type="submit" class="pc-btn-sm pc-btn-rose" style="height: 36px; padding: 0 20px; font-size: 13px;">
                                💾 Simpan Output YouTube &amp; Facebook
                            </button>
                        </div>
                    </form>

                    <div style="margin-top: 12px; padding: 10px 14px; border-radius: 8px; background: #0f172a; color: #e2e8f0; font-size: 12px; line-height: 1.5;">
                        <strong style="color:#fde047;">Simulcast 2 Platform Sekaligus (YouTube + Facebook):</strong><br>
                        1. Salin <strong>Stream Key</strong> dari <strong>Facebook Live Producer</strong> (<code>https://www.facebook.com/live/producer</code> → pilih <em>Software Streaming</em>) dan tempel di kolom <strong>Stream Key Facebook</strong> di atas.<br>
                        2. Centang <strong>Aktifkan Facebook Live</strong> lalu klik <strong>💾 Simpan Output YouTube &amp; Facebook</strong>.<br>
                        3. Jika Encoder (<code>start-youtube-playout.bat</code>) sudah berjalan, dalam ±8 detik siaran langsung otomatis muncul di <strong>YouTube Studio</strong> &amp; <strong>Facebook Live</strong> secara bersamaan!
                    </div>
                </div>
            </div>
        </div>

        {{-- Quick Media Preview Modal (when clicking any Thumbnail in Gambar column) --}}
        <div x-show="previewClip" x-cloak @keydown.escape.window="previewClip = null" class="pc-modal-backdrop" @click.self="previewClip = null">
            <div class="pc-modal-card" style="max-width: 680px; background: #0b1224; border-color: #334155;">
                <div class="pc-titlebar" style="border-bottom: 1px solid #1e293b;">
                    <div class="pc-titlebar-left" x-text="'🎬 Preview: ' + (previewClip?.title || '')"></div>
                    <button type="button" @click="previewClip = null" style="background:transparent;border:0;color:#ffffff;font-weight:900;cursor:pointer;font-size:16px;">✕</button>
                </div>
                <div style="background:#000000;aspect-ratio:16/9;width:100%;display:flex;align-items:center;justify-content:center;position:relative;">
                    <template x-if="previewClip && previewClip.url && (previewClip.type === 'youtube' || previewClip.type === 'iframe')">
                        <iframe :src="previewClip.url" style="width:100%;height:100%;border:0;" allow="autoplay; fullscreen" allowfullscreen></iframe>
                    </template>
                    <template x-if="previewClip && previewClip.url && previewClip.type === 'audio'">
                        <div style="position:relative;width:100%;height:100%;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:20px;">
                            <img :src="previewClip.thumb" alt="" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:0.4;">
                            <div style="position:relative;z-index:2;width:100%;max-width:440px;text-align:center;">
                                <div style="font-size:15px;font-weight:800;color:#ffffff;margin-bottom:12px;" x-text="previewClip.title"></div>
                                <audio controls autoplay :src="previewClip.url" style="width:100%;"></audio>
                            </div>
                        </div>
                    </template>
                    <template x-if="previewClip && previewClip.url && previewClip.type !== 'youtube' && previewClip.type !== 'iframe' && previewClip.type !== 'audio'">
                        <video controls autoplay playsinline :src="previewClip.url" :poster="previewClip.thumb" style="width:100%;height:100%;object-fit:contain;background:#000;"></video>
                    </template>
                    <template x-if="previewClip && !previewClip.url">
                        <div style="color:#94a3b8;font-size:13px;font-weight:700;">Belum ada file video lokal pada klip ini.</div>
                    </template>
                </div>
            </div>
        </div>

        {{-- Mini Modal: Buat Playlist Baru --}}
        @if ($showCreateModal)
            <div class="pc-modal-backdrop">
                <div class="pc-modal-card">
                    <div class="pc-titlebar" style="border-bottom: 1px solid #1e293b;">
                        <div class="pc-titlebar-left">➕ Buat Playlist Siaran Baru</div>
                        <button type="button" wire:click="$set('showCreateModal', false)" style="background:transparent;border:0;color:#ffffff;font-weight:900;cursor:pointer;font-size:16px;">✕</button>
                    </div>
                    <form wire:submit.prevent="createNewPlaylist" style="padding: 18px; display: flex; flex-direction: column; gap: 12px;">
                        <div class="pc-field">
                            <label>Nama Playlist / Rundown*</label>
                            <input type="text" wire:model="newPlaylistName" class="pc-input" placeholder="Contoh: Siaran Hiburan & Berita 16 Des" required>
                        </div>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                            <div class="pc-field">
                                <label>Tanggal Siaran (WIT)*</label>
                                <input type="date" wire:model="newPlaylistDate" class="pc-input" required>
                            </div>
                            <div class="pc-field">
                                <label>Jam Mulai Awal (WIT)*</label>
                                <input type="time" step="1" wire:model="newPlaylistStart" class="pc-input pc-mono" required>
                            </div>
                        </div>
                        <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:6px;">
                            <button type="button" wire:click="$set('showCreateModal', false)" class="pc-btn-sm pc-btn-slate">Batal</button>
                            <button type="submit" class="pc-btn-sm pc-btn-emerald">Buat &amp; Buka Playout</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>
</x-filament-panels::page>
